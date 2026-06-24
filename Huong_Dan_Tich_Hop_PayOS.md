# Hướng Dẫn Tích Hợp Thanh Toán Tự Động PayOS - Photonow

---

## 1. Yêu Cầu Môi Trường (Environment)
Để tính năng thanh toán hoạt động, máy chủ cần cài đặt thư viện SDK của PayOS và cấu hình đúng 3 biến môi trường sau trong file `.env`:

```env
PAYOS_CLIENT_ID=Nhập_Client_ID_của_bạn_vào_đây
PAYOS_API_KEY=Nhập_API_Key_của_bạn_vào_đây
PAYOS_CHECKSUM_KEY=Nhập_Checksum_Key_của_bạn_vào_đây
```
*(Các mã này lấy từ mục **Cài đặt -> Tích hợp** trên trang Dashboard của [PayOS](https://payos.vn)).*

---

## 2. Luồng Thanh Toán (Payment Flow)
Hệ thống Photonow được thiết kế thanh toán theo 2 giai đoạn:

1. **Giai đoạn 1: Đặt cọc (Deposit - 30%)**
   - **Trạng thái khởi tạo:** `WAITING_DEPOSIT`
   - Khách hàng bấm nút thanh toán từ màn hình Đặt cọc.
   - Gọi Route: `POST /customer/bookings/payos-deposit/{id}` (do `PaymentController@createDepositPayment` xử lý).
   - Hệ thống tạo record trong bảng `payments` với `type = 1` (Cọc) và điều hướng khách sang cổng thanh toán quét mã QR của PayOS.

2. **Giai đoạn 2: Thanh toán đợt cuối (Lấy ảnh gốc - 70%)**
   - **Trạng thái khởi tạo:** `WAITING_PHOTO_DELIVERY` (Thợ ảnh đã up ảnh lên Google Drive xong, chờ khách thanh toán nốt).
   - Gọi Route: `POST /customer/bookings/payos-final/{id}` (do `PaymentController@createFinalPayment` xử lý).
   - Hệ thống tạo record trong bảng `payments` với `type = 2` (Đợt cuối). Khách thanh toán 70% còn lại.

---

## 3. Webhook - Tự Động Đối Soát Trạng Thái
Hệ thống không yêu cầu nhân viên phải xác nhận thủ công bằng tay. PayOS sẽ tự động đẩy thông báo (Webhook) về Server ngay khi có tiền vào tài khoản.

- **URL Webhook của hệ thống:** `https://[ten-mien-website]/api/payos/webhook`
- **Controller xử lý:** `Api\WebhookController@handlePayOSWebhook`
- **Logic xử lý Webhook:**
  1. Xác thực nguồn gốc (Checksum) xem có đúng từ PayOS gửi về không.
  2. Lấy mã `orderCode` để tìm kiếm trong bảng `payments`.
  3. Cập nhật trạng thái Payment thành `3` (Đã thanh toán).
  4. Cập nhật tự động trạng thái Booking:
     - Nếu là giao dịch Cọc (`type = 1`) -> Đổi trạng thái Booking thành `CONFIRM` (Đã xác nhận).
     - Nếu là giao dịch Cuối (`type = 2`) -> Đổi trạng thái Booking thành `COMPLETED` (Hoàn tất) và hiển thị link Google Drive chứa file ZIP ảnh gốc cho khách.

> **LƯU Ý KHI CODE/TEST TRÊN LOCALHOST:**
> Vì Webhook yêu cầu server phải được kết nối mạng Internet công cộng, nếu bạn đang code ở máy cá nhân (`php artisan serve` với `127.0.0.1`), PayOS sẽ **không thể** bắn Webhook về được. 
> 
> Giải pháp:
> - Tải và cài đặt **Ngrok** (`ngrok http 8000`) để forward cổng 8000 của localhost ra ngoài Internet.
> - Lấy đường link HTTPS do Ngrok cấp dán vào cài đặt Webhook trên trang quản trị của PayOS. (Ví dụ: `https://abcd-123.ngrok-free.app/api/payos/webhook`).

---

## 4. In Hóa Đơn Dịch Vụ
Sau khi đơn hàng đạt trạng thái `COMPLETED`, khách hàng có quyền tự xem và In hóa đơn.
- **Route:** `GET /customer/bookings/invoice/{id}`
- **Controller:** `PaymentController@invoice`
- **View:** `resources/views/customer/booking/invoice.blade.php` (Giao diện hoá đơn dạng máy in nhiệt 80mm).

---

## 5. Cấu trúc Database (Migration đã chạy)
Bảng `payments` đã được bổ sung thêm các cột:
- `type` (Integer): `1` (Cọc), `2` (Thanh toán đợt cuối).
- `payos_order_code` (BigInt): Mã đơn hàng gửi qua hệ thống PayOS. (Mã này bắt buộc phải là số và duy nhất).
- `checkout_url` (Text - Nullable): Lưu trữ URL link thanh toán nếu cần gửi lại cho khách.

**Các bước cần làm nếu Clone Project:**
Khi cài đặt project lên máy mới, hãy nhớ chạy các lệnh:
```bash
composer install
php artisan migrate
```
