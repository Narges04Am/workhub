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

        $activeBookings = $allBookings->filter(function ($booking) use ($now) {
            $end = Carbon::parse($booking->end_datetime);
            return $end->isFuture() && in_array($booking->status, ['approved', 'paid']);
        });

        $pendingBookings = $allBookings->filter(function ($booking) use ($now) {
            $end = Carbon::parse($booking->end_datetime);
            return $end->isFuture() && $booking->status === 'pending';
        });

        $completedBookings = $allBookings->filter(function ($booking) use ($now) {
            $end = Carbon::parse($booking->end_datetime);
            return $end->isPast();
        });

        $stats = [
            'total'     => $allBookings->count(),
            'active'    => $activeBookings->count(),
            'pending'   => $pendingBookings->count(),
            'completed' => $completedBookings->count(),
            'total_price' => $allBookings->sum('total_price'),
        ];

        $upcomingBooking = $activeBookings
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

        $bookings = $allBookings->map(function ($booking) use ($now) {
            $end = Carbon::parse($booking->end_datetime);
            $isActive = $end->isFuture() && in_array($booking->status, ['approved', 'paid']);
            $isPending = $end->isFuture() && $booking->status === 'pending';
            $isCompleted = $end->isPast();

            $booking->status_display = match (true) {
                $isActive   => 'active',
                $isPending  => 'pending',
                $isCompleted => 'completed',
                default     => 'unknown',
            };

            $booking->status_label = match (true) {
                $isActive   => 'فعال',
                $isPending  => 'در انتظار',
                $isCompleted => 'تمام شده',
                default     => 'نامشخص',
            };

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