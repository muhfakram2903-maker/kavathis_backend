<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\Booking\PaymentService;
use Illuminate\Http\Request;
use Exception;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function getToken(Request $request, $bookingId)
    {
        try {
            $booking = Booking::where('user_id', $request->user()->id)->findOrFail($bookingId);
            
            $snapToken = $this->paymentService->getSnapToken($booking);

            return $this->successResponse(['snap_token' => $snapToken], 'Snap token retrieved successfully');
        } catch (Exception $e) {
            return $this->errorResponse('Failed to retrieve token: ' . $e->getMessage(), [], 400);
        }
    }

    public function webhook(Request $request)
    {
        try {
            $payload = $request->all();
            
            $this->paymentService->handleWebhook($payload);

            return response()->json(['message' => 'Webhook processed successfully']);
        } catch (Exception $e) {
            return response()->json(['message' => 'Webhook processing failed', 'error' => $e->getMessage()], 400);
        }
    }
}
