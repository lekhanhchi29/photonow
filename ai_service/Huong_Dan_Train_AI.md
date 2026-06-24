# HƯỚNG DẪN CHI TIẾT QUY TRÌNH HUẤN LUYỆN (FINE-TUNE) AI CHO DỰ ÁN PHOTONOW

Tài liệu này sẽ hướng dẫn bạn từng bước một từ cách chuẩn bị dữ liệu cho đến khi mang mô hình AI đã thông minh hơn về chạy trên hệ thống của mình.

> [!NOTE]
> **Khái niệm cơ bản:** Fine-tuning (Huấn luyện tinh chỉnh) là quá trình bạn dạy cho một AI có sẵn (như Qwen/Llama) cách nói chuyện, xưng hô và giải quyết những tình huống đặc thù của riêng nền tảng Photonow, dựa trên các câu hỏi đáp mẫu bạn đưa ra.

---

## BƯỚC 1: CHUẨN BỊ DỮ LIỆU HUẤN LUYỆN (TRÊN MÁY TÍNH CỦA BẠN)

Bạn không cần biết code AI, chỉ cần biết nhập văn bản là có thể dạy AI.

1. Mở file `ai_service/prepare_dataset.py`.
2. Tìm đến biến `conversations = [...]`. Đây là danh sách các kịch bản mẫu.
3. Thêm các câu hỏi của khách hàng và câu trả lời mẫu mà bạn muốn AI học theo. 
   **Mẹo:** Hãy viết câu trả lời với đúng văn phong (Dạ, em, anh/chị) và thái độ phục vụ mà bạn muốn AI thể hiện.
4. Mở Terminal (Cmd/PowerShell) tại thư mục `ai_service` và chạy lệnh:
   ```bash
   python prepare_dataset.py
   ```
5. Hệ thống sẽ báo tạo thành công và xuất ra một file tên là `dataset.jsonl` nằm ở thư mục gốc của dự án (`photonow/dataset.jsonl`). Đây chính là cuốn "sách giáo khoa" để mang đi dạy AI.

---

## BƯỚC 2: KHỞI TẠO MÔI TRƯỜNG DẠY HỌC (TRÊN GOOGLE COLAB)

Vì việc huấn luyện AI đòi hỏi máy tính cấu hình cực mạnh (đặc biệt là Card đồ họa - GPU), chúng ta sẽ "mượn" siêu máy tính miễn phí của Google để làm việc này.

1. Truy cập vào [Google Colab](https://colab.research.google.com/).
2. Đăng nhập bằng tài khoản Google của bạn.
3. Chọn **New Notebook** (Tạo sổ tay mới).
4. Cấu hình để bật GPU (Bắt buộc):
   - Trên thanh menu, chọn **Runtime** -> **Change runtime type** (Thay đổi loại thời gian chạy).
   - Ở mục **Hardware accelerator** (Trình tăng tốc phần cứng), chọn **T4 GPU**.
   - Bấm **Save** (Lưu).

---

## BƯỚC 3: TẢI DỮ LIỆU & MÃ NGUỒN LÊN COLAB

1. Ở menu bên trái của màn hình Colab, có một biểu tượng hình **Thư mục (Files)**, hãy click vào đó.
2. Bấm vào biểu tượng **Upload** (Tải lên) hoặc kéo thả file `dataset.jsonl` (vừa tạo ở Bước 1) vào ô trống này. Chờ một lát để file tải lên hoàn tất.
3. Quay lại máy tính của bạn, mở file `ai_service/finetune_model.py`.
4. Copy **TOÀN BỘ** nội dung (code) bên trong file này.
5. Quay lại Colab, dán toàn bộ code đó vào ô code trống trên màn hình.

---

## BƯỚC 4: TIẾN HÀNH HUẤN LUYỆN AI

1. Tại ô code mà bạn vừa dán trên Colab, bấm nút **Play** (biểu tượng hình tam giác) ở góc trái của ô code đó để bắt đầu chạy.
2. Chờ đợi AI đi học. Tùy thuộc vào số lượng câu hỏi bạn đưa vào file `dataset.jsonl` mà thời gian sẽ dao động từ 10 phút đến 1 tiếng.
3. Quá trình chạy sẽ tự động thực hiện các việc:
   - Cài đặt các công cụ AI (Unsloth, Transformers).
   - Tải "não bộ" cơ bản của mô hình AI (`Qwen/Qwen2.5-1.5B-Instruct`).
   - Đọc sách giáo khoa (`dataset.jsonl`).
   - Huấn luyện và tự động nén mô hình lại (xuất ra file GGUF) để máy tính Windows của bạn chạy được nhẹ nhàng.

---

## BƯỚC 5: MANG "BỘ NÃO" MỚI VỀ TÍCH HỢP VÀO PHOTONOW

1. Sau khi code trên Colab chạy đến dòng cuối cùng (Báo "THÀNH CÔNG!"), nhìn sang thanh Thư mục bên trái, bạn sẽ thấy một thư mục mới có tên là `photonow_model`.
2. Click vào thư mục đó, bên trong sẽ có các file đuôi `.gguf`. 
3. Tải file `.gguf` này về máy tính của bạn (bấm chuột phải vào file -> Download).
4. Đem file `.gguf` mới tải về chép đè vào thư mục `ai_service/models/` trong máy tính của bạn.
5. Khởi động lại AI Service của dự án:
   - Chạy lại lệnh `python main.py` hoặc restart server.
   - Thử nhắn tin hỏi các câu hỏi mà bạn vừa dạy, AI lúc này đã thông minh hơn và biết trả lời theo đúng kịch bản bạn đào tạo!

> [!TIP]
> **Bao lâu thì nên train lại 1 lần?**
> Bạn không cần train lại mỗi ngày. Chỉ khi nào có sự thay đổi lớn về **Cách thức phục vụ**, **Chính sách mới**, hoặc AI hay **trả lời sai một tình huống lặp đi lặp lại**, bạn mới cần tổng hợp các câu đúng vào `prepare_dataset.py` và train lại. Dữ liệu bảng giá sẽ được hệ thống RAG lo, nên bạn không cần train giá tiền.
