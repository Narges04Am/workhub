<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Space;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'space_id' => 'required|exists:spaces,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:3|max:1000'
        ]);

        $userId = Auth::id();
        $spaceId = $request->space_id;

        $existingReview = Review::where('user_id', $userId)
                                ->where('space_id', $spaceId)
                                ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'شما قبلاً برای این فضا نظر دادید!');
        }

        $booking = Booking::where('user_id', $userId)
                         ->where('space_id', $spaceId)
                         ->whereIn('status', ['paid', 'confirmed', 'completed'])
                         ->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'برای ثبت نظر باید این فضا را رزرو کرده باشید!');
        }

        Review::create([
            'user_id' => $userId,
            'space_id' => $spaceId,
            'booking_id' => $booking->id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return redirect()->back()->with('success', 'نظر شما با موفقیت ثبت شد! 🙏');
    }


    public function destroy(Review $review)
    {
        if (auth()->user()->isAdmin() || auth()->id() === $review->user_id) {
            $review->delete();
            return redirect()->back()->with('success', 'نظر با موفقیت حذف شد!');
        }

        return redirect()->back()->with('error', 'شما اجازه حذف این نظر را ندارید!');
    }
}