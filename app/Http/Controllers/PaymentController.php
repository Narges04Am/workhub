<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show(Booking $booking)
    {
        return view('payment.show', compact('booking'));
    }

    public function pay(Request $request, Booking $booking)
    {
        if ($booking->status == 'paid') {
            return redirect()->route('payment.success', $booking)
                ->with('info', 'این رزرو قبلاً پرداخت شده است.');
        }

        if ($booking->status == 'cancelled') {
            return redirect()->route('payment.cancel', $booking)
                ->with('error', 'این رزرو لغو شده است.');
        }

        $booking->update(['status' => 'paid']);
        
        return redirect()->route('payment.success', $booking)
            ->with('success', 'پرداخت با موفقیت انجام شد.');
    }

    public function success(Booking $booking)
    {
        return view('payment.success', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);
        return view('payment.cancel', compact('booking'));
    }
}