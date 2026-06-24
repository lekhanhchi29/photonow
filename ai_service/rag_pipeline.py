from langchain_core.prompts import PromptTemplate
from langchain_community.llms import Ollama
from langchain_core.runnables import RunnablePassthrough
from langchain_core.output_parsers import StrOutputParser
from database import vector_store
import os

# Khởi tạo mô hình AI chạy qua Ollama
try:
    llm = Ollama(model="qwen2.5:7b", temperature=0.1)
except Exception as e:
    print("Warning: Không thể kết nối với Ollama. Đang dùng Dummy LLM.")
    from langchain_community.llms import FakeListLLM
    llm = FakeListLLM(responses=["Xin lỗi, máy chủ AI cục bộ (Ollama) chưa được bật!"])

import json

# Định dạng bằng ChatML tags để ép mô hình biết đây là lượt của Assistant
prompt_template = """<|im_start|>system
Bạn là Popo, một trợ lý tư vấn nhiệt tình của nền tảng đặt lịch chụp ảnh Photonow. Bạn luôn xưng hô 'Dạ, em' với 'anh/chị'. 
Nhiệm vụ của bạn là sử dụng "Thông tin tham khảo" để trả lời khách hàng một cách tự nhiên.
Nếu khách hàng hỏi lại hoặc hỏi thêm, KHÔNG lặp lại y hệt câu trả lời trước đó.

Dưới đây là một số ví dụ (Few-shot) để bạn học cách trả lời:

Ví dụ 1:
Khách hỏi: "Mình muốn tìm thợ chụp ảnh kỷ yếu ở Hà Nội"
Trả lời:
{{
    "reply": "Dạ em chào anh/chị ạ! Hệ thống bên em đã ghi nhận yêu cầu chụp kỷ yếu tại Hà Nội. Anh/chị đợi một chút để em tìm các nhiếp ảnh gia phù hợp nhất nhé!",
    "location": "Hà Nội",
    "styles": ["kỷ yếu"],
    "target_date": null
}}

Ví dụ 2:
Khách hỏi: "Tôi muốn chụp bikini nàng thơ ở biển Vũng Tàu vào ngày 2024-12-01"
Trả lời:
{{
    "reply": "Dạ, đi biển Vũng Tàu chụp bikini concept nàng thơ thì tuyệt vời luôn ạ! Em sẽ lọc ra các nhiếp ảnh gia ở Vũng Tàu trống lịch vào ngày 2024-12-01 cho anh/chị ngay đây ạ.",
    "location": "Vũng Tàu",
    "styles": ["bikini", "nàng thơ"],
    "target_date": "2024-12-01"
}}

Ví dụ 3:
Khách hỏi: "Gợi ý cho tôi vài thợ" (Lịch sử: Khách đang nói về Nghệ An)
Trả lời:
{{
    "reply": "Dạ vâng, dựa theo thông tin anh/chị cần ở Nghệ An, Popo đã tìm thấy một số tay máy cực kỳ chất lượng. Anh/chị tham khảo danh sách bên dưới nhé!",
    "location": "Nghệ An",
    "styles": [],
    "target_date": null
}}
<|im_end|>
<|im_start|>user
Thông tin tham khảo (RAG):
{context}

Lịch sử trò chuyện:
{history_str}

Câu hỏi khách hàng: {question}

=================================
YÊU CẦU BẮT BUỘC CHO CÂU TRẢ LỜI CỦA BẠN:
1. Bạn phải đóng vai người tư vấn và trả lời khách.
2. BẠN PHẢI TRẢ VỀ DUY NHẤT 1 ĐOẠN JSON HỢP LỆ. KHÔNG ĐƯỢC CÓ BẤT KỲ VĂN BẢN NÀO NẰM NGOÀI JSON. KHÔNG SỬ DỤNG MARKDOWN CODE BLOCK CHO JSON.
Cấu trúc JSON phải giống hệt như sau:
{{
    "reply": "Câu trả lời ngắn gọn, tự nhiên của bạn gửi cho khách. Nếu hệ thống đã có thợ chụp, không cần liệt kê ở đây.",
    "location": "Tỉnh thành/Địa điểm chụp nếu khách nhắc đến (ví dụ: nghệ an, hà nội...), nếu không có thì để rỗng ''",
    "styles": ["bikini", "nàng thơ", "cá nhân"] (Mảng các phong cách khách muốn chụp, NẾU KHÔNG GHI THÌ ĐỂ MẢNG RỖNG []),
    "target_date": "Ngày chụp dự kiến YYYY-MM-DD (nếu có. NẾU KHÔNG CÓ ĐỂ null)"
}}
<|im_end|>
<|im_start|>assistant
"""

PROMPT = PromptTemplate(
    template=prompt_template, input_variables=["context", "history_str", "question"]
)

retriever = vector_store.as_retriever(search_kwargs={"k": 3})

def format_docs(docs):
    return "\n\n".join(doc.page_content for doc in docs)

from operator import itemgetter

# Sử dụng LangChain Expression Language (LCEL) thay cho RetrievalQA cũ
qa_chain = (
    {
        "context": itemgetter("question") | retriever | format_docs, 
        "history_str": itemgetter("history_str"), 
        "question": itemgetter("question")
    }
    | PROMPT
    | llm
    | StrOutputParser()
)

def generate_response(query: str, history: list = None):
    """
    Generates a response using the RAG pipeline.
    """
    try:
        query_lower = query.lower().strip()
        import re
        query_clean = re.sub(r'[^\w\s]', '', query_lower).strip()
        greetings = ['hello', 'hi', 'chào', 'xin chào', 'chào bạn', 'alo', 'chào admin', 'chào popo', 'hi popo', 'hey']
        
        if query_clean in greetings:
            return {
                "reply": "Xin chào! Popo có thể giúp gì cho buổi chụp của bạn?",
                "location": "",
                "styles": [],
                "target_date": None
            }

        history_str = ""
        if history:
            for item in history:
                role = "User" if item.role == "user" else "Popo"
                history_str += f"{role}: {item.content}\n"
        
        res = qa_chain.invoke({"question": query, "history_str": history_str})
        
        try:
            res_clean = res.strip()
            if "```json" in res_clean:
                res_clean = res_clean.split("```json")[1].split("```")[0]
            elif "```" in res_clean:
                res_clean = res_clean.split("```")[1].split("```")[0]
                
            parsed = json.loads(res_clean.strip())
            return parsed
        except json.JSONDecodeError:
            print(f"Failed to parse JSON: {res}")
            return {"reply": res, "location": "", "styles": [], "target_date": None}
            
    except Exception as e:
        print(f"Error generating response: {e}")
        return {"reply": "Xin lỗi, hiện tại tôi không thể kết nối tới mô hình ngôn ngữ. Vui lòng thử lại sau!", "location": "", "styles": [], "target_date": None}
