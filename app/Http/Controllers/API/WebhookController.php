<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PayOS\PayOS;
use App\Models\Payment;
use App\Models\Booking;

class WebhookController extends Controller
{
    public function handlePayOSWebhook(Request $request)
    {
        $body = $request->all();
        // Cần verify webhook theo document của PayOS, đơn giản nhất ta check log hoặc code trong webhook
        
        try {
            $payOS = new PayOS(
                config('services.payos.client_id'),
                config('services.payos.api_key'),
                config('services.payos.checksum_key')
            );
            
            // Xác thực chữ ký
            $webhookData = $payOS->verifyPaymentWebhookData($body);
            
            if ($webhookData['code'] == '00') {
                $orderCode = $webhookData['orderCode'];
                
                $payment = Payment::where('payos_order_code', $orderCode)->first();
                if ($payment) {
                    // Update payment status = 3 (Đã trả / Đã cọc)
                    $payment->status = 3; 
                    $payment->save();
                    
                    $booking = Booking::find($payment->booking_id);
                    if ($booking) {
                        if ($payment->type == 1) { // Đặt cọc
                            $booking->status = Booking::CONFIRM; // Chuyển sang Đã xác nhận
                        } else if ($payment->type == 2) { // Thanh toán 70% cuối
                            $booking->status = Booking::COMPLETED; // Hoàn tất giao dịch
                            
                            // Auto 5-star rating
                            $existingRating = \App\Models\Rating::where('booking_id', $booking->id)->first();
                            if (!$existingRating) {
                                \App\Models\Rating::create([
                                    'booking_id' => $booking->id,
                                    'user_id' => $booking->user_id,
                                    'photographer_id' => $booking->photographer_id,
                                    'rating' => 5,
                                    'comment' => ''
                                ]);

                                // Recalculate photographer's average rating
                                $avg = \App\Models\Rating::where('photographer_id', $booking->photographer_id)->avg('rating');
                                $photographer = \App\Models\Photographer::find($booking->photographer_id);
                                if ($photographer) {
                                    $photographer->rating = round($avg, 1);
                                    $photographer->save();
                                }
                            }
                        }
                        $booking->save();
                    }
                }
            }

            return response()->json([
                "error" => 0,
                "message" => "Ok",
                "data" => $webhookData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                "error" => -1,
                "message" => $e->getMessage(),
                "data" => null
            ]);
        }
    }
}
