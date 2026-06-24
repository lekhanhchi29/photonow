HƯỚNG DẪN TÍCH HỢP THANH TOÁN PAYOS 
---

## BƯỚC 1: Đăng ký và cấu hình PayOS (Dành cho Chủ dự án)
1. Truy cập [https://payos.vn/](https://payos.vn/) và đăng ký tài khoản.
2. Tại màn hình Dashboard, tạo một **Kênh thanh toán** (Chọn loại Website).
3. Thêm tài khoản ngân hàng nhận tiền.
4. Truy cập **Cài đặt -> Tích hợp**, lấy 3 mã bắt buộc và thêm vào cuối file `.env` của dự án Laravel:
```env
PAYOS_CLIENT_ID=dán_client_id_vào_đây
PAYOS_API_KEY=dán_api_key_vào_đây
PAYOS_CHECKSUM_KEY=dán_checksum_key_vào_đây
```

---

## BƯỚC 2: Cài đặt thư viện PayOS SDK (Dành cho Dev)
Mở Terminal tại thư mục gốc của dự án và chạy lệnh sau để tải bộ SDK chính thức của PayOS dành cho PHP:
```bash
composer require payos/payos
```

---

## BƯỚC 3: Thiết kế cơ sở dữ liệu (Database Migration)
Cần thiết kế bảng `payments` để lưu trữ lịch sử giao dịch và một mã ID (OrderCode) bắt buộc gửi lên PayOS.

Chạy lệnh tạo Migration:
```bash
php artisan make:migration add_payos_columns_to_payments_table --table=payments
```
Mở file migration vừa tạo và thêm các cột:
```php
public function up(): void
{
    Schema::table('payments', function (Blueprint $table) {
        // Loại thanh toán (Ví dụ: 1 = Cọc 30%, 2 = Tất toán 70%)
        $table->integer('type')->nullable(); 
        // Order Code phải là kiểu BigInt và không quá 53 bits (Quy định của PayOS)
        $table->bigInteger('payos_order_code')->nullable();
        $table->text('checkout_url')->nullable();
    });
}
```
Sau đó chạy lệnh: `php artisan migrate`

---

## BƯỚC 4: Code logic tạo link thanh toán (Controllers)
Tạo một Controller (VD: `PaymentController.php`) để hứng request tạo giao dịch từ người dùng:

```php
<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use PayOS\PayOS;

class PaymentController extends Controller
{
    private PayOS $payOS;

    public function __construct()
    {
        // Khởi tạo đối tượng PayOS với 3 key trong file .env
        $this->payOS = new PayOS(
            env('PAYOS_CLIENT_ID'),
            env('PAYOS_API_KEY'),
            env('PAYOS_CHECKSUM_KEY')
        );
    }

    public function createPayment($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        $amount = 50000; // Số tiền giả định
        
        // Tạo một mã OrderCode ngẫu nhiên (chỉ gồm số) để gửi lên PayOS
        $orderCode = intval(time() . rand(100, 999));

        // Lưu vào DB trước khi gửi sang PayOS
        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $amount,
            'payos_order_code' => $orderCode,
            'status' => 1 // 1: Chờ thanh toán
        ]);

        // Đóng gói data gửi sang PayOS
        $data = [
            "orderCode" => $orderCode,
            "amount" => $amount,
            "description" => "Thanh toan don " . $booking->id,
            "returnUrl" => route('payos.return'), // URL chuyển về khi KH thanh toán thành công
            "cancelUrl" => route('payos.cancel')  // URL chuyển về khi KH bấm Hủy
        ];

        try {
            // Gọi hàm tạo link QR code của PayOS
            $response = $this->payOS->createPaymentLink($data);
            
            // Redirect thẳng người dùng sang giao diện quét QR của PayOS
            return redirect($response['checkoutUrl']);
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }
}
```

---

## BƯỚC 5: Code Webhook (Tự động chuyển trạng thái đơn hàng khi tiền về)
Để hệ thống tự biết khi nào tiền về tài khoản, cần viết một API Webhook. Webhook này PayOS sẽ tự động gọi vào.

Tạo `WebhookController.php`:
```php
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
        
        try {
            $payOS = new PayOS(env('PAYOS_CLIENT_ID'), env('PAYOS_API_KEY'), env('PAYOS_CHECKSUM_KEY'));
            
            // Hàm này tự động xác minh xem request có bị làm giả hay không
            $webhookData = $payOS->verifyPaymentWebhookData($body);
            
            if ($webhookData['code'] == '00') { // 00 là mã thành công từ ngân hàng
                $orderCode = $webhookData['orderCode'];
                
                // Tìm đơn hàng khớp với OrderCode
                $payment = Payment::where('payos_order_code', $orderCode)->first();
                if ($payment) {
                    $payment->status = 3; // Cập nhật payment: Đã trả
                    $payment->save();
                    
                    // Cập nhật trạng thái Booking liên quan (Tự code logic của bạn)
                    $booking = Booking::find($payment->booking_id);
                    if($booking) {
                        $booking->status = Booking::CONFIRM; 
                        $booking->save();
                    }
                }
            }

            return response()->json([
                "error" => 0,
                "message" => "Webhook handled successfully",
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
```

---

## BƯỚC 6: Khai báo Routes (web.php & api.php)
**1. Tại `routes/web.php`:**
```php
Route::post('/payment/create/{bookingId}', [\App\Http\Controllers\PaymentController::class, 'createPayment'])->name('payment.create');
Route::get('/payos/return', [\App\Http\Controllers\PaymentController::class, 'payosReturn'])->name('payos.return');
Route::get('/payos/cancel', [\App\Http\Controllers\PaymentController::class, 'payosCancel'])->name('payos.cancel');
```

**2. Tại `routes/api.php` (Đường dẫn Webhook):**
```php
Route::post('/payos/webhook', [\App\Http\Controllers\Api\WebhookController::class, 'handlePayOSWebhook']);
```

---

## BƯỚC 7: Cài đặt Webhook URL trên Dashboard PayOS & Test Local
Sau khi hoàn tất code, truy cập trang Quản trị PayOS -> **Cài đặt** -> **Cài đặt Webhook** và nhập đường dẫn của API vừa tạo.

Ví dụ: `https://ten-mien-website.com/api/payos/webhook`

**LƯU Ý DÀNH CHO DEV KHI CODE TRÊN LOCALHOST:**
- PayOS không thể gửi dữ liệu Webhook về địa chỉ IP `127.0.0.1` hay `localhost`.
- Bạn BẮT BUỘC phải dùng `Ngrok` hoặc `Localtunnel` để public cổng 8000 ra internet.
- Ví dụ nếu dùng Localtunnel (Yêu cầu cài sẵn Node.js): Mở Terminal chạy lệnh:
  `npx localtunnel --port 8000`
- Lấy đường link HTTPS do Localtunnel sinh ra (VD: `https://abcd-123.loca.lt`) và ráp vào đường dẫn API:
  `https://abcd-123.loca.lt/api/payos/webhook` -> Dán link này vào Webhook URL trên PayOS Dashboard.

---
**Tóm tắt quy trình:**
Dev cài thư viện -> Setup 3 key -> Code API tạo link -> Code API hứng Webhook (nhớ xác thực chữ ký `verifyPaymentWebhookData`) -> Setup Ngrok/Localtunnel test tự động đổi trạng thái -> Deploy lên máy chủ và đổi lại link Webhook thật.
