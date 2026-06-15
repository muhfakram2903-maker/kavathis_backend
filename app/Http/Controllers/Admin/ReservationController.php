<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Exception;

class ReservationController extends Controller
{
    /**
     * Display a listing of the reservations.
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        
        $bookings = Booking::with(['user', 'hotel', 'details.room'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return $this->paginationResponse($bookings, 'Reservations retrieved successfully');
    }

    /**
     * Accept a reservation (Change status to Confirmed).
     */
    public function accept($id)
    {
        try {
            $booking = Booking::findOrFail($id);

            if (!in_array($booking->status, ['Pending', 'Waiting Payment', 'Paid'])) {
                return $this->errorResponse('Cannot accept this reservation due to its current status.', [], 400);
            }

            $booking->status = 'Confirmed';
            $booking->save();

            return $this->successResponse($booking->fresh(), 'Reservation accepted successfully');
        } catch (Exception $e) {
            return $this->errorResponse('Failed to accept reservation: ' . $e->getMessage(), [], 400);
        }
    }

    /**
     * Reject a reservation (Change status to Rejected).
     */
    public function reject($id)
    {
        try {
            $booking = Booking::findOrFail($id);

            if (in_array($booking->status, ['Cancelled', 'Expired', 'Checked In', 'Checked Out'])) {
                return $this->errorResponse('Cannot reject this reservation due to its current status.', [], 400);
            }

            $booking->status = 'Rejected';
            $booking->save();

            return $this->successResponse($booking->fresh(), 'Reservation rejected successfully');
        } catch (Exception $e) {
            return $this->errorResponse('Failed to reject reservation: ' . $e->getMessage(), [], 400);
        }
    }
}
