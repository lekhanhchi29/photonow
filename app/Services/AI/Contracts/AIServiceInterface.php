<?php

namespace App\Services\AI\Contracts;

interface AIServiceInterface
{
    /**
     * Phân tích câu hỏi của khách và trả về dữ liệu cấu trúc JSON
     */
    public function analyzeCustomerRequest(string $message, array $history = []): array;
}
