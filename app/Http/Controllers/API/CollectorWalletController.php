<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Withdrawal;

class CollectorWalletController extends Controller
{
    /**
     * Dapatkan informasi saldo dan riwayat penarikan pengepul.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Calculate Refund Revenue dynamically (Collector side)
        $refundRevenue = \App\Models\Appointment::whereHas('collector', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('dp_status', 'refunded')
            ->sum('dp_amount');

        // Note: Withdrawals for user_id are shared across Farmer and Collector wallets.
        // If a user is both, they share the same withdrawal history, which is fine because 
        // the money goes to the same user.
        $withdrawnAmount = Withdrawal::where('penjual_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->sum('amount');

        // We still need to calculate the other side if the user is also a farmer, 
        // because the withdrawnAmount is shared.
        $dpRevenue = \App\Models\Appointment::where('user_id', $user->id)
            ->whereIn('dp_status', ['paid', 'forfeited'])
            ->sum('dp_amount');

        $totalRevenue = $dpRevenue + $refundRevenue;
        $currentSaldo = max(0, $totalRevenue - $withdrawnAmount);

        // Update the static column if necessary just to keep it somewhat in sync
        if ($user->saldo != $currentSaldo) {
            $user->saldo = $currentSaldo;
            $user->save();
        }

        // Calculate Collector's SPECIFIC usable saldo based on their refund revenue.
        // Since withdrawal is shared, we display the unified total balance.
        
        $withdrawals = Withdrawal::where('penjual_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'saldo' => (float) $currentSaldo,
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
     * Request penarikan saldo pengepul.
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

        // Calculate total revenue because withdrawals are shared
        $dpRevenue = \App\Models\Appointment::where('user_id', $user->id)
            ->whereIn('dp_status', ['paid', 'forfeited'])
            ->sum('dp_amount');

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

        if ($request->amount != $currentSaldo) {
            return response()->json([
                'success' => false,
                'message' => 'Penarikan harus dilakukan untuk seluruh saldo Anda.'
            ], 400);
        }

        $user->saldo = $currentSaldo - $request->amount;
        $user->save();

        $withdrawal = Withdrawal::create([
            'penjual_id' => $user->id,
            'amount' => $request->amount,
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_name' => $request->account_name,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan penarikan saldo berhasil dikirim.',
            'data' => $withdrawal
        ]);
    }
}
