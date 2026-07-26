<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show(Booking $booking)
    {
        $space = $booking->space;
        return view('payment.show', compact('booking', 'space'));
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

        $paymentMethod = $request->payment_method;

        if ($paymentMethod == 'cash') {
            $booking->update([
                'status' => 'pending'
            ]);

            return redirect()->route('payment.success', $booking)
                ->with('success', 'رزرو شما با موفقیت ثبت شد. لطفاً مبلغ را در محل پرداخت کنید.');
        }

        $booking->update([
            'status' => 'paid'
        ]);
        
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