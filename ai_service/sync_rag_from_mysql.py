"""
sync_rag_from_mysql.py
----------------------
Kéo dữ liệu thật từ MySQL (thợ chụp, gói chụp) vào ChromaDB.
Chạy thủ công khi có dữ liệu mới, hoặc đặt cron job chạy định kỳ.

Cài đặt:
    pip install mysql-connector-python

Cách dùng:
    python sync_rag_from_mysql.py

Cấu hình kết nối DB ở phần CONFIG bên dưới.
"""

import sys, os
sys.path.append(os.path.dirname(os.path.abspath(__file__)))

from database import chroma_client, collection_name, embeddings
from langchain_core.documents import Document
from langchain_community.vectorstores import Chroma
import mysql.connector

# ── CONFIG: sửa thông tin DB của bạn ────────────────────────────────────────
DB_CONFIG = {
    "host":     os.environ.get("DB_HOST", "127.0.0.1"),
    "port":     int(os.environ.get("DB_PORT", 3306)),
    "user":     os.environ.get("DB_USER", "root"),
    "password": os.environ.get("DB_PASSWORD", ""),
    "database": os.environ.get("DB_NAME", "photonow"),
}

# ── Helpers ──────────────────────────────────────────────────────────────────

def get_connection():
    return mysql.connector.connect(**DB_CONFIG)


def fetch_photographers(cursor) -> list[Document]:
    """
    Kéo danh sách nhiếp ảnh gia từ MySQL.
    """
    cursor.execute("""
        SELECT 
            p.id,
            u.name,
            p.exp_years,
            p.rating,
            loc.name AS location_name,
            GROUP_CONCAT(DISTINCT c.name SEPARATOR ', ') AS categories,
            p.bio
        FROM photographers p
        JOIN users u ON p.user_id = u.id
        LEFT JOIN locations loc ON p.location_id = loc.id
        LEFT JOIN photographer_categories pc ON pc.photographer_id = p.id
        LEFT JOIN categories c ON c.id = pc.category_id
        GROUP BY p.id
        LIMIT 500
    """)
    rows = cursor.fetchall()
    docs = []
    for r in rows:
        pid, name, exp, rating, loc_name, cats, bio = r
        content = f"""Nhiếp ảnh gia {name}:
- Kinh nghiệm: {exp or '?'} năm.
- Chuyên môn: {cats or 'đa dạng'}.
- Đánh giá: {rating or '?'}/5 sao.
- Khu vực hoạt động: {loc_name or '?'}.
{f'- Giới thiệu: {bio}' if bio else ''}""".strip()

        docs.append(Document(
            page_content=content,
            metadata={
                "category":   "photographer",
                "source_id":  str(pid),
                "name":       name or "",
                "location":   (loc_name or "").lower(),
                "style":      (cats or "").lower(),
            }
        ))
    return docs


def fetch_packages(cursor) -> list[Document]:
    """
    Hệ thống hiện tại không có bảng packages trong DB, trả về rỗng.
    """
    return []


def fetch_policies(cursor) -> list[Document]:
    """
    Kéo chính sách/FAQ từ bảng cms hoặc settings nếu có.
    Nếu không có bảng này, bỏ qua — dữ liệu chính sách đã có trong seed_rag.py.
    """
    try:
        cursor.execute("""
            SELECT title, content FROM cms_pages
            WHERE category IN ('policy', 'faq') AND is_active = 1
        """)
        rows = cursor.fetchall()
        return [
            Document(
                page_content=f"{title}:\n{content}",
                metadata={"category": "policy", "topic": "cms"}
            )
            for title, content in rows
        ]
    except Exception:
        return []  # bảng không tồn tại → bỏ qua


# ── Main ─────────────────────────────────────────────────────────────────────

def main():
    print("🔌 Kết nối MySQL...")
    try:
        conn   = get_connection()
        cursor = conn.cursor()
        print("✅ Kết nối thành công!\n")
    except Exception as e:
        sys.exit(f"❌ Không kết nối được MySQL: {e}\n   Kiểm tra lại DB_CONFIG trong file này.")

    # Xóa collection cũ để sync sạch
    try:
        chroma_client.delete_collection(collection_name)
        print("🗑  Đã xóa dữ liệu RAG cũ.\n")
    except Exception:
        pass

    # Khởi tạo lại vector_store với collection mới
    vector_store = Chroma(
        client=chroma_client,
        collection_name=collection_name,
        embedding_function=embeddings,
    )

    all_docs = []

    print("📸 Kéo nhiếp ảnh gia...")
    photographer_docs = fetch_photographers(cursor)
    all_docs.extend(photographer_docs)
    print(f"   → {len(photographer_docs)} nhiếp ảnh gia")

    print("📦 Kéo gói chụp & giá...")
    package_docs = fetch_packages(cursor)
    all_docs.extend(package_docs)
    print(f"   → {len(package_docs)} gói chụp")

    print("📋 Kéo chính sách/FAQ...")
    policy_docs = fetch_policies(cursor)
    all_docs.extend(policy_docs)
    print(f"   → {len(policy_docs)} tài liệu chính sách")

    cursor.close()
    conn.close()

    if not all_docs:
        print("\n⚠ Không có dữ liệu nào kéo được. Kiểm tra lại tên bảng trong script.")
        return

    print(f"\n💾 Đang bơm {len(all_docs)} tài liệu vào ChromaDB...")
    vector_store.add_documents(all_docs)

    print(f"""
✅ Sync hoàn tất!
   Tổng: {len(all_docs)} tài liệu → ChromaDB sẵn sàng.

👉 Khởi động lại main.py để AI dùng dữ liệu mới!
""")


if __name__ == "__main__":
    main()
