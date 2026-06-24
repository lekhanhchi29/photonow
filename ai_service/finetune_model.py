
# ==========================================
# CÀI ĐẶT THƯ VIỆN
# ==========================================
# !pip install "unsloth[colab-new] @ git+https://github.com/unslothai/unsloth.git"
# !pip install --no-deps xformers trl peft accelerate bitsandbytes

# ==========================================
# CODE HUẤN LUYỆN
# ==========================================
from unsloth import FastLanguageModel
import torch
from datasets import load_dataset
from trl import SFTTrainer
from transformers import TrainingArguments

# 1. Cấu hình mô hình
max_seq_length = 2048
dtype = None 
load_in_4bit = True # BẮT BUỘC ĐỂ DÙNG RAM ÍT

model, tokenizer = FastLanguageModel.from_pretrained(
    model_name = "Qwen/Qwen2.5-7B-Instruct", # Dùng model 1.5B cực nhẹ và thông minh
    max_seq_length = max_seq_length,
    dtype = dtype,
    load_in_4bit = load_in_4bit,
)

# 2. Thêm LoRA Adapters (Chỉ train 1 phần nhỏ của model để tiết kiệm)
model = FastLanguageModel.get_peft_model(
    model,
    r = 16, 
    target_modules = ["q_proj", "k_proj", "v_proj", "o_proj", "gate_proj", "up_proj", "down_proj"],
    lora_alpha = 16,
    lora_dropout = 0,
    bias = "none",
    use_gradient_checkpointing = "unsloth",
    random_state = 3407,
    use_rslora = False,
)

# 3. Load Dataset
# Chú ý: Đảm bảo bạn đã upload file dataset.jsonl lên Colab
dataset = load_dataset("json", data_files="dataset.jsonl", split="train")

# Chuẩn bị Chat Template để map với dữ liệu
from unsloth.chat_templates import get_chat_template
tokenizer = get_chat_template(
    tokenizer,
    chat_template = "chatml", # Dùng chuẩn ChatML
)

def formatting_prompts_func(examples):
    convos = examples["messages"]
    texts = [tokenizer.apply_chat_template(convo, tokenize = False, add_generation_prompt = False) for convo in convos]
    return { "text" : texts }

dataset = dataset.map(formatting_prompts_func, batched = True)

# 4. Cấu hình quá trình huấn luyện
trainer = SFTTrainer(
    model = model,
    processing_class = tokenizer,
    train_dataset = dataset,
    dataset_text_field = "text",
    max_seq_length = max_seq_length,
    dataset_num_proc = 2,
    packing = False, # Có thể để True nếu dữ liệu rất lớn
    args = TrainingArguments(
        per_device_train_batch_size = 2,
        gradient_accumulation_steps = 4,
        warmup_steps = 5,
        num_train_epochs = 1, # Chạy đúng 1 vòng qua toàn bộ 10,000 câu hỏi
        # max_steps = 60, # Đã tắt max_steps để model học hết dữ liệu
        learning_rate = 2e-4,
        fp16 = not torch.cuda.is_bf16_supported(),
        bf16 = torch.cuda.is_bf16_supported(),
        logging_steps = 10, # Báo cáo log sau mỗi 10 bước cho đỡ rối mắt
        optim = "adamw_8bit",
        weight_decay = 0.01,
        lr_scheduler_type = "linear",
        seed = 3407,
        output_dir = "outputs",
        save_strategy = "no", # Tắt tự động lưu nháp để tránh PicklingError
    ),
)

print("BẮT ĐẦU HUẤN LUYỆN...")
trainer_stats = trainer.train()
print("HUẤN LUYỆN XONG!")

# 5. Xuất model ra file GGUF (Để mang về Windows chạy)
print("BẮT ĐẦU XUẤT RA FILE GGUF...")
model.save_pretrained_gguf("photonow_model", tokenizer, quantization_method = "q4_k_m")
print("THÀNH CÔNG! Hãy tải thư mục photonow_model (chứa file .gguf) về máy tính của bạn!")
