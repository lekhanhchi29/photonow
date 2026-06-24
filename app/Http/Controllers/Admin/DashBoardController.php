<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashBoardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::select(
            DB::raw('COUNT(bookings.id) as total_booking'),
            DB::raw('SUM(bookings.total_price) as total_price'),
            DB::raw('COUNT(DISTINCT user_id) as total_customer'),
            DB::raw('COUNT(DISTINCT photographer_id) as total_photographer')
        )
        ->first();
        $categories = Category::with('bookings')->get();
        foreach ($categories as $category) {
            $totalIndividual = 0;
            $totalCouple = 0;
            $totallFamily = 0;
            $totalGroup = 0;
            $totalHSSV = 0;
            $totalEvent = 0;
            foreach ($category->bookings as $booking) {
                if ($booking->category_id == Category::INDIVIDUAL) {
                    $totalIndividual++;
                }
                if ($booking->category_id == Category::COUPLE) {
                    $totalCouple++;
                }
                if ($booking->category_id == Category::FAMILY) {
                    $totallFamily++;
                }
                if ($booking->category_id == Category::GROUP) {
                    $totalGroup++;
                }
                if ($booking->category_id == Category::HSSV) {
                    $totalHSSV++;
                }
                if ($booking->category_id == Category::EVENT) {
                    $totalEvent++;
                }
            }
            $category->total_individual = $totalIndividual;
            $category->total_couple = $totalCouple;
            $category->total_family = $totallFamily;
            $category->total_group = $totalGroup;
            $category->total_hssv = $totalHSSV;
            $category->total_event = $totalEvent;
        }
        $dataChart = [
            $categories->sum('total_individual'),
            $categories->sum('total_couple'),
            $categories->sum('total_family'),
            $categories->sum('total_group'),
            $categories->sum('total_hssv'),
            $categories->sum('total_event'),
        ];
        return view('admin.dashboard', compact('bookings', 'categories', 'dataChart'));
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
    public function show(string $id)
    {
        //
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
