<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;
use App\Models\Photographer;

class FavoriteController extends Controller
{
    /**
     * Show favorite photographers for customer.
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user || $user->role != 1) {
            return redirect()->route('login');
        }

        // Get favorite photographers of the current user
        $photographers = Photographer::with('user', 'location', 'categories', 'portfolios')
            ->join('favorites', 'favorites.photographer_id', '=', 'photographers.id')
            ->where('favorites.user_id', $user->id)
            ->whereNull('photographers.deleted_at')
            ->where('photographers.status', 2) // Approved
            ->select('photographers.*') // Only select photographer columns
            ->get();

        return view('customer.favorites.index', compact('photographers'));
    }

    /**
     * Toggle a photographer's favorite status.
     */
    public function toggle(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Bạn cần đăng nhập để thực hiện chức năng này.'], 401);
        }

        $photographerId = $request->input('photographer_id');

        if (!$photographerId) {
            return response()->json(['status' => 'error', 'message' => 'ID Nhiếp ảnh gia không hợp lệ.'], 400);
        }

        $favorite = Favorite::where('user_id', $user->id)
            ->where('photographer_id', $photographerId)
            ->first();

        if ($favorite) {
            // Already favorited, so remove it
            $favorite->delete();
            return response()->json(['status' => 'success', 'is_favorited' => false, 'message' => 'Đã bỏ yêu thích.']);
        } else {
            // Not favorited yet, add it
            Favorite::create([
                'user_id' => $user->id,
                'photographer_id' => $photographerId
            ]);
            return response()->json(['status' => 'success', 'is_favorited' => true, 'message' => 'Đã thêm vào mục yêu thích.']);
        }
    }
}
