<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Space;
use Carbon\Carbon;
use Morilog\Jalali\Jalalian;
use Illuminate\Database\Eloquent\Collection;

class CalendarService
{   
    private const Booking_Status = [
        'pending',
        'paid',
        'approved',
    ];
    
    private const Month_Names = [
        1  => 'فروردین',
        2  => 'اردیبهشت',
        3  => 'خرداد',
        4  => 'تیر',
        5  => 'مرداد',
        6  => 'شهریور',
        7  => 'مهر',
        8  => 'آبان',
        9  => 'آذر',
        10 => 'دی',
        11 => 'بهمن',
        12 => 'اسفند',
    ];
    
    private const Week_Days = [
        'شنبه',
        'یکشنبه',
        'دوشنبه',
        'سه‌شنبه',
        'چهارشنبه',
        'پنجشنبه',
        'جمعه',
    ];

    private const Work_Start_at = 8;
    private const Work_End_at = 22;
    private const Status_Available = 'available';
    private const Status_Booked = 'booked';
    private const Status_Disabled = 'disabled';
    private const Status_Full = 'full';

    private function getPrice(Space $space): int|float
    {
        return match ($space->type) {
            'meeting_room'   => $space->price_per_hour ?? 0,
            'desk'           => $space->price_per_day ?? 0,
            'private_office' => $space->price_per_month ?? 0,
            default          => 0,
        };
    }

    public function getMonthlyCalendarForDailyReserve(Space $space, int $year, int $month): array    
    {
        $today = Jalalian::now();

        if ($month < 1) {
            $month = 12;
            $year--;
        }

        if ($month > 12) {
            $month = 1;
            $year++;
        }

        $firstDay = new Jalalian($year, $month, 1);
        $daysInMonth = $firstDay->getMonthDays();
        $lastDay = new Jalalian($year, $month, $daysInMonth);

        $startOfMonthCarbon = $firstDay->toCarbon()->startOfDay();
        $endOfMonthCarbon = $lastDay->toCarbon()->endOfDay();

        $monthlyBookings = Booking::where('space_id', $space->id)
            ->where('start_datetime', '<=', $endOfMonthCarbon->toDateTimeString())
            ->where('end_datetime', '>=', $startOfMonthCarbon->toDateTimeString())
            ->whereIn('status', self::Booking_Status)
            ->get(['start_datetime', 'end_datetime']);

        $weekDay = ($firstDay->toCarbon()->dayOfWeek + 1) % 7;
        $calendarDays = [];
        $price = $this->getPrice($space);

        for ($i = 0; $i < $weekDay; $i++) {
            $calendarDays[] = null;
        }

        $type = strtolower(trim($space->type));
        $isSpecial = in_array($type, ['meeting_room', 'private_office']);

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $jalaliDate = new Jalalian($year, $month, $day);
            $carbonDate = $jalaliDate->toCarbon();
            
            $dayStartStr = $carbonDate->copy()->startOfDay()->toDateTimeString();
            $dayEndStr = $carbonDate->copy()->endOfDay()->toDateTimeString();

            $dayBookingsCount = $monthlyBookings->filter(function ($booking) use ($dayStartStr, $dayEndStr) {
                return $booking->start_datetime <= $dayEndStr && $booking->end_datetime >= $dayStartStr;
            })->count();

            if ($isSpecial) {
                $remainingCapacity = $dayBookingsCount > 0 ? 0 : 1;
                $isFull = $dayBookingsCount > 0;
            } else {
                $remainingCapacity = max(0, $space->capacity - $dayBookingsCount);
                $isFull = $dayBookingsCount >= $space->capacity;
            }

            if ($carbonDate->isBefore(Carbon::today())) {
                $status = self::Status_Disabled;
            } elseif ($isFull) {
                $status = self::Status_Full;
            } else {
                $status = self::Status_Available;
            }

            $calendarDays[] = [
                'day'                => $day,
                'date'               => $carbonDate->toDateString(),
                'jalali'             => $jalaliDate->format('Y/m/d'),
                'price'              => $price,
                'status'             => $status,
                'remaining_capacity' => $remainingCapacity,
                'is_today'           => $jalaliDate->format('Y/m/d') === $today->format('Y/m/d'),
            ];
        }

        while (count($calendarDays) < 42) {
            $calendarDays[] = null;
        }

        $previousMonth = $month - 1;
        $previousYear = $year;
        if ($previousMonth < 1) {
            $previousMonth = 12;
            $previousYear--;
        }

        $nextMonth = $month + 1;
        $nextYear = $year;
        if ($nextMonth > 12) {
            $nextMonth = 1;
            $nextYear++;
        }

        return [
            'calendarDays'     => $calendarDays,
            'today'            => $today,
            'year'             => $year,
            'month'            => $month,
            'currentMonthName' => self::Month_Names[$month],
            'previousMonth'    => $previousMonth,
            'previousYear'     => $previousYear,
            'nextMonth'        => $nextMonth,
            'nextYear'         => $nextYear,
        ];
    }

    public function getYearlyCalendarForMonthlyReserve(Space $space, int $year): array
    {
        $months = [];
        $today = Jalalian::now();
        $todayYear = $today->getYear();
        $todayMonth = $today->getMonth();

        for ($m = 1; $m <= 12; $m++)
        {
            $jalaliDate = new Jalalian($year, $m, 1);
            $daysInMonth = $jalaliDate->getMonthDays();

            $price = $space->price_per_month ?? 0;

            $carbonStart = $jalaliDate->toCarbon()->startOfDay()->toDateTimeString();
            $carbonEnd = (new Jalalian($year, $m, $daysInMonth))
                        ->toCarbon()
                        ->endOfDay()
                        ->toDateTimeString();

            if ($year < $todayYear || ($year == $todayYear && $m < $todayMonth))
            {
                $status = self::Status_Disabled;
            }
            else 
            {
                $bookingCount = Booking::where('space_id', $space->id)
                        ->where('start_datetime', '<=', $carbonEnd)
                        ->where('end_datetime', '>=', $carbonStart)
                        ->whereIn('status', self::Booking_Status)
                        ->count();

                $type = strtolower(trim($space->type));
                $isSpecial = in_array($type, ['meeting_room', 'private_office']);

                if ($isSpecial && $bookingCount > 0)
                {
                    $status = self::Status_Full;
                }
                elseif ($bookingCount >= $space->capacity) 
                {
                    $status = self::Status_Full;
                }
                else 
                {
                    $status = self::Status_Available;
                }
            }

            $months[] = [
                'month'      => $m,
                'name'       => self::Month_Names[$m],
                'days'       => $daysInMonth,
                'price'      => $price,
                'status'     => $status,
                'start_date' => $carbonStart,
                'end_date'   => $carbonEnd,
            ];
        }

        return [
            'months'       => $months,
            'year'         => $year,
            'previousYear' => $year - 1,
            'nextYear'     => $year + 1,
        ];
    }

    public function getWeeklyCalendarForHourlyReserve(Space $space, string $startDate): array
    {
        $startOfWork = self::Work_Start_at;
        $endOfWork = self::Work_End_at;

        $start = Carbon::parse($startDate)->startOfWeek(Carbon::SATURDAY);
        $end = $start->copy()->addDays(6)->endOfDay();

        $weeklyBookings = Booking::where('space_id', $space->id)
            ->where('start_datetime', '<=', $end->toDateTimeString())
            ->where('end_datetime', '>=', $start->copy()->startOfDay()->toDateTimeString())
            ->whereIn('status', self::Booking_Status)
            ->get(['start_datetime', 'end_datetime']);

        $weekDays = [];
        $now = Carbon::now();
        $today = $now->toDateString();

        for ($i = 0; $i < 7; $i++) {
            $day = $start->copy()->addDays($i);
            $dayStartStr = $day->copy()->startOfDay()->toDateTimeString();
            $dayEndStr = $day->copy()->endOfDay()->toDateTimeString();

            $dayBookings = $weeklyBookings->filter(function ($booking) use ($dayStartStr, $dayEndStr) {
                return $booking->start_datetime <= $dayEndStr && $booking->end_datetime >= $dayStartStr;
            });

            $occupiedSlots = $this->getOccupiedSlotsFromCollection($dayBookings, $day);

            $slots = [];
            for ($h = $startOfWork; $h < $endOfWork; $h++) {
                $hourKey = sprintf('%02d:00', $h);
                $isOccupied = false;

                for ($m = 0; $m < 60; $m += 15) {
                    $minuteKey = sprintf('%02d:%02d', $h, $m);
                    if (isset($occupiedSlots[$minuteKey])) {
                        $isOccupied = true;
                        break;
                    }
                }

                $isPastDay = $day->isPast() && !$day->isToday();

                $isToday = $day->toDateString() === $today;
                $isPastHour = $isToday && $now->hour >= $h;

                $isCurrentHourPast = $isToday && $now->hour == $h && $now->minute > 30;

                $isDisabled = $isOccupied || $isPastDay || $isPastHour || $isCurrentHourPast;

                $slots[] = [
                    'time'     => $hourKey,
                    'hour'     => $h,
                    'status'   => $isOccupied ? self::Status_Booked : self::Status_Available,
                    'disabled' => $isDisabled,
                    'price'    => $this->getPrice($space),
                    'selected' => false,
                ];
            }

            $weekDays[] = [
                'date'     => $day->toDateString(),
                'jalali'   => Jalalian::fromCarbon($day)->format('Y/m/d'),
                'day_name' => self::Week_Days[$i],
                'is_today' => $day->isToday(),
                'is_past'  => $day->isPast(),
                'slots'    => $slots,
            ];
        }

        $previousWeek = $start->copy()->subWeek()->toDateString();
        $nextWeek = $start->copy()->addWeek()->toDateString();

        return [
            'weekDays'     => $weekDays,
            'startDate'    => $start->toDateString(),
            'startHour'    => $startOfWork,
            'endHour'      => $endOfWork,
            'previousWeek' => $previousWeek,
            'nextWeek'     => $nextWeek,
        ];
    }
    private function getOccupiedSlotsFromCollection(Collection $bookings, Carbon $day): array
    {
        $occupiedSlots = [];

        foreach ($bookings as $booking) {
            $bookingStart = Carbon::parse($booking->start_datetime);
            $bookingEnd = Carbon::parse($booking->end_datetime);

            $start = $bookingStart->max($day->copy()->startOfDay());
            $end = $bookingEnd->min($day->copy()->endOfDay());

            $start = $start->max($day->copy()->setTime(self::Work_Start_at, 0, 0));
            $end = $end->min($day->copy()->setTime(self::Work_End_at, 0, 0));

            if ($start >= $end) {
                continue;
            }

            for ($t = $start->copy(); $t < $end; $t->addMinutes(15)) {
                $occupiedSlots[$t->format('H:i')] = true;
            }
        }

        return $occupiedSlots;
    }
}