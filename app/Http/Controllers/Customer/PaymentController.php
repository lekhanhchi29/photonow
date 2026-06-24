<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use PayOS\PayOS;

class PaymentController extends Controller
{
    private PayOS $payOS;

    public function __construct()
    {
        $this->payOS = new PayOS(
            config('services.payos.client_id'),
            config('services.payos.api_key'),
            config('services.payos.checksum_key')
        );
    }

    public function createDepositPayment($id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);
        
        if ($booking->status != Booking::WAITING_DEPOSIT) {
            return back()->with('error', 'Trạng thái đơn hàng không hợp lệ để cọc.');
        }

        $amount = (int)($booking->total_price * 0.3);
        $orderCode = intval(time() . rand(100, 999));

        // Create payment record
        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $amount,
            'type' => 1, // Deposit
            'status' => 1, // Pending
            'payos_order_code' => $orderCode,
            'transaction_id' => 'PENDING_' . $orderCode // Provide a placeholder since it cannot be null
        ]);

        $data = [
            "orderCode" => $orderCode,
            "amount" => $amount,
            "description" => "Coc lich " . $booking->id,
            "returnUrl" => route('customer.payment.payos_return'),
            "cancelUrl" => route('customer.payment.payos_cancel')
        ];

        try {
            $response = $this->payOS->createPaymentLink($data);
            return redirect($response['checkoutUrl']);
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi tạo link thanh toán: ' . $e->getMessage());
        }
    }

    public function createFinalPayment($id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);
        
        if ($booking->status != Booking::WAITING_PHOTO_DELIVERY) {
            return back()->with('error', 'Chưa đến lúc thanh toán đợt cuối.');
        }

        $amount = $booking->total_price - (int)($booking->total_price * 0.3);
        $orderCode = intval(time() . rand(100, 999));

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $amount,
            'type' => 2, // Final
            'status' => 1, // Pending
            'payos_order_code' => $orderCode,
            'transaction_id' => 'PENDING_' . $orderCode // Provide a placeholder since it cannot be null
        ]);

        $data = [
            "orderCode" => $orderCode,
            "amount" => $amount,
            "description" => "Thanh toan " . $booking->id,
            "returnUrl" => route('customer.payment.payos_return'),
            "cancelUrl" => route('customer.payment.payos_cancel')
        ];

        try {
            $response = $this->payOS->createPaymentLink($data);
            return redirect($response['checkoutUrl']);
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi tạo link thanh toán: ' . $e->getMessage());
        }
    }

    public function payosReturn(Request $request)
    {
        $code = $request->query('code');
        if ($code == '00') {
            return redirect()->route('customer.booking.index')->with('success', 'Giao dịch thành công! Trạng thái đang được cập nhật...');
        }
        return redirect()->route('customer.booking.index')->with('error', 'Giao dịch thất bại.');
    }

    public function payosCancel(Request $request)
    {
        return redirect()->route('customer.booking.index')->with('error', 'Bạn đã hủy quá trình thanh toán.');
    }
    
    public function invoice($id)
    {
        $booking = Booking::with('photographer')->where('user_id', auth()->id())->findOrFail($id);
        if ($booking->status != Booking::COMPLETED) {
            return back()->with('error', 'Chưa thể xem hóa đơn cho đơn này.');
        }
        
        $finalPayment = Payment::where('booking_id', $booking->id)->where('type', 2)->where('status', 3)->first();
        
        return view('customer.booking.invoice', compact('booking', 'finalPayment'));
    }
}
