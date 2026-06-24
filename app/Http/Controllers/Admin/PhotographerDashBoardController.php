<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class PhotographerDashBoardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('photographer_name');
        $photographers = User::select(
            'users.id', 'users.name', 
            'photographers.exp_years', 
            'photographers.location_id',
            'photographers.rating as avg_rating', 
            'photographers.status',
            'locations.name as location_name', 
            DB::raw('COUNT(DISTINCT ratings.id) as total_rating'), 
            DB::raw('COUNT(DISTINCT bookings.id) as total_booking'),
            DB::raw('SUM(bookings.total_price) as total_price')
        )
        ->join('photographers', 'photographers.user_id', '=', 'users.id')
        ->join('locations', 'locations.id', '=', 'photographers.location_id')
        ->leftJoin('ratings', 'ratings.photographer_id', '=', 'photographers.id')
        ->leftJoin('bookings', 'bookings.photographer_id', '=', 'photographers.id')
        ->where('users.role', 2)
        ->whereNull('users.deleted_at')
        ->when($search, function ($query, $search) {
            return $query->where('users.name', 'LIKE', "%{$search}%");
        })
        ->groupBy(
            'users.id', 'users.name', 'photographers.exp_years', 
            'photographers.location_id', 'photographers.rating', 
            'photographers.status', 'locations.name'
        )
        ->orderBy('users.id', 'ASC')
        ->paginate(10);
        return view('admin.photographer_management.index', compact('photographers'));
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
    public function store(Request $request, $id)
    {
        $newStatus = $request->input('new_status');
        $updated = DB::table('photographers')
            ->where('user_id', $id)
            ->update(['status' => $newStatus]);
        if ($updated) {
            $msg = ($newStatus == 2) ? "Phê duyệt thành công" : "Bạn đã từ chối";
            return back()->with('sucess', $msg);
        }
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function detail(string $id)
    {
       $photographer = User::select(
                'users.id', 'users.name', 'users.email', 'users.phone',
                'users.created_at', 'users.avatar',
                'photographers.bio', 'photographers.exp_years', 
                'photographers.location_id', 'photographers.rating', 
                'photographers.status',
                'photographers.cccd_front',
                'photographers.cccd_back',
                'photographers.bank_name',
                'photographers.account_number',
                'photographers.account_name',
                'photographers.devices',
                'photographers.balance',
                'locations.name as location_name',
                DB::raw('COUNT(DISTINCT bookings.id) as total_booking')
            )
            ->join('photographers', 'photographers.user_id', '=', 'users.id')
            ->join('locations', 'locations.id', '=', 'photographers.location_id')
            ->leftJoin('bookings', 'bookings.photographer_id', '=', 'photographers.id')
            ->where('users.id', $id) 
            ->groupBy(
                'users.id', 'users.name', 'users.email', 'users.phone', 'users.created_at', 'users.avatar',
                'photographers.bio', 'photographers.exp_years', 'photographers.location_id', 
                'photographers.rating', 'photographers.status', 'photographers.cccd_front',
                'photographers.cccd_back', 'photographers.bank_name', 'photographers.account_number',
                'photographers.account_name', 'photographers.devices', 'photographers.balance', 'locations.name'
            )
            ->first(); 
        $portfolios = User::select(
                'portfolios.image'
            )
            ->join('photographers', 'photographers.user_id', '=', 'users.id')
            ->join('portfolios', 'portfolios.photographer_id', 'photographers.id')
            ->where('users.id', $id) 
            ->get();
        $categories = User::select(
                'categories.name'
            )
            ->join('photographers', 'photographers.user_id', '=', 'users.id')
            ->join('photographer_categories', 'photographer_categories.photographer_id', '=', 'photographers.user_id')
            ->join('categories', 'categories.id', '=', 'photographer_categories.category_id')
            ->where('photographers.user_id', $id)
            ->get();
        return view('admin.photographer_management.detail', compact('photographer', 'categories', 'portfolios'));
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
        $photographer = User::find($id);
        $photographer->deleted_at = date('Y-m-d h:i:s');
        $photographer->update();
        return redirect('/photographers-management/index');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
