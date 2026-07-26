<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'space'])->latest()->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(string $id)
    {
        $booking = Booking::with(['user', 'space'])->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function cancel(string $id)
    {
        $booking = Booking::findOrFail($id);

        $now = Carbon::now();
        $start = Carbon::parse($booking->start_datetime);

        if ($now->greaterThanOrEqualTo($start)) {
            return redirect()->route('admin.bookings.index')
                ->with('error', 'امکان لغو رزرو وجود ندارد. زمان رزرو شروع شده است.');
        }

        if ($booking->status == 'cancelled') {
            return redirect()->route('admin.bookings.index')
                ->with('error', 'این رزرو قبلاً لغو شده است.');
        }

        if ($booking->status == 'paid' && $booking->end_datetime < Carbon::now()) {
            return redirect()->route('admin.bookings.index')
                ->with('error', 'این رزرو انجام شده و قابل لغو نیست.');
        }

        $booking->update(['status' => 'cancelled']);
        
        return redirect()->route('admin.bookings.index')
            ->with('success', 'رزرو با موفقیت لغو شد.');
    }

    public function confirm(Booking $booking)
    {
        if ($booking->status != 'pending') {
            return redirect()->route('admin.bookings.index')
                ->with('error', 'این رزرو در وضعیت قابل تأیید نیست.');
        }

        $booking->update(['status' => 'paid']);
        
        return redirect()->route('admin.bookings.index')
            ->with('success', 'رزرو با موفقیت تأیید شد.');
    }

    public function complete(Booking $booking)
    {
        if ($booking->status != 'paid') {
            return redirect()->route('admin.bookings.index')
                ->with('error', 'فقط رزروهای پرداخت شده قابل تکمیل هستند.');
        }

        if ($booking->end_datetime > Carbon::now()) {
            return redirect()->route('admin.bookings.index')
                ->with('error', 'زمان رزرو هنوز تمام نشده است.');
        }

        $booking->update(['status' => 'completed']);
        
        return redirect()->route('admin.bookings.index')
            ->with('success', 'رزرو با موفقیت تکمیل شد.');
    }
}