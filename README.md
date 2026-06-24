## 1. Cấu hình Gửi Mail (SMTP Gmail)

Hệ thống sử dụng dịch vụ SMTP của Google để gửi mật khẩu mới cho khách hàng.

Bước 1: Lấy Mật khẩu ứng dụng (App Password)
Truy cập Google Account Security.

Bật Xác minh 2 bước.

Tìm kiếm mục "Mật khẩu ứng dụng" (App Passwords).

Tạo mật khẩu mới với tên ứng dụng

Lưu lại mã 16 ký tự (ví dụ: abcd efgh ijkl mnop).

Bước 2: Cấu hình file .env
Mở file .env và cập nhật các thông số sau (không sử dụng dấu cách trong MAIL_PASSWORD):

Đoạn mã
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="Photonow"

## 2. Cấu hình Đăng nhập Google (Google OAuth)

Hệ thống sử dụng Google Cloud Console để quản lý xác thực.

Bước 1: Tạo Credentials
Truy cập Google Cloud Console.

Tạo một Project mới (tên: photonow).

Vào mục APIs & Services > Credentials.

Chọn Create Credentials > OAuth client ID.

Cấu hình Authorized redirect URIs:

http://127.0.0.1:8000/auth/google/callback (Dành cho Localhost).

Bước 2: Cập nhật file .env
Dán Client ID và Client Secret nhận được vào file .env:

Đoạn mã
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback

## 3. Cài đặt thư viện API

composer require google-gemini-php/client

GEMINI_API_KEY=

## Test API

Mở Postman, tạo một tab mới và chọn phương thức là POST.

Điền URL: http://127.0.0.1:8000/api/v1/match-photographers

Vào tab Headers (ngay dưới ô điền URL):

Cột Key: điền Accept

Cột Value: điền application/json

Vào tab Body:

Tích chọn mục form-data (hoặc x-www-form-urlencoded).

Tại cột Key: điền message.

Tại cột Value: Nhập câu hỏi/yêu cầu thực tế của khách hàng.

Ví dụ: "Mình muốn tìm một bạn nháy phong cách Vintage chụp ngoài trời tại Ninh Bình vào ngày 2026-05-20 này với ạ"

Nhấn nút Send màu xanh để gửi câu hỏi đi và đợi kết quả trả về ở ô bên dưới.
