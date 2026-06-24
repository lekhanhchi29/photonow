# Hướng Dẫn Hệ Thống Giao Ảnh (Google Drive Hybrid System)

Tài liệu này tổng hợp lại toàn bộ các công việc và luồng hoạt động của tính năng giao ảnh mới nhất, kết hợp giữa lưu trữ Server (ảnh xem trước) và Google Drive (file gốc).

## 1. Các thay đổi về Database & Code
1. **Migration:**
   - Thêm cột `deliverable_zip_link` vào bảng `bookings` để lưu đường dẫn Google Drive của file ZIP gốc.
   - Tạo bảng `booking_galleries` (chứa `booking_id`, `image_path`) để lưu các ảnh xem trước (Preview).
2. **Model:**
   - Cập nhật `Booking.php`: Khai báo `$fillable` mới và thêm Relationship `galleries()`.
   - Tạo `BookingGallery.php` Model.
3. **Thư viện (Packages):**
   - Đã cài đặt `google/apiclient` (Giao tiếp API Google Drive).
   - Đã cài đặt `intervention/image` (Hỗ trợ nén kích thước ảnh xem trước).
4. **Xử lý nền (Background Job):**
   - Tạo `ProcessBookingDelivery` Job để đẩy file zip khổng lồ lên Google Drive ngầm, giúp web không bị treo.
   - Tạo `GoogleDriveService` để thực hiện gọi API upload lên Drive và mở quyền public (Anyone with link can view).

---

## 2. Luồng hoạt động của Thợ ảnh (Photographer Flow)
- **Đường dẫn:** `/photographer/delivery/{id}`
- **Giao diện:** Chia làm 2 phần:
  1. **Kéo thả ảnh xem trước (Dropzone):** Thợ ảnh kéo thả nhiều ảnh cùng lúc. File sẽ được đẩy rời rạc lên server (chống quá tải), đi qua hàm `uploadPreview()`, được thu nhỏ/giảm dung lượng, rồi lưu vào bảng `booking_galleries`.
  2. **Tải lên file gốc (.ZIP/.RAR):** Thợ ảnh chọn 1 cục file nén khổng lồ. Hàm `uploadZip()` sẽ nhận file này, cất tạm vào thư mục local server, rồi gọi Job `ProcessBookingDelivery` xử lý chạy ngầm. Trạng thái Booking được đổi thành `COMPLETED`.

---

## 3. Luồng hoạt động của Khách hàng (Customer Flow)
- **Đường dẫn:** `/customer/bookings/{id}`
- Khách hàng không có quyền upload, chỉ có quyền xem.
- Ở giữa trang hiển thị bộ **Lưới ảnh Xem Trước** (giao diện bo góc, di chuột bồng bềnh 3D sang trọng). Khách có thể vuốt xem các ảnh đã được nén mượt mà.
- Phía trên cùng trang có thông báo hoàn thành. Nếu Job đã đẩy file zip lên Google Drive xong, sẽ xuất hiện một nút bấm Gradient cực lớn: **"Tải Toàn Bộ Ảnh Gốc (.ZIP)"**. Khách click vào là được điều hướng qua Google Drive để tải.

---

## 4. 🔥 CÁC BƯỚC BẮT BUỘC BẠN CẦN LÀM ĐỂ HỆ THỐNG HOẠT ĐỘNG 🔥

### Bước 4.1: Cấu hình tài khoản Google Service Account
1. Bạn vào **Google Cloud Console**, tạo một Project mới.
2. Bật API **"Google Drive API"**.
3. Tạo một **Service Account** (nó giống như một tài khoản email phụ dạng `tencuaban@my-project.iam.gserviceaccount.com`).
4. Bấm vào Service Account đó, tạo Key (định dạng **JSON**) và tải về máy.
5. Đổi tên file vừa tải về thành `google-credentials.json` và chép nó vào thư mục: `C:\xampp\htdocs\photonow\storage\app\google-credentials.json`.
6. Bạn tạo một thư mục trống tên là "Giao_Anh_Photonow" trên Google Drive *cá nhân* của bạn.
7. Click chuột phải vào thư mục đó -> "Chia sẻ", nhập cái email Service Account (ở bước 3) vào và cấp quyền "Người chỉnh sửa" (Editor).
8. Lấy cái ID thư mục trên link url (ví dụ: `1abCDeFGhiJ...`).
9. Mở file `.env` của project Photonow lên, dán vào:
   ```env
   GOOGLE_DRIVE_MAIN_FOLDER_ID=1abCDeFGhiJ...
   ```

### Bước 4.2: Khởi động Queue Worker
Vì tính năng tải file lên Google Drive là tính năng **chạy ngầm** (để tránh thợ ảnh bị đứt mạng hoặc đứng máy), bạn bắt buộc phải bật "người công nhân" (worker) để xử lý hàng đợi.
- Mở một terminal/cmd riêng biệt trong thư mục dự án và chạy:
  ```bash
  php artisan queue:work
  ```
*(Lưu ý: Nếu đẩy lên hosting/VPS thật, bạn cần dùng công cụ Supervisor để giữ cho cái lệnh này chạy mãi mãi 24/7).*
