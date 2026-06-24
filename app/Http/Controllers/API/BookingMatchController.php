<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AI\Contracts\AIServiceInterface;
use App\Models\Photographer;

class BookingMatchController extends Controller
{
    protected $aiService;

    // Tự động Inject AI Service vào qua Constructor
    public function __construct(AIServiceInterface $aiService)
    {
        $this->aiService = $aiService;
    }

    public function match(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'nullable|array'
        ]);

        $history = $request->input('history', []);

        // Bước 1: Gửi câu hỏi của khách sang cho AI phân tích trích xuất dữ liệu
        $aiAnalysis = $this->aiService->analyzeCustomerRequest($request->input('message'), $history);

        // Bước 2: Dùng kết quả từ AI để Query Database tìm Thợ ảnh thích hợp
        $query = Photographer::query();
        $hasCriteria = false;

        // Lọc theo Địa điểm nếu AI tìm thấy địa điểm khách yêu cầu
        if (!empty($aiAnalysis['location'])) {
            $locations = is_array($aiAnalysis['location']) ? $aiAnalysis['location'] : array_map('trim', preg_split('/(,| hay | hoặc | và |\|)/ui', $aiAnalysis['location']));
            $query->where(function ($q) use ($locations) {
                foreach ($locations as $loc) {
                    if (empty($loc)) continue;
                    $q->orWhere('address', 'LIKE', '%' . $loc . '%')
                      ->orWhereHas('location', function ($qLoc) use ($loc) {
                          $qLoc->where('name', 'LIKE', '%' . $loc . '%');
                      });
                }
            });
            $hasCriteria = true;
        }

        // Lọc theo Phong cách (Matches Tags phong cách)
        if (!empty($aiAnalysis['styles'])) {
            $styles = is_array($aiAnalysis['styles']) ? $aiAnalysis['styles'] : [$aiAnalysis['styles']];
            $query->whereHas('categories', function ($q) use ($styles) {
                $q->whereIn('name', $styles);
            });
            $hasCriteria = true;
        }

        // Áp dụng logic "One job per day" nếu AI bóc tách được ngày khách muốn chụp
        if (!empty($aiAnalysis['target_date'])) {
            $query->whereDoesntHave('bookings', function ($q) use ($aiAnalysis) {
                $q->whereDate('booking_date', $aiAnalysis['target_date']);
            });
            $hasCriteria = true;
        }

        // Chỉ tìm kiếm và trả về nếu AI thực sự bắt được yêu cầu (location, styles, date)
        // Nếu không (chỉ là câu chào, tán gẫu), trả về mảng rỗng để không show bừa nhiếp ảnh gia
        $photographers = $hasCriteria ? $query->with('user')->get() : [];

        // Bước 3: Trả kết quả về cho Client/Frontend hiển thị ứng dụng
        return response()->json([
            'success' => true,
            'ai_analysis' => $aiAnalysis, // Trả lại thông tin AI bóc tách để đối chiếu
            'matched_photographers' => $photographers
        ]);
    }
}
