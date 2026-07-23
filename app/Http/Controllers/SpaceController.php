<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Space;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Morilog\Jalali\Jalalian;
use App\Services\CalendarService;
use Illuminate\Support\Str;

class SpaceController extends Controller
{
    protected CalendarService $calendarService;

    public function __construct(CalendarService $calendarService)
    {
        $this->calendarService = $calendarService;
    }

    public function index(Request $request)
    {
        $spaces = Space::query()->where('is_active', true);

        if ($request->filled('type')) {
            $spaces->where('type', $request->type);
        }

        if ($request->filled('capacity')) {
            $spaces->where('capacity', '>=', (int) $request->capacity);
        }

        if ($request->filled('status')) {
            if ($request->status == 'available') {
                $spaces->where('is_active', true);
            } elseif ($request->status == 'booked') {
                $spaces->where('is_active', false);
            }
        }

        if ($request->filled('date')) {
            $date = Carbon::parse($request->date);
            $spaces->whereDoesntHave('bookings', function ($query) use ($date) {
                $query->whereDate('start_datetime', '<=', $date)
                      ->whereDate('end_datetime', '>=', $date)
                      ->whereIn('status', ['paid', 'pending', 'confirmed']);
            });
        }

        $spaces = $spaces->withCount('bookings')->latest()->paginate(12);

        return view('spaces.index', compact('spaces'));
    }

    public function search(Request $request)
    {
        $query = Space::where('is_active', true);

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', (int) $request->capacity);
        }

        if ($request->filled('date')) {
            $date = Carbon::parse($request->date);
            $query->whereDoesntHave('bookings', function ($q) use ($date) {
                $q->whereDate('start_datetime', '<=', $date)
                  ->whereDate('end_datetime', '>=', $date)
                  ->whereIn('status', ['paid', 'pending', 'confirmed']);
            });
        }

        if ($request->filled('time') && $request->filled('date')) {
            $time = Carbon::parse($request->date . ' ' . $request->time);
            $query->whereDoesntHave('bookings', function ($q) use ($time) {
                $q->whereTime('start_datetime', '<=', $time->format('H:i:s'))
                  ->whereTime('end_datetime', '>=', $time->format('H:i:s'))
                  ->whereDate('start_datetime', '<=', $time->toDateString())
                  ->whereDate('end_datetime', '>=', $time->toDateString())
                  ->whereIn('status', ['paid', 'pending', 'confirmed']);
            });
        }

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $spaces = $query->withCount('bookings')->latest()->take(12)->get();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'spaces' => $spaces,
                'count' => $spaces->count()
            ]);
        }
        return view('home', compact('spaces'));
    }

    public function show(Space $space)
    {
        $prices = $this->calculatePrices($space);
        $priceTypes = $this->getPriceTypes($space->type);

        $bookings = Booking::where('space_id', $space->id)
            ->where('status', '!=', 'cancelled')
            ->orderBy('start_datetime', 'asc')
            ->get();

        $reviews = $space->reviews()->with('user')->latest()->get();
        $averageRating = $space->reviews()->avg('rating') ?? 0;
        $reviewsCount = $space->reviews()->count();

        $today = Carbon::now();
        $isAvailableToday = !Booking::where('space_id', $space->id)
            ->whereDate('start_datetime', '<=', $today)
            ->whereDate('end_datetime', '>=', $today)
            ->whereIn('status', ['paid', 'pending', 'confirmed'])
            ->exists();

        $upcomingBookings = Booking::where('space_id', $space->id)
            ->where('start_datetime', '>', $today)
            ->whereIn('status', ['paid', 'pending', 'confirmed'])
            ->orderBy('start_datetime', 'asc')
            ->take(5)
            ->get();

        return view('spaces.show', compact(
            'space',
            'prices',
            'priceTypes',
            'bookings',
            'isAvailableToday',
            'upcomingBookings',
            'reviews',
            'averageRating',
            'reviewsCount'
        ));
    }

    public function book(Request $request, Space $space)
    {
        $today = Jalalian::now();

        $year = $request->integer('year', $today->getYear());
        $month = $request->integer('month', $today->getMonth());
        $type = $request->get('type', 'monthly');

        if ($type === 'monthly' && Auth::check()) {
            $dates = $this->convertJalaliToGregorian($year, $month);
            
            $existingBooking = Booking::where('user_id', Auth::id())
                ->where('space_id', $space->id)
                ->where('booking_type', 'monthly')
                ->where('status', 'pending')
                ->whereBetween('start_datetime', [$dates['start'], $dates['end']])
                ->first();

            if ($existingBooking) {
                return redirect()
                    ->route('payment.show', ['booking' => $existingBooking->id])
                    ->with('info', 'شما قبلاً این ماه را رزرو کرده‌اید. لطفاً پرداخت را تکمیل کنید.');
            }
        }

        if (!session()->has('booking_token')) {
            $booking_token = bin2hex(random_bytes(32));
            session()->put('booking_token', $booking_token);
        } else {
            $booking_token = session()->get('booking_token');
        }

        $prices = $this->calculatePrices($space);
        $priceTypes = $this->getPriceTypes($space->type);

        $calendar = $this->calendarService->getMonthlyCalendarForDailyReserve($space, $year, $month);
        $yearlyCalendar = $this->calendarService->getYearlyCalendarForMonthlyReserve($space, $year);

        $weeklyData = null;
        if ($space->type === 'meeting_room') {
            try {
                if ($request->filled('week')) {
                    $startOfWeek = Carbon::parse($request->week)
                        ->startOfWeek(Carbon::SATURDAY)
                        ->toDateString();
                } else {
                    $startOfWeek = Carbon::now()
                        ->startOfWeek(Carbon::SATURDAY)
                        ->toDateString();
                }
            } catch (\Exception $e) {
                $startOfWeek = Carbon::now()
                    ->startOfWeek(Carbon::SATURDAY)
                    ->toDateString();
            }

            $weeklyData = $this->calendarService->getWeeklyCalendarForHourlyReserve($space, $startOfWeek);
        }

        $bookedDates = Booking::where('space_id', $space->id)
            ->whereIn('status', ['paid', 'pending', 'confirmed'])
            ->where('start_datetime', '>=', Carbon::now())
            ->pluck('start_datetime')
            ->map(fn($d) => Jalalian::fromCarbon($d)->format('Y/m/d'))
            ->toArray();

        return view('spaces.book', [
            'space' => $space,
            'prices' => $prices,
            'priceTypes' => $priceTypes,
            'type' => $type,
            'booking_token' => $booking_token,
            'calendarDays' => $calendar['calendarDays'],
            'today' => $calendar['today'],
            'year' => $calendar['year'],
            'month' => $calendar['month'],
            'currentMonthName' => $calendar['currentMonthName'],
            'previousMonth' => $calendar['previousMonth'],
            'previousYear' => $calendar['previousYear'],
            'nextMonth' => $calendar['nextMonth'],
            'nextYear' => $calendar['nextYear'],
            'months' => $yearlyCalendar['months'],
            'yearlyYear' => $yearlyCalendar['year'],
            'previousYearlyYear' => $yearlyCalendar['previousYear'],
            'nextYearlyYear' => $yearlyCalendar['nextYear'],
            'weeklyData' => $weeklyData,
            'bookedDates' => $bookedDates,
        ]);
    }

    public function storeBooking(Request $request, Space $space)
    {
        if ($request->booking_type === 'monthly') {
            $month = $request->selected_month;
            $year = $request->selected_year;
            if ($month && $year) {
                $request->merge([
                    'start_date' => $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01'
                ]);
            }
        }

        if ($request->booking_type === 'hourly') {
            if (!$request->start_time || !$request->end_time) {
                return back()->withErrors([
                    'start_time' => 'لطفاً ساعت شروع و پایان را انتخاب کنید.'
                ])->withInput();
            }
        }

        $priceTypes = $this->getPriceTypes($space->type);
        $validTypes = array_keys($priceTypes);

        $rules = [
            'booking_type' => 'required|in:' . implode(',', $validTypes),
            'start_date'   => 'required|date',
            'start_time'   => 'nullable',
            'end_time'     => 'nullable',
        ];

        if ($request->booking_type !== 'monthly') {
            $rules['start_date'] = 'required|date|after_or_equal:today';
        }

        $validated = $request->validate($rules);

        $prices = $this->calculatePrices($space);

        $start = null;
        $end = null;
        $price = 0;

        switch ($validated['booking_type']) {

            case 'hourly':
                $start = Carbon::parse($validated['start_date'] . ' ' . $validated['start_time']);
                $end = Carbon::parse($validated['start_date'] . ' ' . $validated['end_time']);

                $hours = $start->diffInHours($end);

                if ($hours <= 0) {
                    return back()->withErrors([
                        'end_time' => 'ساعت پایان باید بعد از ساعت شروع باشد.'
                    ])->withInput();
                }

                $existingBooking = Booking::where('space_id', $space->id)
                    ->where('user_id', Auth::id())
                    ->whereIn('status', ['paid', 'pending', 'confirmed'])
                    ->where('start_datetime', $start)
                    ->where('end_datetime', $end)
                    ->where('booking_type', 'hourly')
                    ->first();

                if ($existingBooking) {
                    return redirect()
                        ->route('payment.show', ['booking' => $existingBooking->id])
                        ->with('info', 'شما قبلاً این بازه زمانی را رزرو کرده‌اید. لطفاً پرداخت را تکمیل کنید.');
                }

                $exists = Booking::where('space_id', $space->id)
                    ->whereIn('status', ['paid', 'pending', 'confirmed'])
                    ->where('start_datetime', '<', $end->toDateTimeString())
                    ->where('end_datetime', '>', $start->toDateTimeString())
                    ->exists();

                if ($exists) {
                    return back()->withErrors([
                        'start_time' => 'این بازه زمانی قبلاً رزرو شده است.'
                    ])->withInput();
                }

                $price = $hours * $prices['hourly'];
                break;

            case 'daily':
                $start = Carbon::parse($validated['start_date'])->setTime(8, 0, 0);
                $end = Carbon::parse($validated['start_date'])->setTime(22, 0, 0);

                $existingBooking = Booking::where('space_id', $space->id)
                    ->where('user_id', Auth::id())
                    ->whereIn('status', ['paid', 'pending', 'confirmed'])
                    ->whereDate('start_datetime', $start->toDateString())
                    ->where('booking_type', 'daily')
                    ->first();

                if ($existingBooking) {
                    return redirect()
                        ->route('payment.show', ['booking' => $existingBooking->id])
                        ->with('info', 'شما قبلاً این روز را رزرو کرده‌اید. لطفاً پرداخت را تکمیل کنید.');
                }

                $bookingCount = Booking::where('space_id', $space->id)
                    ->whereIn('status', ['paid', 'pending', 'confirmed'])
                    ->where('start_datetime', '<', $end->toDateTimeString())
                    ->where('end_datetime', '>', $start->toDateTimeString())
                    ->count();

                if ($bookingCount >= $space->capacity) {
                    return back()->withErrors([
                        'start_date' => 'ظرفیت این روز تکمیل شده است.'
                    ])->withInput();
                }

                $price = $prices['daily'];
                break;

            case 'monthly':
                $year = $request->selected_year;
                $month = $request->selected_month;
                
                $dates = $this->convertJalaliToGregorian($year, $month);
                
                $start = $dates['start'];
                $end = $dates['end'];

                $today = Carbon::today();
                if ($start->lt($today)) {
                    return back()->withErrors([
                        'selected_month' => 'امکان رزرو ماه‌های گذشته وجود ندارد.'
                    ])->withInput();
                }

                $existingBooking = Booking::where('space_id', $space->id)
                    ->where('user_id', Auth::id())
                    ->whereIn('status', ['paid', 'pending', 'confirmed'])
                    ->where('booking_type', 'monthly')
                    ->whereBetween('start_datetime', [$start, $end])
                    ->first();

                if ($existingBooking) {
                    return redirect()
                        ->route('payment.show', ['booking' => $existingBooking->id])
                        ->with('info', 'شما قبلاً این ماه را رزرو کرده‌اید. لطفاً پرداخت را تکمیل کنید.');
                }

                $conflictingBookings = Booking::where('space_id', $space->id)
                    ->whereIn('status', ['paid', 'pending', 'confirmed'])
                    ->where('booking_type', 'monthly')
                    ->whereBetween('start_datetime', [$start, $end])
                    ->count();

                if ($conflictingBookings > 0) {
                    return back()->withErrors([
                        'selected_month' => 'این ماه قبلاً رزرو شده است.'
                    ])->withInput();
                }

                $price = $prices['monthly'];
                break;

            default:
                return back()->withErrors([
                    'booking_type' => 'نوع رزرو نامعتبر است.'
                ]);
        }

        if ($start === null || $end === null || $price === 0) {
            return back()->withErrors([
                'booking_type' => 'خطا در محاسبه قیمت یا تاریخ.'
            ])->withInput();
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'space_id' => $space->id,
            'booking_type' => $validated['booking_type'],
            'start_datetime' => $start,
            'end_datetime' => $end,
            'total_price' => $price,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('payment.show', ['booking' => $booking->id])
            ->with('success', 'رزرو با موفقیت ثبت شد. لطفاً برای تکمیل، پرداخت را انجام دهید.');
    }

    private function calculatePrices(Space $space)
    {
        $hourly = $space->price_per_hour ?? 0;
        $daily = $space->price_per_day ?? 0;
        $monthly = $space->price_per_month ?? 0;

        if ($daily > 0 && $hourly == 0) {
            $hourly = round($daily / 8);
        }

        if ($monthly > 0 && $daily == 0) {
            $daily = round($monthly / 22);
        }

        if ($hourly > 0 && $daily == 0) {
            $daily = $hourly * 8;
        }

        if ($hourly > 0 && $monthly == 0) {
            $monthly = $hourly * 8 * 22;
        }

        return [
            'hourly' => $hourly,
            'daily' => $daily,
            'monthly' => $monthly,
        ];
    }

    private function getPriceTypes(string $type): array
    {
        return match ($type) {
            'meeting_room' => [
                'hourly' => 'ساعتی',
            ],
            'desk' => [
                'daily' => 'روزانه',
                'monthly' => 'ماهانه',
            ],
            'private_office' => [
                'monthly' => 'ماهانه',
            ],
            default => [
                'hourly' => 'ساعتی',
                'daily' => 'روزانه',
                'monthly' => 'ماهانه',
            ],
        };
    }

    private function convertJalaliToGregorian(int $year, int $month): array
    {
        $monthPadded = str_pad($month, 2, '0', STR_PAD_LEFT);
        
        $firstDay = Jalalian::fromFormat('Y-m-d', $year . '-' . $monthPadded . '-01');
        $daysInMonth = $firstDay->getMonthDays();
        $dayPadded = str_pad($daysInMonth, 2, '0', STR_PAD_LEFT);
        $lastDay = Jalalian::fromFormat('Y-m-d', $year . '-' . $monthPadded . '-' . $dayPadded);
        
        return [
            'start' => $firstDay->toCarbon()->startOfDay(),
            'end' => $lastDay->toCarbon()->endOfDay(),
            'days' => $daysInMonth,
            'jalali_start' => $firstDay->format('Y/m/d'),
            'jalali_end' => $lastDay->format('Y/m/d'),
            'gregorian_start' => $firstDay->toCarbon()->format('Y-m-d'),
            'gregorian_end' => $lastDay->toCarbon()->format('Y-m-d'),
            'jalali_year' => $year,
            'jalali_month' => $month,
        ];
    }

    public function getAvailability(Request $request, Space $space)
    {
        $date = $request->date ? Carbon::parse($request->date) : Carbon::now();

        $bookings = Booking::where('space_id', $space->id)
            ->whereDate('start_datetime', '<=', $date)
            ->whereDate('end_datetime', '>=', $date)
            ->whereIn('status', ['paid', 'pending', 'confirmed'])
            ->get();

        $isAvailable = $bookings->count() < $space->capacity;

        return response()->json([
            'available' => $isAvailable,
            'booked_count' => $bookings->count(),
            'capacity' => $space->capacity,
            'date' => $date->format('Y-m-d'),
        ]);
    }

    public function getSimilarSpaces(Space $space)
    {
        $similarSpaces = Space::where('is_active', true)
            ->where('type', $space->type)
            ->where('id', '!=', $space->id)
            ->where('capacity', '>=', $space->capacity - 2)
            ->where('capacity', '<=', $space->capacity + 2)
            ->withCount('bookings')
            ->latest()
            ->take(4)
            ->get();

        return response()->json([
            'similar_spaces' => $similarSpaces
        ]);
    }
}