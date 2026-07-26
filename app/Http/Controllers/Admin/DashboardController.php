<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Space;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $income = Booking::where('status','paid')->sum('total_price');
        $usersCount = User::count();
        $spacesCount = Space::count();
        $bookingsCount = Booking::count();
        $activeSpaces = Space::where('is_active', true)->count();
        $recentBookings = Booking::with(['user', 'space'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard.index', compact(
            'usersCount',
            'spacesCount',
            'bookingsCount',
            'activeSpaces',
            'recentBookings',
            'income'
        ));
    }

}