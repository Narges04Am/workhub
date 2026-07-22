@extends('admin.layouts.app')

@section('title', 'مدیریت رزروها')

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }
    .page-header h2 {
        font-size: 22px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    .table-wrap {
        background: white;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .table thead {
        background: #f8fafc;
        border-bottom: 2px solid #eef2f6;
    }
    .table thead th {
        text-align: right;
        padding: 14px 18px;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table tbody td {
        padding: 14px 18px;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .table tbody tr:last-child td { border-bottom: none; }
    .table tbody tr:hover { background: #fafcff; }
    .badge {
        padding: 4px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    .badge-success { background: #dcfce7; color: #16a34a; }
    .badge-danger { background: #fee2e2; color: #dc2626; }
    .badge-warning { background: #fef3c7; color: #d97706; }
    .badge-info { background: #dbeafe; color: #2563eb; }
    .badge-secondary { background: #f1f5f9; color: #64748b; }
    .table-actions {
        display: flex;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
    }
    .btn-action {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.25s;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        background: #f1f5f9;
        color: #1e293b;
    }
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .btn-action.view {
        background: #dbeafe;
        color: #2563eb;
    }
    .btn-action.view:hover {
        background: #2563eb;
        color: white;
    }
    .btn-action.confirm {
        background: #dcfce7;
        color: #16a34a;
    }
    .btn-action.confirm:hover {
        background: #16a34a;
        color: white;
    }
    .btn-action.cancel {
        background: #fee2e2;
        color: #dc2626;
    }
    .btn-action.cancel:hover {
        background: #dc2626;
        color: white;
    }
    .empty-state {
        text-align: center;
        padding: 50px 20px;
    }
    .empty-state p { color: #94a3b8; }
    .alert-success {
        background: #dcfce7;
        color: #16a34a;
        padding: 12px 18px;
        border-radius: 10px;
        border: 1px solid #86efac;
        margin-bottom: 16px;
    }
    .alert-danger {
        background: #fee2e2;
        color: #dc2626;
        padding: 12px 18px;
        border-radius: 10px;
        border: 1px solid #fca5a5;
        margin-bottom: 16px;
    }
    @media (max-width: 768px) {
        .table-actions { flex-direction: column; gap: 4px; }
        .btn-action { width: 100%; justify-content: center; }
    }
</style>

<div class="page-header">
    <h2>مدیریت رزروها</h2>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert-danger">{{ session('error') }}</div>
@endif

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>کاربر</th>
                <th>فضا</th>
                <th>نوع رزرو</th>
                <th>شروع</th>
                <th>پایان</th>
                <th>مبلغ</th>
                <th>وضعیت</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                @php
                    $now = \Carbon\Carbon::now();
                    $start = \Carbon\Carbon::parse($booking->start_datetime);
                    $canCancel = $now->lessThan($start) && $booking->status != 'cancelled' && $booking->status != 'completed';
                    $canConfirm = $now->lessThan($start) && $booking->status == 'pending';
                @endphp
                <tr>
                    <td>#{{ $booking->id }}</td>
                    <td>{{ $booking->user->name }}</td>
                    <td>{{ $booking->space->name }}</td>
                    <td>
                        <span class="badge badge-info">
                            @switch($booking->booking_type)
                                @case('hourly') ساعتی @break
                                @case('daily') روزانه @break
                                @case('monthly') ماهانه @break
                                @default {{ $booking->booking_type }}
                            @endswitch
                        </span>
                    </td>
                    <td>{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($booking->start_datetime))->format('Y/m/d H:i') }}</td>
                    <td>{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($booking->end_datetime))->format('Y/m/d H:i') }}</td>
                    <td>{{ number_format($booking->total_price) }} تومان</td>
                    <td>
                        @if($booking->status == 'pending')
                            <span class="badge badge-warning">در انتظار</span>
                        @elseif($booking->status == 'paid')
                            <span class="badge badge-success">پرداخت شده</span>
                        @elseif($booking->status == 'cancelled')
                            <span class="badge badge-danger">لغو شده</span>
                        @else
                            <span class="badge badge-secondary">{{ $booking->status }}</span>
                        @endif
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn-action view" title="مشاهده">مشاهده</a>
                            @if($canConfirm)
                                <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST" style="display:inline;">
                                    @csrf @method('PUT')
                                    <button type="submit" class="btn-action confirm" onclick="return confirm('تأیید شود؟')" title="تأیید">تأیید</button>
                                </form>
                            @endif
                            @if($canCancel)
                                <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" style="display:inline;">
                                    @csrf @method('PUT')
                                    <button type="submit" class="btn-action cancel" onclick="return confirm('لغو شود؟')" title="لغو">لغو</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="empty-state">
                        <p>هنوز رزروی ثبت نشده است</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection