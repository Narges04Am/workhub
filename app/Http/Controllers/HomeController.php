<?php

namespace App\Http\Controllers;

use App\Models\Space;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $selectedDate = $request->input('date');

        if ($selectedDate && preg_match('/^\d{4}\/\d{2}\/\d{2}$/', $selectedDate)) {
            try {
                $jalali = Jalalian::fromFormat('Y/m/d', $selectedDate);
                $selectedDate = $jalali->toCarbon()->format('Y-m-d');
                $request->merge(['date' => $selectedDate]);
            } catch (\Exception $e) {
                $selectedDate = null;
                $request->merge(['date' => null]);
            }
        }

        if ($selectedDate === '1970-01-01') {
            $selectedDate = null;
            $request->merge(['date' => null]);
        }

        $query = Space::where('is_active', true);

        if ($request->filled('type') && $request->type != '' && $request->type != 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('capacity') && $request->capacity != '') {
            $query->where('capacity', '>=', (int) $request->capacity);
        }

        if (!empty($selectedDate)) {
            $date = Carbon::parse($selectedDate);
            
            $allSpaces = Space::where('is_active', true)->get();
            $availableSpaceIds = [];
            
            foreach ($allSpaces as $space) {
                $bookedCount = $space->bookings()
                    ->where(function ($q) use ($date) {
                        $q->whereDate('start_datetime', '<=', $date)
                          ->whereDate('end_datetime', '>=', $date);
                    })
                    ->whereIn('status', ['approved', 'paid', 'confirmed'])
                    ->count();
                
                if ($bookedCount < $space->capacity) {
                    $availableSpaceIds[] = $space->id;
                }
            }
            
            if (empty($availableSpaceIds)) {
                $query->whereIn('id', [0]);
            } else {
                $query->whereIn('id', $availableSpaceIds);
            }
        }

        $hasFilter = $request->hasAny(['type', 'capacity', 'date']) && 
                     ($request->filled('type') || $request->filled('capacity') || !empty($selectedDate));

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