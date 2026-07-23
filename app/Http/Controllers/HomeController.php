<?php

namespace App\Http\Controllers;

use App\Models\Space;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Space::where('is_active', true);

        if ($request->filled('type') && $request->type != '' && $request->type != 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('capacity') && $request->capacity != '') {
            $query->where('capacity', '>=', (int) $request->capacity);
        }

        if ($request->filled('date') && $request->date != '') {
            $date = \Carbon\Carbon::parse($request->date);
            $query->whereDoesntHave('bookings', function ($q) use ($date) {
                $q->whereDate('start_datetime', '<=', $date)
                  ->whereDate('end_datetime', '>=', $date)
                  ->whereIn('status', ['approved', 'paid']);
            });
        }

        $hasFilter = $request->hasAny(['type', 'capacity', 'date']) && 
                     ($request->filled('type') || $request->filled('capacity') || $request->filled('date'));

        if ($hasFilter) {
            $featuredSpaces = $query->withCount('bookings')->latest()->get();
        } else {
            $featuredSpaces = $query->withCount('bookings')->latest()->take(6)->get();
        }

        $typeLabels = [
            'desk' => 'میز کار',
            'meeting_room' => 'اتاق جلسه',
            'private_office' => 'دفتر خصوصی'
        ];

        return view('home', compact('featuredSpaces', 'typeLabels'));
    }
}