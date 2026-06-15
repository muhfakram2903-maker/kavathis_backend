<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\Booking\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(Request $request)
    {
        $bookings = $this->bookingService->getUserBookings($request->user()->id, $request->per_page ?? 10);
        return $this->paginationResponse($bookings, 'Bookings retrieved successfully');
    }

    public function show(Request $request, $id)
    {
        try {
            $booking = $this->bookingService->getBookingDetails($request->user()->id, $id);
            return $this->successResponse($booking, 'Booking details retrieved');
        } catch (Exception $e) {
            return $this->errorResponse('Booking not found', [], 404);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hotel_id' => 'required|exists:hotels,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'total_guests' => 'required|integer|min:1',
            'special_request' => 'nullable|string',
            'promotion_code' => 'nullable|string|exists:promotions,code',
            'rooms' => 'required|array|min:1',
            'rooms.*.room_id' => 'required|exists:rooms,id',
            'rooms.*.quantity' => 'required|integer|min:1',
            'guest_name' => 'required|string|max:255',
            'guest_phone' => 'required|string|max:20',
            'guest_address' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validation failed', $validator->errors(), 422);
        }

        try {
            $booking = $this->bookingService->createBooking($request->user()->id, $request->all());
            return $this->successResponse($booking, 'Booking created successfully', 201);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to create booking: ' . $e->getMessage(), [], 400);
        }
    }

    public function cancel(Request $request, $id)
    {
        try {
            $booking = $this->bookingService->cancelBooking($request->user()->id, $id);
            return $this->successResponse($booking, 'Booking cancelled successfully');
        } catch (Exception $e) {
            return $this->errorResponse('Failed to cancel booking: ' . $e->getMessage(), [], 400);
        }
    }
}
