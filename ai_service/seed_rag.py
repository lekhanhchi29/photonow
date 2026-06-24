"""
seed_rag.py
-----------
Bơm dữ liệu mẫu vào ChromaDB để RAG có thông tin trả lời khách.
Chạy 1 lần duy nhất (hoặc chạy lại khi muốn cập nhật dữ liệu).

    python seed_rag.py

Sau khi chạy xong, khởi động lại main.py là AI đã có kiến thức.
"""

import sys
import os
sys.path.append(os.path.dirname(os.path.abspath(__file__)))

from database import chroma_client, collection_name, embeddings
from langchain_core.documents import Document
from langchain_community.vectorstores import Chroma

# ── Xóa dữ liệu cũ để tránh trùng lặp ──────────────────────────────────────
try:
    chroma_client.delete_collection(collection_name)
    print("🗑  Đã xóa collection cũ.")
except Exception:
    pass

# Khởi tạo lại vector_store với collection mới
vector_store = Chroma(
    client=chroma_client,
    collection_name=collection_name,
    embedding_function=embeddings,
)

# ── 1. CHÍNH SÁCH & QUY TRÌNH ───────────────────────────────────────────────
policy_docs = [
    Document(
        page_content="""Quy trình đặt lịch chụp ảnh trên Photonow:
1. Khách chọn thể loại chụp (cá nhân, cặp đôi, gia đình, HSSV, sự kiện, ảnh cưới).
2. Chọn phong cách / bối cảnh mong muốn.
3. Chọn tỉnh thành và ngày chụp dự kiến.
4. Hệ thống tự động lọc nhiếp ảnh gia phù hợp đang trống lịch.
5. Xem portfolio và đặt cọc 30% để giữ lịch.
6. Buổi chụp diễn ra, nhận ảnh gốc trong 24h qua Google Drive.""",
        metadata={"category": "policy", "topic": "booking_process"}
    ),
    Document(
        page_content="""Chính sách thanh toán và đặt cọc Photonow:
- Đặt cọc 30% giá trị gói chụp để giữ lịch.
- Thanh toán phần còn lại sau khi buổi chụp kết thúc.
- Hỗ trợ thanh toán qua: chuyển khoản ngân hàng, MoMo, ZaloPay, thẻ tín dụng.
- Hoàn cọc 100% nếu hủy trước 48 tiếng.
- Hoàn cọc 50% nếu hủy trước 24 tiếng.
- Không hoàn cọc nếu hủy trong vòng 24 tiếng.""",
        metadata={"category": "policy", "topic": "payment"}
    ),
    Document(
        page_content="""Chính sách hủy và dời lịch chụp ảnh Photonow:
- Khách có thể dời/hủy lịch qua mục "Lịch hẹn của tôi" trên ứng dụng.
- Dời lịch miễn phí nếu thực hiện trước 48 tiếng so với giờ chụp.
- Trường hợp thời tiết xấu bất khả kháng: Photonow hỗ trợ dời lịch miễn phí, hai bên thỏa thuận ngày mới.
- Nếu nhiếp ảnh gia hủy: hoàn cọc 100% và được ưu tiên ghép thợ mới miễn phí.""",
        metadata={"category": "policy", "topic": "cancellation"}
    ),
    Document(
        page_content="""Chính sách nhận ảnh và chỉnh sửa:
- Ảnh gốc (RAW/JPEG) được giao trong vòng 24 giờ sau buổi chụp qua Google Drive.
- Số ảnh chỉnh sửa kỹ (retouch) phụ thuộc vào gói:
  + Gói Cơ bản: 10 ảnh retouch.
  + Gói Tiêu chuẩn: 20 ảnh retouch.
  + Gói Cao cấp: 30-50 ảnh retouch.
- Khách được yêu cầu chỉnh sửa thêm 1 lần miễn phí trong 7 ngày sau khi nhận ảnh.""",
        metadata={"category": "policy", "topic": "photo_delivery"}
    ),
    Document(
        page_content="""Chính sách đảm bảo chất lượng Photonow:
- Tất cả nhiếp ảnh gia trên Photonow đều được kiểm duyệt portfolio trước khi đăng ký.
- Hệ thống đánh giá sao sau mỗi buổi chụp (1-5 sao).
- Nếu khách không hài lòng, Photonow hỗ trợ giải quyết khiếu nại trong 48 giờ.
- Cam kết hoàn tiền hoặc chụp lại miễn phí nếu chất lượng không đạt.""",
        metadata={"category": "policy", "topic": "quality_guarantee"}
    ),
]

# ── 2. CÁC GÓI CHỤP & GIÁ ───────────────────────────────────────────────────
package_docs = [
    Document(
        page_content="""Gói chụp ảnh Cá nhân - Cơ bản:
- Thời gian: 1 giờ chụp.
- Số ảnh: 50 ảnh gốc, 10 ảnh retouch kỹ.
- Địa điểm: Studio hoặc ngoại cảnh trong thành phố.
- Giá: 500.000 - 800.000 VNĐ (tùy khu vực và thợ).
- Phù hợp: ảnh profile, ảnh cá nhân đơn giản, ảnh mạng xã hội.""",
        metadata={"category": "package", "type": "individual", "tier": "basic"}
    ),
    Document(
        page_content="""Gói chụp ảnh Cá nhân - Tiêu chuẩn:
- Thời gian: 2 giờ chụp.
- Số ảnh: 100 ảnh gốc, 20 ảnh retouch kỹ.
- Địa điểm: Studio hoặc ngoại cảnh, di chuyển 1-2 điểm.
- Giá: 1.000.000 - 1.500.000 VNĐ.
- Phù hợp: ảnh cá nhân phong cách, lookbook, business profile.""",
        metadata={"category": "package", "type": "individual", "tier": "standard"}
    ),
    Document(
        page_content="""Gói chụp ảnh Cặp đôi - Tiêu chuẩn:
- Thời gian: 2 giờ chụp.
- Số ảnh: 100 ảnh gốc, 20 ảnh retouch kỹ.
- Địa điểm: Ngoại cảnh, di chuyển 2 điểm.
- Giá: 1.200.000 - 2.000.000 VNĐ.
- Phù hợp: ảnh couple, kỷ niệm ngày yêu, pre-wedding đơn giản.""",
        metadata={"category": "package", "type": "couple", "tier": "standard"}
    ),
    Document(
        page_content="""Gói chụp ảnh Gia đình - Tiêu chuẩn:
- Thời gian: 2-3 giờ chụp.
- Số ảnh: 150 ảnh gốc, 25 ảnh retouch kỹ.
- Số người: 3-10 người.
- Địa điểm: Studio hoặc ngoại cảnh.
- Giá: 2.000.000 - 3.500.000 VNĐ.
- Phù hợp: ảnh gia đình, chụp bầu, kỷ niệm, đại gia đình.""",
        metadata={"category": "package", "type": "family", "tier": "standard"}
    ),
    Document(
        page_content="""Gói chụp ảnh Cưới - Tiêu chuẩn:
- Thời gian: Nửa ngày (4 giờ).
- Số ảnh: 300 ảnh gốc, 30 ảnh retouch kỹ.
- Địa điểm: Studio + ngoại cảnh, di chuyển 2-3 điểm.
- Giá: 5.000.000 - 8.000.000 VNĐ.
- Bao gồm: hoa cầm tay, trang trí cơ bản.
- Phù hợp: pre-wedding, ảnh cưới phong cách Hàn Quốc, vintage, cổ điển.""",
        metadata={"category": "package", "type": "wedding", "tier": "standard"}
    ),
    Document(
        page_content="""Gói chụp ảnh Cưới - Cao cấp (Full day):
- Thời gian: Cả ngày (8 giờ).
- Số ảnh: 500+ ảnh gốc, 50 ảnh retouch kỹ.
- Địa điểm: Không giới hạn điểm chụp trong thành phố.
- Giá: 10.000.000 - 20.000.000 VNĐ.
- Bao gồm: hoa, trang trí, make-up cơ bản, album ảnh 20 trang.
- Phù hợp: ảnh cưới trọn gói, phóng sự cưới.""",
        metadata={"category": "package", "type": "wedding", "tier": "premium"}
    ),
    Document(
        page_content="""Gói chụp ảnh HSSV (Học sinh - Sinh viên):
- Thời gian: 1.5 - 2 giờ chụp.
- Số ảnh: 80 ảnh gốc, 15 ảnh retouch kỹ.
- Địa điểm: Sân trường, ngoại cảnh, studio.
- Giá: 600.000 - 1.200.000 VNĐ.
- Phong cách phổ biến: kỷ yếu, tốt nghiệp, áo dài, party, dã ngoại, Y2K.
- Ưu đãi nhóm: giảm 10% khi đặt từ 5 người trở lên.""",
        metadata={"category": "package", "type": "hssv", "tier": "standard"}
    ),
    Document(
        page_content="""Gói chụp ảnh Sự kiện doanh nghiệp:
- Thời gian: Theo yêu cầu (tính theo giờ hoặc cả ngày).
- Giá: 2.000.000 VNĐ/4 giờ, 3.500.000 VNĐ/8 giờ.
- Bao gồm: ảnh gốc toàn bộ, giao ảnh trong 24h.
- Phù hợp: hội nghị, khai trương, team building, giải chạy, triển lãm.""",
        metadata={"category": "package", "type": "event", "tier": "standard"}
    ),
]

# ── 3. NHIẾP ẢNH GIA MẪU ────────────────────────────────────────────────────
photographer_docs = [
    Document(
        page_content="""Nhiếp ảnh gia Minh Tuấn - Hà Nội:
- Kinh nghiệm: 7 năm.
- Chuyên: ảnh cưới, cặp đôi, phong cách lãng mạn, vintage, Hàn Quốc.
- Đánh giá: 4.9/5 sao (120 lượt đánh giá).
- Giá khởi điểm: 1.500.000 VNĐ.
- Khu vực: Hà Nội, có thể đi tỉnh lân cận.""",
        metadata={"category": "photographer", "location": "hà nội", "style": "wedding,romantic,vintage"}
    ),
    Document(
        page_content="""Nhiếp ảnh gia Thanh Hà - TP.HCM:
- Kinh nghiệm: 5 năm.
- Chuyên: ảnh cá nhân, HSSV, street style, Y2K, nàng thơ.
- Đánh giá: 4.8/5 sao (95 lượt đánh giá).
- Giá khởi điểm: 800.000 VNĐ.
- Khu vực: TP.HCM, Bình Dương, Đồng Nai.""",
        metadata={"category": "photographer", "location": "tp.hcm", "style": "individual,hssv,street,y2k"}
    ),
    Document(
        page_content="""Nhiếp ảnh gia Quốc Bảo - Đà Nẵng:
- Kinh nghiệm: 6 năm.
- Chuyên: ảnh cưới, gia đình, sự kiện, chụp bầu, phóng sự.
- Đánh giá: 4.9/5 sao (80 lượt đánh giá).
- Giá khởi điểm: 2.000.000 VNĐ.
- Khu vực: Đà Nẵng, Hội An, Huế.""",
        metadata={"category": "photographer", "location": "đà nẵng", "style": "wedding,family,event"}
    ),
    Document(
        page_content="""Nhiếp ảnh gia Lan Anh - TP.HCM:
- Kinh nghiệm: 4 năm.
- Chuyên: ảnh cưới phong cách Hàn Quốc, film, tối giản, couple.
- Đánh giá: 4.7/5 sao (60 lượt đánh giá).
- Giá khởi điểm: 1.200.000 VNĐ.
- Khu vực: TP.HCM.""",
        metadata={"category": "photographer", "location": "tp.hcm", "style": "wedding,korean,film,couple"}
    ),
    Document(
        page_content="""Nhiếp ảnh gia Hoàng Long - Hà Nội:
- Kinh nghiệm: 8 năm.
- Chuyên: sự kiện doanh nghiệp, hội nghị, khai trương, team building.
- Đánh giá: 4.8/5 sao (150 lượt đánh giá).
- Giá khởi điểm: 2.000.000 VNĐ/buổi.
- Khu vực: Hà Nội, các tỉnh miền Bắc.""",
        metadata={"category": "photographer", "location": "hà nội", "style": "event,corporate"}
    ),
]

# ── 4. FAQ ───────────────────────────────────────────────────────────────────
faq_docs = [
    Document(
        page_content="""Câu hỏi: Chụp ảnh có cần chuẩn bị gì không?
Trả lời: Khách nên chuẩn bị 2-3 bộ trang phục phù hợp phong cách, trang điểm nhẹ (nếu muốn), 
và trao đổi trước với thợ về mood/concept qua chat trên ứng dụng. 
Thợ sẽ tư vấn thêm về địa điểm và phục trang khi xác nhận lịch.""",
        metadata={"category": "faq", "topic": "preparation"}
    ),
    Document(
        page_content="""Câu hỏi: Nếu tôi không ưng ảnh thì sao?
Trả lời: Photonow có chính sách bảo vệ khách hàng. Nếu ảnh không đạt chất lượng như mô tả, 
khách có thể khiếu nại trong vòng 7 ngày sau khi nhận ảnh. 
Photonow sẽ hỗ trợ chụp lại miễn phí hoặc hoàn tiền tùy trường hợp.""",
        metadata={"category": "faq", "topic": "complaint"}
    ),
    Document(
        page_content="""Câu hỏi: Có thể đặt lịch gấp trong ngày không?
Trả lời: Có thể, nếu có nhiếp ảnh gia trống lịch trong ngày. 
Khách đặt lịch gấp (dưới 24h) sẽ được hệ thống ưu tiên ghép thợ nhanh nhất. 
Tuy nhiên để đảm bảo có thợ phù hợp, nên đặt trước ít nhất 1-2 ngày.""",
        metadata={"category": "faq", "topic": "urgent_booking"}
    ),
    Document(
        page_content="""Câu hỏi: Giá trên app có bao gồm di chuyển không?
Trả lời: Giá niêm yết trên Photonow là giá chụp tại địa điểm trong thành phố thợ đăng ký. 
Nếu địa điểm chụp xa trung tâm hoặc ngoại tỉnh, có thể phát sinh phí di chuyển 
(thỏa thuận trực tiếp với thợ trước khi đặt cọc).""",
        metadata={"category": "faq", "topic": "travel_fee"}
    ),
    Document(
        page_content="""Câu hỏi: Photonow có thợ ở tỉnh nhỏ không?
Trả lời: Photonow hiện có mạng lưới nhiếp ảnh gia tại hầu hết 63 tỉnh thành Việt Nam. 
Ở các tỉnh nhỏ số lượng thợ ít hơn nhưng vẫn có. 
Khách lọc theo tỉnh thành trên app để xem thợ đang hoạt động tại khu vực đó.""",
        metadata={"category": "faq", "topic": "coverage"}
    ),
    Document(
        page_content="""Câu hỏi: Có được xem ảnh mẫu của thợ trước khi đặt không?
Trả lời: Có. Mỗi nhiếp ảnh gia trên Photonow đều có trang profile với portfolio đầy đủ, 
bao gồm album ảnh theo từng phong cách, đánh giá từ khách trước, 
số năm kinh nghiệm và mức giá. Khách nên xem kỹ trước khi đặt cọc.""",
        metadata={"category": "faq", "topic": "portfolio"}
    ),
]

# ── Seed tất cả vào ChromaDB ─────────────────────────────────────────────────
all_docs = policy_docs + package_docs + photographer_docs + faq_docs

print(f"📦 Đang bơm {len(all_docs)} tài liệu vào ChromaDB...")
vector_store.add_documents(all_docs)

print(f"""
✅ Seed RAG thành công!
   - Chính sách & quy trình : {len(policy_docs)} docs
   - Gói chụp & giá         : {len(package_docs)} docs
   - Nhiếp ảnh gia mẫu      : {len(photographer_docs)} docs
   - FAQ                    : {len(faq_docs)} docs
   ─────────────────────────────
   Tổng                     : {len(all_docs)} docs

👉 Khởi động lại main.py để AI dùng được dữ liệu mới!
""")
