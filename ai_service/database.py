import chromadb
from langchain_community.document_loaders import TextLoader
from langchain_huggingface import HuggingFaceEmbeddings
from langchain_community.vectorstores import Chroma
from langchain_core.documents import Document

# Initialize ChromaDB client
chroma_client = chromadb.PersistentClient(path="./chroma_db")

# Use a lightweight multilingual embedding model for Vietnamese
embedding_model_name = "keepitreal/vietnamese-sbert"
embeddings = HuggingFaceEmbeddings(model_name=embedding_model_name)

# Create or get a collection
collection_name = "photonow_data"
vector_store = Chroma(
    client=chroma_client,
    collection_name=collection_name,
    embedding_function=embeddings,
)

def add_documents_to_db(documents: list[Document]):
    """
    Adds documents to the vector database.
    documents: List of Langchain Document objects
    """
    vector_store.add_documents(documents)
    print(f"Added {len(documents)} documents to the vector database.")

def search_documents(query: str, k: int = 3):
    """
    Searches the vector database for the most relevant documents.
    """
    results = vector_store.similarity_search(query, k=k)
    return results

if __name__ == "__main__":
    # Example usage / seeding data
    sample_docs = [
        Document(
            page_content="Gói chụp ảnh cưới Basic: Bao gồm 1 thợ chụp, chụp trong nửa ngày, 200 ảnh đã chỉnh sửa. Giá: 5.000.000 VNĐ.",
            metadata={"category": "package", "type": "wedding"}
        ),
        Document(
            page_content="Thợ ảnh Nguyễn Văn A: Có 5 năm kinh nghiệm chụp ảnh cưới và chân dung. Phong cách lãng mạn, tự nhiên. Đánh giá 4.9 sao.",
            metadata={"category": "photographer", "style": "romantic"}
        ),
        Document(
            page_content="Gói chụp ngoại cảnh chân dung: 1 thợ chụp, 2 giờ chụp, 30 ảnh chỉnh sửa. Giá: 1.500.000 VNĐ.",
            metadata={"category": "package", "type": "portrait"}
        )
    ]
    # Uncomment to seed the database
    add_documents_to_db(sample_docs)
    print("Vector database setup is ready.")
