<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerServiceController extends Controller
{
    /**
     * Tampilkan daftar user yang menghubungi Customer Service (Admin)
     */
    public function index()
    {
        $adminId = Auth::id();

        // Ambil semua pesan di mana admin adalah sender atau recipient
        // Kemudian kelompokkan berdasarkan user lain
        $messages = Message::where('penerima_id', $adminId)
            ->orWhere('pengirim_id', $adminId)
            ->orderBy('created_at', 'desc')
            ->get();

        $chats = [];
        foreach ($messages as $msg) {
            $otherUserId = $msg->pengirim_id == $adminId ? $msg->penerima_id : $msg->pengirim_id;
            
            if (!isset($chats[$otherUserId])) {
                $user = User::find($otherUserId);
                if ($user) {
                    $chats[$otherUserId] = [
                        'user' => $user,
                        'last_message' => $msg,
                        'unread_count' => Message::where('pengirim_id', $otherUserId)
                                                 ->where('penerima_id', $adminId)
                                                 ->whereNull('dibaca_pada')
                                                 ->count()
                    ];
                }
            }
        }

        return view('admin.cs.index', compact('chats'));
    }

    /**
     * Tampilkan obrolan spesifik dengan user
     */
    public function show($userId)
    {
        $adminId = Auth::id();
        $user = User::findOrFail($userId);

        // Tandai pesan sebagai dibaca
        Message::where('pengirim_id', $userId)
               ->where('penerima_id', $adminId)
               ->whereNull('dibaca_pada')
               ->update(['dibaca_pada' => now()]);

        $messages = Message::where(function($q) use ($adminId, $userId) {
            $q->where('pengirim_id', $adminId)->where('penerima_id', $userId);
        })->orWhere(function($q) use ($adminId, $userId) {
            $q->where('pengirim_id', $userId)->where('penerima_id', $adminId);
        })->orderBy('created_at', 'asc')->get();

        return view('admin.cs.show', compact('user', 'messages'));
    }

    /**
     * Admin membalas pesan
     */
    public function reply(Request $request, $userId)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $adminId = Auth::id();

        Message::create([
            'pengirim_id' => $adminId,
            'penerima_id' => $userId,
            'isi' => $request->message,
            'jenis' => 'teks',
        ]);

        return redirect()->route('admin.cs.show', $userId)
                         ->with('success', 'Pesan berhasil dikirim!');
    }

    /**
     * Admin menghapus pesan
     */
    public function destroy($id)
    {
        $adminId = Auth::id();
        $message = Message::findOrFail($id);

        // Pastikan pesan tersebut melibatkan admin
        if ($message->pengirim_id != $adminId && $message->penerima_id != $adminId) {
            abort(403, 'Unauthorized action.');
        }

        $message->delete();

        return back()->with('success', 'Pesan berhasil dihapus!');
    }
}
