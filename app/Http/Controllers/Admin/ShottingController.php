<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookingExport;
use Illuminate\Support\Carbon;

class ShottingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $status = Booking::selectRaw("
                COUNT(*) as total_booking,
                SUM(CASE 
                    WHEN status IN (?, ?) THEN 1 ELSE 0 END) as total_pending,
                SUM(CASE 
                    WHEN status IN (?, ?, ?) THEN 1 ELSE 0 END) as total_confirm,
                SUM(CASE 
                    WHEN status = ? THEN 1 ELSE 0 END) as total_completed,
                SUM(CASE 
                    WHEN status IN (?, ?) THEN 1 ELSE 0 END) as total_canceled
            ", [
                Booking::WAITING_CONFIRM,
                Booking::WAITING_DEPOSIT,
                Booking::CONFIRM,
                Booking::IN_PROGRESS,
                Booking::WAITING_PHOTO_DELIVERY,
                Booking::COMPLETED,
                Booking::CANCELED_CUSTOMER,
                Booking::CANCELED_PHOTOGRAPHER
            ])->first();
        $bookings = Booking::select(
            'bookings.id',
            'bookings.created_at',
            'users.name as user_name',
            'users.phone as user_phone',
            'bookings.booking_date',
            'bookings.status',
            'photographer_users.name as photographer_name',
            'locations.name as location_name'
        )
        ->join('users', 'users.id', '=', 'bookings.user_id')
        ->join('photographers', 'photographers.id', '=', 'bookings.photographer_id')
        ->join('users as photographer_users', 'photographer_users.id', '=', 'photographers.user_id')
        ->join('locations', 'locations.id', '=', 'bookings.location_id')
        ->orderBy('bookings.status', 'ASC')
        ->orderBy('bookings.id', 'DESC')
        ->paginate(10);
        return view('admin.shotting.index', compact('status', 'bookings'));
    }

    /**
     * Display a listing of processing.
     */
    public function processing()
    {
        $status = Booking::selectRaw("
                COUNT(*) as total_booking,
                SUM(CASE 
                    WHEN status IN (?, ?) THEN 1 ELSE 0 END) as total_pending,
                SUM(CASE 
                    WHEN status IN (?, ?, ?) THEN 1 ELSE 0 END) as total_confirm,
                SUM(CASE 
                    WHEN status = ? THEN 1 ELSE 0 END) as total_completed,
                SUM(CASE 
                    WHEN status IN (?, ?) THEN 1 ELSE 0 END) as total_canceled
            ", [
                Booking::WAITING_CONFIRM,
                Booking::WAITING_DEPOSIT,
                Booking::CONFIRM,
                Booking::IN_PROGRESS,
                Booking::WAITING_PHOTO_DELIVERY,
                Booking::COMPLETED,
                Booking::CANCELED_CUSTOMER,
                Booking::CANCELED_PHOTOGRAPHER
            ])->first();
        $bookings = Booking::select(
            'bookings.id',
            'bookings.created_at',
            'users.name as user_name',
            'users.phone as user_phone',
            'bookings.booking_date',
            'bookings.status',
            'photographer_users.name as photographer_name',
            'locations.name as location_name'
        )
        ->join('users', 'users.id', '=', 'bookings.user_id')
        ->join('photographers', 'photographers.id', '=', 'bookings.photographer_id')
        ->join('users as photographer_users', 'photographer_users.id', '=', 'photographers.user_id')
        ->join('locations', 'locations.id', '=', 'bookings.location_id')
        ->whereIn('bookings.status', [1, 2])
        ->orderBy('bookings.status', 'ASC')
        ->orderBy('bookings.id', 'DESC')
        ->paginate(10);
        return view('admin.shotting.processing', compact('status', 'bookings'));
    }

    /**
     * Display a listing of confirm.
     */
    public function confirm()
    {
        $status = Booking::selectRaw("
                COUNT(*) as total_booking,
                SUM(CASE 
                    WHEN status IN (?, ?) THEN 1 ELSE 0 END) as total_pending,
                SUM(CASE 
                    WHEN status IN (?, ?, ?) THEN 1 ELSE 0 END) as total_confirm,
                SUM(CASE 
                    WHEN status = ? THEN 1 ELSE 0 END) as total_completed,
                SUM(CASE 
                    WHEN status IN (?, ?) THEN 1 ELSE 0 END) as total_canceled
            ", [
                Booking::WAITING_CONFIRM,
                Booking::WAITING_DEPOSIT,
                Booking::CONFIRM,
                Booking::IN_PROGRESS,
                Booking::WAITING_PHOTO_DELIVERY,
                Booking::COMPLETED,
                Booking::CANCELED_CUSTOMER,
                Booking::CANCELED_PHOTOGRAPHER
            ])->first();
        $bookings = Booking::select(
            'bookings.id',
            'bookings.created_at',
            'users.name as user_name',
            'users.phone as user_phone',
            'bookings.booking_date',
            'bookings.status',
            'photographer_users.name as photographer_name',
            'locations.name as location_name'
        )
        ->join('users', 'users.id', '=', 'bookings.user_id')
        ->join('photographers', 'photographers.id', '=', 'bookings.photographer_id')
        ->join('users as photographer_users', 'photographer_users.id', '=', 'photographers.user_id')
        ->join('locations', 'locations.id', '=', 'bookings.location_id')
        ->whereIn('bookings.status', [3, 4, 5])
        ->orderBy('bookings.status', 'ASC')
        ->orderBy('bookings.id', 'DESC')
        ->paginate(10);
        return view('admin.shotting.confirm', compact('status', 'bookings'));
    }

    /**
     * Display a listing of completed.
     */
    public function completed()
    {
        $status = Booking::selectRaw("
                COUNT(*) as total_booking,
                SUM(CASE 
                    WHEN status IN (?, ?) THEN 1 ELSE 0 END) as total_pending,
                SUM(CASE 
                    WHEN status IN (?, ?, ?) THEN 1 ELSE 0 END) as total_confirm,
                SUM(CASE 
                    WHEN status = ? THEN 1 ELSE 0 END) as total_completed,
                SUM(CASE 
                    WHEN status IN (?, ?) THEN 1 ELSE 0 END) as total_canceled
            ", [
                Booking::WAITING_CONFIRM,
                Booking::WAITING_DEPOSIT,
                Booking::CONFIRM,
                Booking::IN_PROGRESS,
                Booking::WAITING_PHOTO_DELIVERY,
                Booking::COMPLETED,
                Booking::CANCELED_CUSTOMER,
                Booking::CANCELED_PHOTOGRAPHER
            ])->first();
        $bookings = Booking::select(
            'bookings.id',
            'bookings.created_at',
            'users.name as user_name',
            'users.phone as user_phone',
            'bookings.booking_date',
            'bookings.status',
            'photographer_users.name as photographer_name',
            'locations.name as location_name'
        )
        ->join('users', 'users.id', '=', 'bookings.user_id')
        ->join('photographers', 'photographers.id', '=', 'bookings.photographer_id')
        ->join('users as photographer_users', 'photographer_users.id', '=', 'photographers.user_id')
        ->join('locations', 'locations.id', '=', 'bookings.location_id')
        ->where('bookings.status', '=', '6')
        ->orderBy('bookings.status', 'ASC')
        ->orderBy('bookings.id', 'DESC')
        ->paginate(10);
        return view('admin.shotting.completed', compact('status', 'bookings'));
    }

    /**
     * Display a listing of canceled.
     */
    public function canceled()
    {
        $status = Booking::selectRaw("
                COUNT(*) as total_booking,
                SUM(CASE 
                    WHEN status IN (?, ?) THEN 1 ELSE 0 END) as total_pending,
                SUM(CASE 
                    WHEN status IN (?, ?, ?) THEN 1 ELSE 0 END) as total_confirm,
                SUM(CASE 
                    WHEN status = ? THEN 1 ELSE 0 END) as total_completed,
                SUM(CASE 
                    WHEN status IN (?, ?) THEN 1 ELSE 0 END) as total_canceled
            ", [
                Booking::WAITING_CONFIRM,
                Booking::WAITING_DEPOSIT,
                Booking::CONFIRM,
                Booking::IN_PROGRESS,
                Booking::WAITING_PHOTO_DELIVERY,
                Booking::COMPLETED,
                Booking::CANCELED_CUSTOMER,
                Booking::CANCELED_PHOTOGRAPHER
            ])->first();
        $bookings = Booking::select(
            'bookings.id',
            'bookings.created_at',
            'users.name as user_name',
            'users.phone as user_phone',
            'bookings.booking_date',
            'bookings.status',
            'photographer_users.name as photographer_name',
            'locations.name as location_name'
        )
        ->join('users', 'users.id', '=', 'bookings.user_id')
        ->join('photographers', 'photographers.id', '=', 'bookings.photographer_id')
        ->join('users as photographer_users', 'photographer_users.id', '=', 'photographers.user_id')
        ->join('locations', 'locations.id', '=', 'bookings.location_id')
        ->whereIn('bookings.status', [7,8])
        ->orderBy('bookings.status', 'ASC')
        ->orderBy('bookings.id', 'DESC')
        ->paginate(10);
        return view('admin.shotting.canceled', compact('status', 'bookings'));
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

    /**
     * Display the specified resource.
     */
    public function detail(string $id)
    {
        $booking = Booking::select(
            'categories.name as category_name',
            'locations.name as location_name',
            'users.name as user_name',
            'users.phone as user_phone',
            'photographer_users.name as photographer_name',
            'photographer_users.phone as photographer_phone',
            'bookings.booking_date', 'bookings.context',
            'bookings.detail_location', 'bookings.title',
            'bookings.note', 'bookings.participants'
        )
        ->join('categories', 'categories.id', 'bookings.category_id')
        ->join('locations', 'locations.id', 'bookings.location_id')
        ->join('users', 'users.id', '=', 'bookings.user_id')
        ->join('photographers', 'photographers.id', '=', 'bookings.photographer_id')
        ->join('users as photographer_users', 'photographer_users.id', '=', 'photographers.user_id')
        ->where('bookings.id', $id)
        ->first();
        $payment = Booking::select(
            'total_price',
            DB::raw('CASE 
                WHEN status = 6 THEN total_price
                ELSE total_price * 0.3 
            END as deposit'),
            DB::raw('CASE 
                WHEN status = 6 THEN 0 
                ELSE total_price * 0.7 
            END as balance')
        )
        ->where('bookings.id', $id)
        ->first();
        return view('admin.shotting.detail', compact('booking', 'payment'));
    }

    public function export(Request $request) {
        $date = $request->input('date'); 
        if (!$date) {
            return back()->with('error', 'Vui lòng chọn ngày');
        }
        // Tham so se la [class export, ten file excel].
        return Excel::download(new BookingExport($date), 'bookings.xlsx');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
