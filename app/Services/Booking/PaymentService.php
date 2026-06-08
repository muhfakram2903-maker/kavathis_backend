<?php

namespace App\Services\Booking;

use App\Models\Booking;
use App\Models\Payment;
use Midtrans\Config;
use Midtrans\Snap;
use Exception;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function getSnapToken(Booking $booking)
    {
        if (!in_array($booking->status, ['Pending', 'Waiting Payment'])) {
            throw new Exception("Booking is not in a valid state for payment.");
        }

        $params = [
            'transaction_details' => [
                'order_id' => $booking->booking_code . '-' . time(), // append time to prevent duplicate order_id in midtrans
                'gross_amount' => $booking->final_price,
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email' => $booking->user->email,
                'phone' => $booking->user->phone ?? '',
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            
            // Ensure booking status is updated to Waiting Payment if it was Pending
            if ($booking->status === 'Pending') {
                $booking->update(['status' => 'Waiting Payment']);
            }

            return $snapToken;
        } catch (Exception $e) {
            throw new Exception("Midtrans Error: " . $e->getMessage());
        }
    }

    public function handleWebhook(array $payload)
    {
        DB::beginTransaction();
        try {
            // Verify Signature Key
            $serverKey = config('midtrans.server_key');
            $signatureKey = hash("sha512", $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . $serverKey);

            if ($signatureKey !== $payload['signature_key']) {
                throw new Exception("Invalid Signature Key");
            }

            // Extract booking code from order_id (e.g. INV-20231010-ABCDEF-169696969)
            $orderIdParts = explode('-', $payload['order_id']);
            $bookingCode = $orderIdParts[0] . '-' . $orderIdParts[1] . '-' . $orderIdParts[2];

            $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();

            $transactionStatus = $payload['transaction_status'];
            $paymentType = $payload['payment_type'] ?? null;
            $fraudStatus = $payload['fraud_status'] ?? null;
            $transactionId = $payload['transaction_id'] ?? null;

            $status = 'pending';

            if ($transactionStatus == 'capture') {
                if ($paymentType == 'credit_card') {
                    if ($fraudStatus == 'challenge') {
                        $status = 'pending';
                    } else {
                        $status = 'success';
                    }
                }
            } else if ($transactionStatus == 'settlement') {
                $status = 'success';
            } else if ($transactionStatus == 'pending') {
                $status = 'pending';
            } else if ($transactionStatus == 'deny') {
                $status = 'failed';
            } else if ($transactionStatus == 'expire') {
                $status = 'expired';
            } else if ($transactionStatus == 'cancel') {
                $status = 'failed';
            }

            // Update or Create Payment record
            Payment::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'transaction_id' => $transactionId,
                    'payment_type' => $paymentType,
                    'amount' => $payload['gross_amount'],
                    'status' => $status,
                    'payment_response' => $payload,
                    'paid_at' => $status === 'success' ? now() : null,
                ]
            );

            // Update Booking Status
            if ($status === 'success') {
                $booking->update(['status' => 'Paid']);
            } elseif ($status === 'failed' || $status === 'expired') {
                $booking->update(['status' => 'Cancelled']); // Or create a new status 'Payment Failed'
            }

            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
