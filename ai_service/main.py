from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import List, Optional
import uvicorn
from rag_pipeline import generate_response

app = FastAPI(title="Photonow AI Service", version="1.0.0")

class ChatHistoryItem(BaseModel):
    role: str
    content: str

class ChatRequest(BaseModel):
    message: str
    user_id: Optional[str] = None
    history: Optional[List[ChatHistoryItem]] = None

class ChatResponse(BaseModel):
    reply: str
    location: Optional[str] = ""
    styles: Optional[List[str]] = []
    target_date: Optional[str] = None

@app.get("/")
def read_root():
    return {"status": "AI Service is running"}

@app.post("/chat", response_model=ChatResponse)
def chat_endpoint(req: ChatRequest):
    # Sử dụng pipeline RAG để trả lời câu hỏi
    data = generate_response(req.message, req.history)
    if isinstance(data, dict):
        return ChatResponse(
            reply=data.get("reply", str(data)),
            location=data.get("location", ""),
            styles=data.get("styles", []),
            target_date=data.get("target_date", None)
        )
    return ChatResponse(reply=str(data))

if __name__ == "__main__":
    uvicorn.run("main:app", host="127.0.0.1", port=8001, reload=True)
