<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function index(Request $request)
    {
        $query = Withdrawal::with('penjual.roles');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $withdrawals = $query->latest()->paginate(15);
        $statuses = ['pending', 'approved', 'rejected'];

        return view('admin.withdrawals.index', compact('withdrawals', 'statuses'));
    }

    public function approve(Request $request, Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'Hanya penarikan pending yang dapat disetujui.');
        }

        $withdrawal->update(['status' => 'approved']);

        return back()->with('success', 'Penarikan berhasil disetujui.');
    }

    public function reject(Request $request, Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'Hanya penarikan pending yang dapat ditolak.');
        }

        $request->validate([
            'notes' => 'required|string|max:255',
        ]);

        $withdrawal->update([
            'status' => 'rejected',
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Penarikan berhasil ditolak.');
    }
}
