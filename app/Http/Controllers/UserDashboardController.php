<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $now = Carbon::now();

        $allBookings = $user->bookings()
            ->with('space')
            ->where('status', '!=', 'cancelled')
            ->orderBy('start_datetime', 'desc')
            ->get();

        // رزروهای فعال = paid و الان در حال برگزاری
        $activeBookings = $allBookings->filter(function ($booking) use ($now) {
            $start = Carbon::parse($booking->start_datetime);
            $end = Carbon::parse($booking->end_datetime);
            return $booking->status === 'paid' 
                && $start->lte($now) 
                && $end->gte($now);
        });

        // رزروهای در انتظار = pending (هر زمانی) یا paid با تاریخ آینده
        $pendingBookings = $allBookings->filter(function ($booking) use ($now) {
            $start = Carbon::parse($booking->start_datetime);
            return $booking->status === 'pending' 
                || ($booking->status === 'paid' && $start->gt($now));
        });

        // رزروهای تمام شده = paid و تاریخ پایان گذشته
        $completedBookings = $allBookings->filter(function ($booking) use ($now) {
            $end = Carbon::parse($booking->end_datetime);
            return $booking->status === 'paid' && $end->lt($now);
        });

        $stats = [
            'total'     => $allBookings->count(),
            'active'    => $activeBookings->count(),
            'pending'   => $pendingBookings->count(),
            'completed' => $completedBookings->count(),
            'total_price' => $allBookings->sum('total_price'),
        ];

        // نزدیک‌ترین رزرو آینده (برای نمایش در کارت بالا)
        $upcomingBooking = $allBookings
            ->filter(function ($booking) use ($now) {
                $start = Carbon::parse($booking->start_datetime);
                return ($booking->status === 'pending' || $booking->status === 'paid') 
                    && $start->gt($now);
            })
            ->sortBy('start_datetime')
            ->first();

        $spaceStats = $allBookings->groupBy('space_id')->map(function ($items) {
            $first = $items->first();
            return [
                'name'  => $first->space->name ?? 'نامشخص',
                'type'  => $first->space->type ?? 'unknown',
                'count' => $items->count(),
            ];
        })->values()->toArray();

        $typeStats = [
            'hourly'  => $allBookings->where('booking_type', 'hourly')->count(),
            'daily'   => $allBookings->where('booking_type', 'daily')->count(),
            'monthly' => $allBookings->where('booking_type', 'monthly')->count(),
        ];

        // اضافه کردن وضعیت نمایشی به هر رزرو
        $bookings = $allBookings->map(function ($booking) use ($now) {
            $start = Carbon::parse($booking->start_datetime);
            $end = Carbon::parse($booking->end_datetime);

            // تعیین وضعیت نمایشی
            if ($booking->status === 'pending') {
                // همه pending ها "در انتظار" هستن
                $booking->status_display = 'pending';
                $booking->status_label = 'در انتظار';
            } elseif ($booking->status === 'paid') {
                if ($end->lt($now)) {
                    // تاریخ پایان گذشته = تمام شده
                    $booking->status_display = 'completed';
                    $booking->status_label = 'تمام شده';
                } elseif ($start->lte($now) && $end->gte($now)) {
                    // الان در حال برگزاری = فعال
                    $booking->status_display = 'active';
                    $booking->status_label = 'فعال';
                } elseif ($start->gt($now)) {
                    // تاریخ شروع آینده = در انتظار
                    $booking->status_display = 'upcoming';
                    $booking->status_label = 'در انتظار';
                } else {
                    $booking->status_display = 'completed';
                    $booking->status_label = 'تمام شده';
                }
            } else {
                $booking->status_display = 'unknown';
                $booking->status_label = 'نامشخص';
            }

            return $booking;
        });

        return view('dashboard', compact(
            'bookings',
            'stats',
            'upcomingBooking',
            'spaceStats',
            'typeStats'
        ));
    }
}