<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Booking;
use App\Models\Location;
use App\Models\Photographer;

use Illuminate\Support\Facades\DB;

class CustomerDashBoardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('customer_name');
        $customers = User::select(
            'users.id', 'users.name', 'users.email', 'users.phone',
            DB::raw('SUM(bookings.total_price) as total_price')
        )
        ->leftJoin('bookings', 'bookings.user_id', 'users.id')
        ->where('users.role', '1')
        ->whereNull('users.deleted_at')
        ->when($search, function ($query, $search) {
            return $query->where('users.name', 'LIKE', "%{$search}%");
        })
        ->groupBy('users.id', 'users.name', 'users.email', 'users.phone')
        ->orderBy('users.id', 'ASC')
        ->paginate(10);
        return view('admin.customer_management.index', compact('customers'));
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
        $user = User::select(
                'users.name', 
            DB::raw('COUNT(bookings.user_id) as total')
            )
            ->leftJoin('bookings', 'bookings.user_id', 'users.id')
            ->where('users.id', $id)
            ->groupBy('users.name')
            ->first();
        $bookings = Booking::select(
                'bookings.id', 'bookings.booking_date', 'bookings.context',
                'bookings.title', 'bookings.participants', 'bookings.total_price',
                'bookings.status',
                'categories.name as category_name',
                'locations.name as location_name',
                'photographer_users.name as photographer_name',
                'photographer_users.email as photographer_email'
            )
            ->join('categories', 'categories.id', 'bookings.category_id')
            ->join('locations', 'locations.id', 'bookings.location_id')
            ->join('users', 'bookings.user_id', 'users.id')
            ->join('photographers', 'photographers.id', 'bookings.photographer_id')
            ->join('users as photographer_users', 'photographer_users.id', 'photographers.user_id')
            ->where('users.id', $id)
            ->orderBy('bookings.id', 'DESC')
            ->get();
        return view('admin.customer_management.detail', compact('user', 'bookings'));
        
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

    public function delete($id) {
        $customer = User::find($id);
        $customer->deleted_at = date('Y-m-d h:i:s');
        $customer->update();
        return redirect('/customers-management/index');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
