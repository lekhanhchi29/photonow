# Hướng Dẫn Cài Đặt Google Drive API Cho Photonow (Cập nhật OAuth 2.0)

Để khách hàng có thể tải được file dù bạn đang chạy ứng dụng ở localhost (mạng local), hệ thống cần được kết nối với tài khoản Google Drive thông qua API. 

Do chính sách mới của Google không cho phép Service Account (bot) sở hữu file trên tài khoản Drive cá nhân (lỗi 0 Byte / storageQuotaExceeded), hệ thống Photonow sử dụng cơ chế **OAuth 2.0**. Cơ chế này cho phép hệ thống "mượn quyền" tài khoản Gmail của bạn để đẩy file lên, giúp tận dụng tối đa 15GB miễn phí hoặc gói Google One của bạn.

Dưới đây là các bước thiết lập một lần duy nhất:

---

## Bước 1: Tạo OAuth Client ID trên Google Cloud

1. Truy cập vào trang quản lý: [Google Cloud Console - Credentials](https://console.cloud.google.com/apis/credentials)
2. Nếu bạn chưa có Project, hãy bấm tạo mới một Project (ví dụ: `Photonow`).
3. Nếu Project yêu cầu bật **Google Drive API**:
   - Tìm kiếm `Google Drive API` trên thanh tìm kiếm trên cùng.
   - Bấm **Enable (Bật)**.

### Cấu hình Màn hình xin phép (OAuth consent screen)
1. Ở menu bên trái, bấm vào **OAuth consent screen**.
2. Chọn **External** và bấm **Create**.
3. Điền các thông tin bắt buộc:
   - **App name**: `Photonow`
   - **User support email**: Chọn email của bạn.
   - **Developer contact information**: Điền lại email của bạn.
4. Cuộn xuống dưới cùng bấm **Save and Continue** qua tất cả các bước tiếp theo.
5. **CỰC KỲ QUAN TRỌNG:** Ở mục **Test users** (hoặc tab **Audience** ở giao diện mới), bạn phải bấm **+ Add Users** và điền chính xác địa chỉ Gmail của bạn vào danh sách. Nếu không, bạn sẽ bị lỗi truy cập bị chặn (403 Access Denied) khi đăng nhập.

### Tạo Client ID
1. Trở lại menu **Credentials (Thông tin xác thực)** ở bên trái.
2. Bấm nút **+ CREATE CREDENTIALS** (Tạo thông tin xác thực) ở trên cùng.
3. Chọn **OAuth client ID**.
4. Ở mục **Application type**, chọn **Web application**.
5. Đặt tên tùy ý (VD: `Photonow OAuth`).
6. Cuộn xuống phần **Authorized redirect URIs** (Các URI chuyển hướng được ủy quyền), bấm **+ ADD URI** và điền chính xác đường dẫn này vào:
   ```text
   http://127.0.0.1:8000/google/callback
   ```
   *(Nếu bạn chạy web bằng chữ localhost thì thay thành `http://localhost:8000/google/callback`)*
7. Bấm **Create (Tạo)**.
8. Một bảng sẽ hiện ra chứa **Client ID** và **Client Secret**. Đừng đóng vội, hãy copy hai mã này.

---

## Bước 2: Cập nhật biến môi trường (.env)

Mở file `.env` ở thư mục gốc của dự án Photonow, tìm đến phần cấu hình Google Drive và điền các mã vừa lấy được:

```env
GOOGLE_DRIVE_CLIENT_ID=dán_client_id_của_bạn_vào_đây
GOOGLE_DRIVE_CLIENT_SECRET=dán_client_secret_của_bạn_vào_đây
GOOGLE_DRIVE_REFRESH_TOKEN=
```
*(Lưu file .env lại)*

---

## Bước 3: Lấy Refresh Token

Mã Refresh Token là "chìa khóa vạn năng" giúp code chạy ngầm có thể upload file lên Drive của bạn bất cứ lúc nào.

1. Đảm bảo ứng dụng Laravel đang chạy (`php artisan serve`).
2. Mở trình duyệt và truy cập vào đường dẫn sau:
   👉 **[http://127.0.0.1:8000/google/auth](http://127.0.0.1:8000/google/auth)**
3. Màn hình đăng nhập Google sẽ hiện ra. Hãy **chọn đúng tài khoản Gmail** mà bạn vừa thêm ở mục Test Users.
4. Nếu có màn hình cảnh báo "App isn't verified", hãy chọn **Continue** (Tiếp tục).
5. Tick chọn **Cho phép ứng dụng quản lý file trên Google Drive** rồi bấm Continue.
6. Sau khi thành công, trình duyệt sẽ in ra một thông báo kèm theo đoạn mã `refresh_token` rất dài.
7. Copy đoạn mã rối rắm đằng sau chữ `"refresh_token":` (không copy dấu ngoặc kép).
8. Dán đoạn mã đó vào biến cuối cùng trong file `.env`:
   ```env
   GOOGLE_DRIVE_REFRESH_TOKEN=1//0e6uJ0c8otAu...
   ```

---

## Bước 4: Chạy thử nghiệm!

1. Vào hệ thống web của bạn với tư cách Admin.
2. Tải lên một file `.zip`.
3. Quan sát thư mục `Photonow Deliverables` trên tài khoản Google Drive cá nhân của bạn.
4. File ZIP sẽ tự động "hạ cánh" vào đó và đường link tải về tốc độ cao sẽ được gửi thẳng đến giao diện của khách hàng!

> **Lưu ý về dung lượng:** Vì sử dụng OAuth 2.0, các file tải lên sẽ được tính trực tiếp vào 15GB dung lượng miễn phí của tài khoản Gmail mà bạn vừa cấp quyền. Nếu hệ thống lớn dần, bạn chỉ cần mua thêm gói Google One cho tài khoản Gmail đó là dùng thoải mái.
