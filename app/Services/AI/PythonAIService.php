<?php

namespace App\Services\AI;

use App\Services\AI\Contracts\AIServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PythonAIService implements AIServiceInterface
{
    public function analyzeCustomerRequest(string $message, array $history = []): array
    {
        try {
            // Gọi sang Python AI Service đang chạy ở port 8001
            $response = Http::timeout(60)->post('http://127.0.0.1:8001/chat', [
                'message' => $message,
                'history' => $history
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Trả về dữ liệu cho Controller.
                return [
                    'reply' => $data['reply'] ?? 'Popo đã nhận được câu trả lời từ AI nhưng không thể hiển thị.',
                    'location' => $data['location'] ?? '', 
                    'styles' => $data['styles'] ?? [], 
                    'target_date' => $data['target_date'] ?? null
                ];
            }

            Log::error('Python AI Service Error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Python AI Service Exception: ' . $e->getMessage());
        }

        // Fallback nếu lỗi
        return [
            'reply' => 'Xin lỗi, Popo đang không thể kết nối tới não bộ AI. Bạn thử lại sau nhé!',
            'location' => '',
            'styles' => [],
            'target_date' => null
        ];
    }
}
