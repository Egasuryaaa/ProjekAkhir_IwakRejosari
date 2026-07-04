<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Withdrawal;

class FarmerWalletController extends Controller
{
    /**
     * Dapatkan informasi saldo dan riwayat penarikan petani tambak.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Calculate DP Revenue dynamically (Farmer side)
        $dpRevenue = \App\Models\Appointment::where('user_id', $user->id)
            ->whereIn('dp_status', ['paid', 'forfeited'])
            ->sum('dp_amount');

        // Refund revenue for the user if they are also a collector
        $refundRevenue = \App\Models\Appointment::whereHas('collector', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('dp_status', 'refunded')
            ->sum('dp_amount');

        $totalRevenue = $dpRevenue + $refundRevenue;

        $withdrawnAmount = Withdrawal::where('penjual_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->sum('amount');

        $currentSaldo = max(0, $totalRevenue - $withdrawnAmount);

        // Update the static column if necessary just to keep it somewhat in sync
        if ($user->saldo != $currentSaldo) {
            $user->saldo = $currentSaldo;
            $user->save();
        }

        // Calculate Locked DP (DP that cannot be withdrawn because the appointment is still active)
        $lockedDpAmount = \App\Models\Appointment::where('user_id', $user->id)
            ->where('status', 'dikonfirmasi')
            ->where('dp_status', 'paid')
            ->sum('dp_amount');

        $availableSaldo = max(0, $currentSaldo - $lockedDpAmount);

        // Riwayat penarikan yang pernah dilakukan
        $withdrawals = Withdrawal::where('penjual_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'saldo' => (float) $availableSaldo,
                'total_saldo' => (float) $currentSaldo,
                'locked_saldo' => (float) $lockedDpAmount,
                'withdrawals_history' => $withdrawals,
                'bank_account' => [
                    'bank_name' => $user->bank_name,
                    'account_number' => $user->account_number,
                    'account_holder_name' => $user->account_holder_name,
                ]
            ]
        ]);
    }

    /**
     * Request penarikan saldo petani.
     */
    public function withdraw(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'bank_name' => 'required|string',
            'account_number' => 'required|string',
            'account_name' => 'required|string',
        ]);

        // Get KTP name from RoleUpgradeRequest
        $upgradeRequest = \App\Models\RoleUpgradeRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->first();

        $ktpName = $upgradeRequest ? $upgradeRequest->nama_lengkap : $user->name;

        if (strtolower(trim($request->account_name)) !== strtolower(trim($ktpName))) {
            return response()->json([
                'success' => false,
                'message' => "Nama rekening harus sama dengan nama KTP yang didaftarkan ({$ktpName})."
            ], 400);
        }

        // Calculate DP Revenue dynamically (Farmer side)
        $dpRevenue = \App\Models\Appointment::where('user_id', $user->id)
            ->whereIn('dp_status', ['paid', 'forfeited'])
            ->sum('dp_amount');

        // Calculate Refund Revenue dynamically (Collector side)
        $refundRevenue = \App\Models\Appointment::whereHas('collector', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('dp_status', 'refunded')
            ->sum('dp_amount');

        $totalRevenue = $dpRevenue + $refundRevenue;

        $withdrawnAmount = Withdrawal::where('penjual_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->sum('amount');

        $currentSaldo = max(0, $totalRevenue - $withdrawnAmount);

        $lockedDpAmount = \App\Models\Appointment::where('user_id', $user->id)
            ->where('status', 'dikonfirmasi')
            ->where('dp_status', 'paid')
            ->sum('dp_amount');

        $availableSaldo = max(0, $currentSaldo - $lockedDpAmount);

        if ($request->amount != $availableSaldo) {
            return response()->json([
                'success' => false,
                'message' => 'Penarikan harus dilakukan untuk seluruh saldo yang tersedia (sebagian saldo ditahan sebagai jaminan janji aktif).'
            ], 400);
        }

        // Update saldo column just to be safe
        $user->saldo = $currentSaldo - $request->amount;
        $user->save();

        // Buat record withdrawal
        $withdrawal = Withdrawal::create([
            'penjual_id' => $user->id,
            'amount' => $request->amount,
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_name' => $request->account_name,
            'status' => 'pending' // Admin akan mereview
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan penarikan saldo berhasil dikirim.',
            'data' => $withdrawal
        ]);
    }
}
