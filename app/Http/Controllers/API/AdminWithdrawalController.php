<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\Log;

class AdminWithdrawalController extends Controller
{
    /**
     * Get all withdrawals for admin view.
     */
    public function index(Request $request)
    {
        try {
            $query = Withdrawal::with('penjual');

            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            // Descending order so newest are first
            $withdrawals = $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 20));

            return response()->json([
                'success' => true,
                'message' => 'Withdrawals retrieved successfully',
                'data' => $withdrawals
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching admin withdrawals: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve withdrawals',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update withdrawal status (approve/reject).
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:approved,rejected',
                'notes' => 'nullable|string'
            ]);

            $withdrawal = Withdrawal::findOrFail($id);
            
            // Cannot update if not pending
            if ($withdrawal->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya penarikan dengan status pending yang dapat diubah.'
                ], 400);
            }

            $withdrawal->status = $request->status;
            if ($request->has('notes')) {
                $withdrawal->notes = $request->notes;
            }
            $withdrawal->save();

            // If rejected, the user's wallet will automatically recalculate in their wallet controllers
            // because `withdrawnAmount` only counts 'pending' and 'approved'.
            // So rejecting it is enough.

            return response()->json([
                'success' => true,
                'message' => 'Status penarikan berhasil diperbarui menjadi ' . $request->status,
                'data' => $withdrawal
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating admin withdrawal status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update withdrawal status',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
