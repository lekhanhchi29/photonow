<?php

namespace App\Http\Controllers\Customer;

use App\Models\Booking;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->latest()
            ->get();
            
        return view('customer.booking.index', compact('bookings'));
    }

    // Hàm nhận và xử lý dữ liệu đặt lịch từ URL có chứa {photographer_id}
    public function submitBooking(Request $request, string $photographer_id)
    {
        // 1. Gộp photographer_id từ URL vào mảng request để validate
        $request->merge(['photographer_id' => $photographer_id]);

        // 2. Kiểm tra tính hợp lệ của dữ liệu
        $request->validate([
            'photographer_id'  => 'required|integer|exists:photographers,id',
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string|max:500',
            'category_id'      => 'required|integer',
            'context_value'    => 'required|integer',
            'booking_date'     => 'required|date|after_or_equal:today',
            'price'            => 'required|string', // Sửa từ float thành string vì nhận chuỗi định dạng "800,000"
            'location_id'      => 'required|integer',
            'address'          => 'required|string|max:255',
            'participants'     => 'required|integer|min:1',
        ], [
            // Cấu hình thông báo tiếng Việt trực quan
            'photographer_id.required' => 'Hệ thống không tìm thấy mã số Nhiếp ảnh gia.',
            'photographer_id.exists'   => 'Nhiếp ảnh gia này không tồn tại trong hệ thống.',
            'title.required'           => 'Vui lòng nhập tiêu đề buổi chụp.',
            'description.max'          => 'Mô tả không được vượt quá 500 ký tự.',
            'booking_date.required'    => 'Vui lòng chọn ngày chụp dự kiến.',
            'price.required'           => 'Vui lòng điền mức giá mong muốn.',
            'address.required'         => 'Bạn chưa điền đầy đủ thông tin: Vui lòng nhập Địa chỉ chi tiết.',
        ]);

        // 3. Chuẩn hóa lại dữ liệu giá tiền từ chuỗi có dấu phẩy hoặc chấm -> số nguyên để lưu DB
        $purePrice = (int) preg_replace('/[,.]/', '', $request->input('price'));

        // 4. Xử lý lưu file hình ảnh concept (nếu người dùng có tải lên)
        $uploadedImages = [];
        if ($request->hasFile('concept_images')) {
            foreach ($request->file('concept_images') as $image) {
                // Lưu ảnh vào thư mục 'storage/app/public/concept_images'
                $path = $image->store('concept_images', 'public');
                $uploadedImages[] = $path; // Lưu lại đường dẫn ảnh
            }
        }

        // 5. Tiến hành lưu dữ liệu vào Database
        $booking = new Booking();
        $booking->user_id = auth()->id();
        $booking->photographer_id = $photographer_id; // Sử dụng trực tiếp biến ID an toàn từ URL
        $booking->title = $request->input('title');
        $booking->note = $request->input('description');
        $booking->category_id = $request->input('category_id');
        $booking->context = $request->input('context_value');

        // Thêm trường địa điểm nếu có trên form gửi lên
        $booking->location_id = $request->input('location_id');
        $booking->detail_location = $request->input('address') ?? '';
        $booking->participants = $request->input('participants');

        $booking->booking_date = $request->input('booking_date');
        $booking->total_price = $purePrice;

        // Nếu database của bạn có cột images thì mở comment dòng dưới ra dùng nhé:
        // $booking->images = json_encode($uploadedImages); 

        $booking->save();

        if ($booking->photographer && $booking->photographer->user) {
            $booking->photographer->user->notify(new \App\Notifications\BookingCreatedNotification($booking));
        }

        // 6. Chuyển hướng về trang danh sách lịch chụp để khách hàng xem trạng thái
        return redirect()->route('customer.booking.index')->with('success', 'Tuyệt vời! Yêu cầu đặt lịch của bạn đã được gửi thành công. Vui lòng chờ Nhiếp ảnh gia xác nhận nhé!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        $booking = Booking::with('galleries')->findOrFail($id);

        // Đảm bảo chỉ khách hàng sở hữu booking này mới được xem
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Bạn không có quyền xem thông tin này.');
        }

        return view('customer.booking.show', compact('booking'));
    }

    public function showDeposit(string $id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);
        
        if ($booking->status != Booking::WAITING_DEPOSIT) {
            return redirect()->route('customer.booking.index')->with('error', 'Buổi chụp không ở trạng thái chờ đặt cọc.');
        }

        return view('customer.booking.deposit', compact('booking'));
    }

    public function confirmDeposit(string $id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);
        
        if ($booking->status == Booking::WAITING_DEPOSIT) {
            $booking->status = Booking::CONFIRM;
            $booking->save();
            return redirect()->route('customer.booking.index')->with('success', 'Đã chuyển khoản thành công, buổi chụp đã được xác nhận!');
        }

        return redirect()->route('customer.booking.index')->with('error', 'Không thể xác nhận đặt cọc ở trạng thái này.');
    }

    public function cancel(string $id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);
        
        if (in_array($booking->status, [Booking::WAITING_CONFIRM, Booking::WAITING_DEPOSIT, Booking::CONFIRM])) {
            $booking->status = Booking::CANCELED_CUSTOMER;
            $booking->save();

            if ($booking->photographer && $booking->photographer->user) {
                $booking->photographer->user->notify(new \App\Notifications\BookingCanceledNotification($booking, 'Khách hàng'));
            }

            return back()->with('success', 'Đã hủy buổi chụp thành công.');
        }
        
        return back()->with('error', 'Không thể hủy buổi chụp ở trạng thái này.');
    }

    public function confirmCompleted(string $id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);
        
        if ($booking->status == Booking::WAITING_PHOTO_DELIVERY) {
            // Xác minh khách đã thanh toán đợt cuối chưa
            $finalPayment = \App\Models\Payment::where('booking_id', $booking->id)->where('type', 2)->where('status', 3)->first();
            
            if (!$finalPayment && $booking->total_price > 0) {
                return back()->with('error', 'Vui lòng thanh toán 70% còn lại trước khi xác nhận hoàn thành!');
            }

            // Khách hàng xác nhận đã nhận ảnh
            $booking->status = Booking::COMPLETED;
            $booking->save();
            return back()->with('success', 'Cảm ơn bạn đã xác nhận. Buổi chụp đã hoàn thành!');
        }
        
        return back()->with('error', 'Không thể xác nhận ở trạng thái này.');
    }
}
