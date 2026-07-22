@extends('admin.layouts.app')

@section('title', 'جزئیات رزرو #' . $booking->id)

@section('content')

<div class="page-header">
    <h2>جزئیات رزرو</h2>
    <div>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
            بازگشت به لیست
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>اطلاعات رزرو</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">شناسه</th>
                        <td>#{{ $booking->id }}</td>
                    </tr>
                    <tr>
                        <th>کاربر</th>
                        <td>{{ $booking->user->name }} ({{ $booking->user->email }})</td>
                    </tr>
                    <tr>
                        <th>فضا</th>
                        <td>{{ $booking->space->name }}</td>
                    </tr>
                    <tr>
                        <th>نوع رزرو</th>
                        <td>
                            @if($booking->booking_type == 'hourly')
                                <span class="badge badge-info">ساعتی</span>
                            @elseif($booking->booking_type == 'daily')
                                <span class="badge badge-warning">روزانه</span>
                            @elseif($booking->booking_type == 'monthly')
                                <span class="badge badge-success">ماهانه</span>
                            @else
                                <span class="badge badge-secondary">{{ $booking->booking_type }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>تاریخ شروع</th>
                        <td>{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($booking->start_datetime))->format('Y/m/d H:i') }}</td>
                    </tr>
                    <tr>
                        <th>تاریخ پایان</th>
                        <td>{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($booking->end_datetime))->format('Y/m/d H:i') }}</td>
                    </tr>
                    <tr>
                        <th>مدت زمان</th>
                        <td>
                            @php
                                $start = \Carbon\Carbon::parse($booking->start_datetime);
                                $end = \Carbon\Carbon::parse($booking->end_datetime);
                                $hours = $start->diffInHours($end);
                            @endphp
                            {{ $hours }} ساعت
                        </td>
                    </tr>
                    <tr>
                        <th>مبلغ کل</th>
                        <td><strong>{{ number_format($booking->total_price) }} تومان</strong></td>
                    </tr>
                    <tr>
                        <th>وضعیت</th>
                        <td>
                            @if($booking->status == 'pending')
                                <span class="badge badge-warning">در انتظار</span>
                            @elseif($booking->status == 'confirmed')
                                <span class="badge badge-success">تأیید شده</span>
                            @elseif($booking->status == 'cancelled')
                                <span class="badge badge-danger">لغو شده</span>
                            @elseif($booking->status == 'completed')
                                <span class="badge badge-info">انجام شده</span>
                            @else
                                <span class="badge badge-secondary">{{ $booking->status }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>تاریخ ثبت</th>
                        <td>{{ $booking->created_at }}</td>
                    </tr>
                    <tr>
                        <th>آخرین بروزرسانی</th>
                        <td>{{ $booking->updated_at }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4>عملیات</h4>
            </div>
            <div class="card-body">
                @php
                    $now = \Carbon\Carbon::now();
                    $start = \Carbon\Carbon::parse($booking->start_datetime);
                    $canCancel = $now->lessThan($start) && $booking->status != 'cancelled' && $booking->status != 'completed';
                    $canConfirm = $now->lessThan($start) && $booking->status == 'pending';
                @endphp

                @if($canConfirm)
                    <form action="{{ route('admin.bookings.confirm', $booking->id) }}" method="POST" style="margin-bottom:10px;">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success btn-block" onclick="return confirm('آیا از تأیید این رزرو مطمئن هستید؟')">
                            ✓ تأیید رزرو
                        </button>
                    </form>
                @endif

                @if($canCancel)
                    <form action="{{ route('admin.bookings.cancel', $booking->id) }}" method="POST" style="margin-bottom:10px;">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('آیا از لغو این رزرو مطمئن هستید؟')">
                            ✕ لغو رزرو
                        </button>
                    </form>
                @endif

                @if($booking->status == 'cancelled')
                    <div class="alert alert-danger" style="margin-top:10px;">
                        ❌ این رزرو لغو شده است.
                    </div>
                @endif

                @if($booking->status == 'completed')
                    <div class="alert alert-info" style="margin-top:10px;">
                        ✅ این رزرو انجام شده است.
                    </div>
                @endif

                @if(!$canCancel && $booking->status != 'cancelled' && $booking->status != 'completed')
                    <div class="alert alert-warning" style="margin-top:10px;">
                        ⚠️ زمان رزرو شروع شده است و امکان لغو وجود ندارد.
                    </div>
                @endif

                @if($booking->status == 'pending' && !$canConfirm)
                    <div class="alert alert-warning" style="margin-top:10px;">
                        ⚠️ زمان رزرو شروع شده است و امکان تأیید وجود ندارد.
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>اطلاعات کاربر</h4>
            </div>
            <div class="card-body">
                <p><strong>نام:</strong> {{ $booking->user->name }}</p>
                <p><strong>ایمیل:</strong> {{ $booking->user->email }}</p>
                <p><strong>تلفن:</strong> {{ $booking->user->phone ?? 'ثبت نشده' }}</p>
                <a href="{{ route('admin.users.show', $booking->user->id) }}" class="btn btn-info btn-sm">
                    👤 مشاهده پروفایل کاربر
                </a>
            </div>
        </div>
    </div>
</div>

@endsection