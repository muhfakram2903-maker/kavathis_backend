<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed', $validator->errors(), 422);
        }

        $userId = $request->user()->id;

        // Verify booking belongs to user and is eligible for review
        $booking = Booking::where('id', $request->booking_id)
                          ->where('user_id', $userId)
                          ->first();

        if (!$booking) {
            return $this->errorResponse('Booking not found', [], 404);
        }

        if (!in_array($booking->status, ['Paid', 'Confirmed', 'Checked In', 'Checked Out'])) {
            return $this->errorResponse('You can only review paid or completed bookings', [], 403);
        }

        // Check if already reviewed
        if (Review::where('booking_id', $booking->id)->exists()) {
            return $this->errorResponse('You have already submitted a review for this booking', [], 400);
        }

        $review = Review::create([
            'user_id' => $userId,
            'hotel_id' => $booking->hotel_id,
            'booking_id' => $booking->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        // Optional: Update hotel average rating here
        $hotel = $booking->hotel;
        $hotel->rating = Review::where('hotel_id', $hotel->id)->avg('rating') ?? 0;
        $hotel->save();

        return $this->successResponse($review, 'Review submitted successfully', 201);
    }
}
