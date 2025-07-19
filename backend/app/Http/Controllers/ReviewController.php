<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order)
    {
        $user = Auth::user();

        // Ensure the user is either the sender or the traveler for this order
        if ($order->sender_id !== $user->id && $order->traveler_id !== $user->id) {
            return response()->json(['message' => 'You are not authorized to review this order.'], 403);
        }

        // Determine the reviewee
        $reviewee_id = $order->sender_id === $user->id ? $order->traveler_id : $order->sender_id;

        // Check if a review already exists
        $existingReview = Review::where('order_id', $order->id)
            ->where('reviewer_id', $user->id)
            ->exists();

        if ($existingReview) {
            return response()->json(['message' => 'You have already reviewed this order.'], 422);
        }

        $validatedData = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
        ]);

        $review = Review::create([
            'order_id' => $order->id,
            'reviewer_id' => $user->id,
            'reviewee_id' => $reviewee_id,
            'rating' => $validatedData['rating'],
            'comment' => $validatedData['comment'],
        ]);

        return response()->json(['message' => 'Review submitted successfully.', 'review' => $review], 201);
    }
}
