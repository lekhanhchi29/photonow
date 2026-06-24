<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Photographer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function home()
    {
        //đang sửa
        $photographers = Photographer::with('portfolios')->select(
            'photographers.id',
            'photographers.bio',
            'photographers.devices',
            'photographers.exp_years',
            'photographers.new_field',
            'users.name as name',
            'users.avatar',
            'photographers.cover_photo',
            'locations.name as location_name',
            DB::raw('GROUP_CONCAT(categories.name SEPARATOR ", ") as category_names')
        )
            ->join('users', 'users.id', '=', 'photographers.user_id')
            ->join('locations', 'locations.id', '=', 'photographers.location_id')
            ->leftJoin('photographer_categories', 'photographer_categories.photographer_id', '=', 'photographers.id')
            ->leftJoin('categories', 'categories.id', '=', 'photographer_categories.category_id')
            ->whereNull('photographers.deleted_at')
            ->where('photographers.status', 2)
            ->groupBy(
            'photographers.id',
                'users.name',
                'users.avatar',
                'photographers.cover_photo',
                'locations.name',
                'photographers.bio',
                'photographers.devices',
                'photographers.exp_years',
                'photographers.new_field'
            )
            ->get();
        return view('pages.home', compact('photographers'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function eventHanoiIntroduce()
    {
        return view('pages.event_hanoi.events_hanoi_introduce');
    }

    public function eventHanoiRules()
    {
        return view('pages.event_hanoi.events_hanoi_rules');
    }

    public function eventHanoiVote()
    {
        return view('pages.event_hanoi.events_hanoi_vote');
    }

    public function eventHanoiResult()
    {
        return view('pages.event_hanoi.events_hanoi_result');
    }

    public function eventTetIntroduce()
    {
        return view('pages.event_tet.events_tet_introduce');
    }

    public function eventTetRules()
    {
        return view('pages.event_tet.events_tet_rules');
    }

    public function eventTetVote()
    {
        return view('pages.event_tet.events_tet_vote');
    }

    public function eventTetResult()
    {
        return view('pages.event_tet.events_tet_result');
    }

    public function photographers(Request $request)
    {
        $query = Photographer::with('portfolios')->select(
            'photographers.id',
            'photographers.bio',
            'photographers.devices',
            'photographers.exp_years',
            'photographers.new_field',
            'photographers.rating',
            'photographers.created_at',
            'users.name as name',
            'users.avatar',
            'photographers.cover_photo',
            'locations.name as location_name',
            DB::raw('GROUP_CONCAT(categories.name SEPARATOR ", ") as category_names')
        )
            ->join('users', 'users.id', '=', 'photographers.user_id')
            ->join('locations', 'locations.id', '=', 'photographers.location_id')
            ->leftJoin('photographer_categories', 'photographer_categories.photographer_id', '=', 'photographers.id')
            ->leftJoin('categories', 'categories.id', '=', 'photographer_categories.category_id')
            ->whereNull('photographers.deleted_at')
            ->where('photographers.status', 2);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('users.name', 'LIKE', "%{$search}%");
        }

        if ($request->filled('location_id')) {
            $query->where('photographers.location_id', $request->input('location_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('photographer_categories.category_id', $request->input('category_id'));
        }

        $query->groupBy(
            'photographers.id',
            'users.name',
            'users.avatar',
            'photographers.cover_photo',
            'locations.name',
            'photographers.bio',
            'photographers.devices',
            'photographers.exp_years',
            'photographers.new_field',
            'photographers.rating',
            'photographers.created_at'
        );

        if ($request->filled('sort')) {
            $sort = $request->input('sort');
            if ($sort === 'rating') {
                $query->orderBy('photographers.rating', 'desc');
            } elseif ($sort === 'newest') {
                $query->orderBy('photographers.created_at', 'desc');
            }
        } else {
            $query->orderBy('photographers.id', 'desc'); // Default sort
        }

        $photographers = $query->get();

        $locations = \App\Models\Location::all();
        $categories = \App\Models\Category::all();

        $favoritePhotographerIds = [];
        if (\Illuminate\Support\Facades\Auth::check()) {
            $favoritePhotographerIds = \Illuminate\Support\Facades\Auth::user()->favorites->pluck('photographer_id')->toArray();
        }

        return view('pages.photographers', compact('photographers', 'locations', 'categories', 'favoritePhotographerIds'));
    }

    public function booking(Request $request, $id = null)
    {
        $photographer = null;
        $locations = Location::all();

        if ($id) {
            $photographer = User::select(
                'photographers.id',
                'users.name',
                'users.avatar'
            )
                ->join('photographers', 'photographers.user_id', '=', 'users.id')
                ->where('photographers.id', $id)
                ->whereNull('users.deleted_at')
                ->first();
        }

        return view('pages.booking', compact('photographer', 'locations'));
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
