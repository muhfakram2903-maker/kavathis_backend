<?php

namespace App\Services\Booking;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Room;
use App\Models\Promotion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;
use Carbon\Carbon;

class BookingService
{
    public function createBooking(int $userId, array $data)
    {
        DB::beginTransaction();
        try {
            $checkIn = Carbon::parse($data['check_in_date']);
            $checkOut = Carbon::parse($data['check_out_date']);
            $totalNights = $checkIn->diffInDays($checkOut);

            if ($totalNights <= 0) {
                throw new Exception("Check-out date must be after check-in date.");
            }

            $originalPrice = 0;
            $bookingDetails = [];

            // Calculate price based on rooms
            foreach ($data['rooms'] as $roomData) {
                $room = Room::lockForUpdate()->findOrFail($roomData['room_id']);

                if ($room->hotel_id != $data['hotel_id']) {
                    throw new Exception("Room {$room->id} does not belong to hotel {$data['hotel_id']}");
                }

                // Availability Check
                $bookedQuantity = BookingDetail::where('room_id', $room->id)
                    ->whereHas('booking', function ($query) use ($checkIn, $checkOut) {
                        $query->whereNotIn('status', ['Cancelled', 'Expired', 'Rejected'])
                            ->where(function ($q) use ($checkIn, $checkOut) {
                                $q->where('check_in_date', '<', $checkOut)
                                  ->where('check_out_date', '>', $checkIn);
                            });
                    })->sum('quantity');

                if (($room->total_rooms - $bookedQuantity) < $roomData['quantity']) {
                    throw new Exception("Room {$room->name} does not have enough availability for the selected dates.");
                }

                $roomTotalPrice = $room->price_per_night * $roomData['quantity'] * $totalNights;
                $originalPrice += $roomTotalPrice;

                $bookingDetails[] = [
                    'room_id' => $room->id,
                    'quantity' => $roomData['quantity'],
                    'price_per_night' => $room->price_per_night,
                    'total_nights' => $totalNights,
                    'total_price' => $roomTotalPrice,
                ];
            }

            $discountAmount = 0;
            $promotionId = null;

            // Apply promotion if provided
            if (!empty($data['promotion_code'])) {
                $promotion = Promotion::where('code', $data['promotion_code'])
                    ->where('is_active', true)
                    ->where('start_date', '<=', today())
                    ->where('end_date', '>=', today())
                    ->first();

                if ($promotion && $originalPrice >= $promotion->min_transaction_amount) {
                    $promotionId = $promotion->id;
                    if ($promotion->discount_type === 'percentage') {
                        $discountAmount = ($originalPrice * $promotion->discount_value) / 100;
                    } else {
                        $discountAmount = $promotion->discount_value;
                    }
                }
            }

            $finalPrice = max(0, $originalPrice - $discountAmount);
            $bookingCode = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            // Create Booking
            $booking = Booking::create([
                'user_id' => $userId,
                'hotel_id' => $data['hotel_id'],
                'promotion_id' => $promotionId,
                'booking_code' => $bookingCode,
                'check_in_date' => $checkIn,
                'check_out_date' => $checkOut,
                'total_guests' => $data['total_guests'],
                'guest_name' => $data['guest_name'],
                'guest_phone' => $data['guest_phone'],
                'guest_address' => $data['guest_address'],
                'original_price' => $originalPrice,
                'discount_amount' => $discountAmount,
                'final_price' => $finalPrice,
                'status' => 'Pending', // pending payment
                'special_request' => $data['special_request'] ?? null,
                'expired_at' => Carbon::now()->addHours(2), // 2 hours to pay
            ]);

            // Save details
            foreach ($bookingDetails as $detail) {
                $detail['booking_id'] = $booking->id;
                BookingDetail::create($detail);
            }

            DB::commit();
            return $booking->load('details.room');

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getUserBookings(int $userId, int $perPage = 10)
    {
        return Booking::where('user_id', $userId)
            ->with(['hotel', 'details.room'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
    
    public function getBookingDetails(int $userId, int $bookingId)
    {
        return Booking::where('user_id', $userId)
            ->with(['hotel', 'details.room', 'payment', 'review'])
            ->findOrFail($bookingId);
    }
    
    public function cancelBooking(int $userId, int $bookingId)
    {
        $booking = Booking::where('user_id', $userId)->findOrFail($bookingId);
        
        if (!in_array($booking->status, ['Pending', 'Waiting Payment'])) {
            throw new Exception("Only pending bookings can be cancelled.");
        }
        
        $booking->update(['status' => 'Cancelled']);
        return $booking;
    }
}
