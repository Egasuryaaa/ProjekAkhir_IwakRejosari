<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewReply;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ReviewReplyController extends Controller
{
    /**
     * Store a new review reply.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, Review $review): JsonResponse
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        if (!$user->isSeller()) {
            return response()->json([
                'success' => false,
                'message' => 'Only sellers can reply to reviews'
            ], 403);
        }

        // Check if the review is for seller's product
        $product = $review->product;
        if ($product->penjual_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only reply to reviews for your own products'
            ], 403);
        }

        $reply = new ReviewReply();
        $reply->review_id = $review->id;
        $reply->user_id = $user->id;
        $reply->content = $request->content;
        $reply->save();

        return response()->json([
            'success' => true,
            'message' => 'Reply added successfully',
            'data' => $reply->load('user')
        ]);
    }

    /**
     * Update a review reply.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ReviewReply  $reviewReply
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, ReviewReply $reviewReply): JsonResponse
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        
        // Check if user owns this reply
        if ($reviewReply->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only update your own replies'
            ], 403);
        }

        $reviewReply->content = $request->content;
        $reviewReply->save();

        return response()->json([
            'success' => true,
            'message' => 'Reply updated successfully',
            'data' => $reviewReply->load('user')
        ]);
    }

    /**
     * Delete a review reply.
     *
     * @param  \App\Models\ReviewReply  $reviewReply
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(ReviewReply $reviewReply, Request $request): JsonResponse
    {
        $user = Auth::user();
        
        // Check if user owns this reply or is admin
        if ($reviewReply->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete your own replies'
            ], 403);
        }

        $reviewReply->delete();

        return response()->json([
            'success' => true,
            'message' => 'Reply deleted successfully'
        ]);
    }
}