<?php

namespace App\Http\Controllers\Photographer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class ListOfShootsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $photographer = Auth::user()->photographer;

        if (!$photographer) {
            $bookings = collect();
        } else {
            $bookings = Booking::where('photographer_id', $photographer->id)
                ->whereIn('status', [Booking::CONFIRM, Booking::IN_PROGRESS, Booking::WAITING_PHOTO_DELIVERY, Booking::COMPLETED])
                ->latest()
                ->get();
        }

        return view('photographer.profile.list_of_shoots', compact('bookings'));
    }

    public function requests()
    {
        $photographer = Auth::user()->photographer;

        if (!$photographer) {
            $bookings = collect();
        } else {
            $bookings = Booking::where('photographer_id', $photographer->id)
                ->whereIn('status', [Booking::WAITING_CONFIRM, Booking::WAITING_DEPOSIT])
                ->latest()
                ->get();
        }

        return view('photographer.profile.requests', compact('bookings'));
    }

    public function startShooting(string $id)
    {
        $photographer = Auth::user()->photographer;
        if (!$photographer) {
            return back()->with('error', 'Vui lòng cập nhật thông tin hồ sơ nhiếp ảnh gia trước.');
        }

        $booking = Booking::where('photographer_id', $photographer->id)
            ->findOrFail($id);
            
        if ($booking->status == Booking::CONFIRM) {
            $booking->status = Booking::IN_PROGRESS;
            $booking->save();
            return back()->with('success', 'Đã chuyển trạng thái sang Đang diễn ra!');
        }
        return back()->with('error', 'Không thể bắt đầu buổi chụp ở trạng thái này.');
    }

    public function finishShooting(string $id)
    {
        $photographer = Auth::user()->photographer;
        if (!$photographer) {
            return back()->with('error', 'Vui lòng cập nhật thông tin hồ sơ nhiếp ảnh gia trước.');
        }

        $booking = Booking::where('photographer_id', $photographer->id)
            ->findOrFail($id);
            
        if ($booking->status == Booking::IN_PROGRESS) {
            $booking->status = Booking::WAITING_PHOTO_DELIVERY;
            $booking->save();
            return back()->with('success', 'Buổi chụp đã xong, chuyển sang quá trình làm ảnh!');
        }
        return back()->with('error', 'Không thể kết thúc buổi chụp ở trạng thái này.');
    }

    // NAG chấp nhận yêu cầu
    public function accept(string $id)
    {
        $photographer = Auth::user()->photographer;
        if (!$photographer) {
            return back()->with('error', 'Vui lòng cập nhật thông tin hồ sơ nhiếp ảnh gia trước.');
        }

        $booking = Booking::where('photographer_id', $photographer->id)
            ->findOrFail($id);
        $booking->status = Booking::WAITING_DEPOSIT;
        $booking->save();

        if ($booking->user) {
            $booking->user->notify(new \App\Notifications\BookingConfirmedNotification($booking));
        }

        // Tạo cuộc trò chuyện mới nếu chưa có
        $conversation = \App\Models\Conversation::firstOrCreate([
            'booking_id' => $booking->id,
            'customer_id' => $booking->user_id,
            'photographer_id' => $booking->photographer_id,
        ]);

        return back()->with('success', 'Bạn đã xác nhận buổi chụp!');
    }

    public function cancel(string $id)
    {
        $photographer = Auth::user()->photographer;
        if (!$photographer) {
            return back()->with('error', 'Vui lòng cập nhật thông tin hồ sơ nhiếp ảnh gia trước.');
        }

        $booking = Booking::where('photographer_id', $photographer->id)
            ->findOrFail($id);

        // Cập nhật trạng thái thành đã hủy bởi photographer
        $booking->status = Booking::CANCELED_PHOTOGRAPHER;
        $booking->save();

        if ($booking->user) {
            $booking->user->notify(new \App\Notifications\BookingCanceledNotification($booking, 'Nhiếp ảnh gia'));
        }

        return back()->with('success', 'Bạn đã hủy buổi chụp thành công!');
    }
}
