<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Rating;
use App\Models\Photographer;

class RatingController extends Controller
{
    public function store(Request $request, $booking_id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500'
        ]);

        $booking = Booking::findOrFail($booking_id);

        if ($booking->user_id !== auth()->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($booking->status != Booking::COMPLETED) {
            return redirect()->back()->with('error', 'Chỉ có thể đánh giá sau khi buổi chụp hoàn tất.');
        }

        $rating = Rating::where('booking_id', $booking->id)->first();
        
        if ($rating) {
            // Update existing auto 5-star rating
            $rating->rating = $request->rating;
            $rating->comment = $request->comment ?? '';
            $rating->save();
        } else {
            // Fallback just in case webhook didn't create it
            $rating = Rating::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'photographer_id' => $booking->photographer_id,
                'rating' => $request->rating,
                'comment' => $request->comment ?? ''
            ]);
        }

        // Recalculate average rating
        $avg = Rating::where('photographer_id', $booking->photographer_id)->avg('rating');
        $photographer = Photographer::find($booking->photographer_id);
        if ($photographer) {
            $photographer->rating = round($avg, 1);
            $photographer->save();
        }

        return redirect()->back()->with('success', 'Cảm ơn bạn đã gửi đánh giá!');
    }
}
