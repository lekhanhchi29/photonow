# GIẢI THÍCH KIẾN TRÚC VÀ MÃ NGUỒN CỦA AI SERVICE

Thư mục `ai_service` đóng vai trò là một **Microservice độc lập** chuyên xử lý các tác vụ liên quan đến Trí tuệ Nhân tạo (AI) cho hệ thống đặt lịch chụp ảnh Photonow. Hệ thống này được thiết kế theo kiến trúc **RAG (Retrieval-Augmented Generation)** kết hợp với **Fine-tuning**.

Dưới đây là giải thích chi tiết chức năng của từng file trong thư mục này:

---

## 1. Hệ thống chạy thực tế (Runtime / RAG System)
Đây là các file sẽ chạy liên tục trên server để phục vụ khách hàng.

### 📄 `main.py`
- **Vai trò:** Là cánh cửa giao tiếp (API Gateway) của AI Service.
- **Giải thích:** File này sử dụng thư viện `FastAPI` để tạo ra một máy chủ web siêu tốc. Nó cung cấp API Endpoint `/chat`. Khi người dùng gõ câu hỏi trên ứng dụng Laravel/Web, hệ thống web sẽ gọi API này. `main.py` nhận câu hỏi, chuyển cho `rag_pipeline` xử lý, sau đó trả câu trả lời về cho web hiển thị.

### 📄 `database.py`
- **Vai trò:** Bộ não ghi nhớ "Kiến thức thực tế" (Cơ sở dữ liệu Vector - Vector Database).
- **Giải thích:** Khác với database MySQL thông thường, file này dùng `ChromaDB` để lưu trữ dữ liệu dưới dạng "Vector" (các con số toán học). 
  - Nó dùng mô hình `keepitreal/vietnamese-sbert` để hiểu ngữ nghĩa tiếng Việt.
  - Mỗi khi bạn có gói chụp mới, hay thợ chụp mới, dữ liệu sẽ được bơm vào đây. Khi khách hàng hỏi, nó sẽ tìm kiếm những thông tin **có ý nghĩa tương đồng nhất** (Similarity Search) để lấy ra làm tư liệu.

### 📄 `rag_pipeline.py`
- **Vai trò:** Tổng chỉ huy (Orchestrator) kết nối Dữ liệu và AI.
- **Giải thích:** Đây là file thực thi thuật toán RAG. Khi có câu hỏi từ khách hàng (thông qua `main.py`):
  1. Nó lấy câu hỏi đi hỏi `database.py` để rút trích ra các thông tin liên quan (ví dụ: bảng giá, tên thợ).
  2. Nó nhét thông tin rút trích được cùng với câu hỏi của khách vào một cái khung (`PromptTemplate`).
  3. Nó gửi toàn bộ cục dữ liệu đó cho Mô hình AI (được chạy qua `Ollama`) để AI đọc tài liệu và sinh ra câu trả lời tự nhiên nhất.

---

## 2. Hệ thống Huấn luyện (Fine-tuning System)
Đây là các file chỉ dùng khi bạn muốn "Dạy" cho AI khôn hơn (như bạn vừa làm), không chạy trực tiếp trên server lúc phục vụ khách.

### 📄 `prepare_dataset.py`
- **Vai trò:** Công cụ biên soạn sách giáo khoa.
- **Giải thích:** Chứa danh sách các đoạn hội thoại mẫu (do bạn tự định nghĩa). Khi chạy file này, nó sẽ format các đoạn hội thoại đó theo đúng chuẩn ChatML (chuẩn mà các AI như Qwen, Llama hiểu được) và xuất ra file `dataset.jsonl`.

### 📄 `finetune_model.py`
- **Vai trò:** Chương trình nhồi nhét kiến thức (Train script).
- **Giải thích:** File này chứa mã nguồn để chạy trên các siêu máy tính (như Google Colab). Nó sử dụng thư viện `Unsloth` (để tối ưu hóa RAM và tốc độ) và kỹ thuật `LoRA` (chỉ dạy một vùng nhỏ trong não AI để tiết kiệm chi phí). File này sẽ lấy cuốn sách giáo khoa `dataset.jsonl`, bắt mô hình AI lõi đọc đi đọc lại, sau đó nén mô hình thành file `.gguf` để bạn đem về chạy bằng Ollama trong `rag_pipeline.py`.

---

## TỔNG KẾT LUỒNG HOẠT ĐỘNG
1. **Bạn dạy AI:** Dùng `prepare_dataset.py` & `finetune_model.py` -> Tạo ra Mô hình AI hiểu được Văn phong chăm sóc khách hàng của Photonow.
2. **Khách hàng hỏi:** Gửi qua `main.py`.
3. **Tìm dữ liệu:** `rag_pipeline.py` lấy câu hỏi đi móc dữ liệu giá cả/tên thợ từ `database.py`.
4. **Trả lời:** Mô hình AI đọc dữ liệu thực tế, dùng văn phong đã được dạy để trả lời khéo léo cho khách.
