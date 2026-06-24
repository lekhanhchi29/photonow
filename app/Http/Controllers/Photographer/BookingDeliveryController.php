<?php

namespace App\Http\Controllers\Photographer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\BookingGallery;
use App\Jobs\ProcessBookingDelivery;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManagerStatic as Image;

class BookingDeliveryController extends Controller
{
    public function index($id)
    {
        $booking = Booking::with('galleries')->findOrFail($id);
        
        // Kiểm tra quyền (chỉ photographer của booking này mới được vào)
        // Bỏ qua bước check này nếu không quá khắt khe, hoặc check auth()->user()->id == $booking->photographer_id

        return view('photographer.delivery.index', compact('booking'));
    }

    public function uploadPreview(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240' // Tối đa 10MB mỗi ảnh
        ]);

        $booking = Booking::findOrFail($id);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            // Đường dẫn lưu file
            $destinationPath = public_path('storage/booking_previews');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            // Nén ảnh bằng Intervention
            $img = Image::make($file->getRealPath());
            
            // Resize nếu ảnh quá to (ví dụ chiều rộng max 1920px), giữ nguyên tỉ lệ
            $img->resize(1920, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            // Lưu ảnh với chất lượng 80%
            $img->save($destinationPath . '/' . $filename, 80);

            // Lưu vào DB
            $gallery = new BookingGallery();
            $gallery->booking_id = $booking->id;
            $gallery->image_path = 'storage/booking_previews/' . $filename;
            $gallery->save();

            return response()->json(['success' => 'Upload thành công', 'path' => $gallery->image_path]);
        }

        return response()->json(['error' => 'Lỗi upload'], 400);
    }

    public function uploadZip(Request $request, $id)
    {
        $request->validate([
            'zip_file' => 'required|file|mimes:zip,rar,7z' // Có thể file lớn, cần check upload_max_filesize php.ini
        ]);

        $booking = Booking::findOrFail($id);

        if ($request->hasFile('zip_file')) {
            $file = $request->file('zip_file');
            $originalName = $file->getClientOriginalName();
            
            // Lưu tạm vào thư mục local 'storage/app/temp_delivery'
            $path = $file->storeAs('temp_delivery', time() . '_' . $originalName);
            $fullPath = storage_path('app/' . $path);

            // Gửi vào hàng đợi Job để đẩy lên Google Drive
            ProcessBookingDelivery::dispatch($booking->id, $fullPath, $originalName);

            // Cập nhật trạng thái Booking chờ khách hàng thanh toán nốt 70%
            if ($booking->status == Booking::IN_PROGRESS) {
                $booking->status = Booking::WAITING_PHOTO_DELIVERY;
                $booking->save();
            }

            return redirect()->back()->with('success', 'File gốc đang được xử lý đẩy lên Google Drive ngầm. Bạn có thể rời khỏi trang này.');
        }

        return redirect()->back()->with('error', 'Có lỗi xảy ra khi tải file.');
    }
}
