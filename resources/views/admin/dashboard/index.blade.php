@extends('admin.layouts.app')

@section('title', 'داشبورد')

@section('content')

<div class="dashboard">
    <div class="page-header">
        <div>
            <h1>داشبورد</h1>
            <p class="text-muted">به پنل مدیریت فضای کار اشتراکی خوش آمدید.</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-number">{{ $spacesCount }}</div>
                    <span class="icon"><img src="{{ asset('images/icons/office.png') }}" alt="فضا" width="50"></span>
            </div>
            <div class="stat-label">فضاها</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-number">{{ $bookingsCount }}</div>
                    <span class="icon"><img src="{{ asset('images/icons/booking.png') }}" alt="رزرو" width="50"></span>
            </div>
            <div class="stat-label">رزروها</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-number">{{ $usersCount }}</div>
                    <span class="icon"><img src="{{ asset('images/icons/users.png') }}" alt="کاربران" width="50"></span>
            </div>
            <div class="stat-label">کاربران</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-number">{{ $activeSpaces }}</div>
                    <span class="icon"><img src="{{ asset('images/icons/tick.png') }}" alt="کاربران" width="50"></span>
            </div>
            <div class="stat-label">فضاهای فعال</div>
        </div>
    </div>

          <div class="stat-card">
            <div class="stat-top">
                <div class="stat-number">{{$income}}</div>
                    <span class="icon"><img src="{{ asset('images/icons/income.png') }}" alt="درآمدها" width="50"></span>
            </div>
            <div class="stat-label">درآمدها</div>
        </div>

    <div class="card">
        <div class="card-header">
            <h3>رزروهای اخیر</h3>
            <a href="{{ route('admin.bookings.index') }}" class="card-action">مشاهده همه ←</a>
        </div>

        @if($recentBookings->isEmpty())
            <p class="text-muted">هیچ رزروی ثبت نشده است.</p>
        @else
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>کاربر</th>
                            <th>فضا</th>
                            <th>تاریخ</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBookings as $booking)
                            <tr>
                                <td>{{ $booking->user->name ?? 'نامشخص' }}</td>
                                <td>{{ $booking->space->name ?? 'نامشخص' }}</td>
                                <td>{{ verta($booking->start_datetime)->format('Y/m/d') }}</td>
                                <td>
                                    @switch($booking->status)
                                        @case('pending')
                                            <span class="status pending">در انتظار</span>
                                            @break
                                        @case('paid')
                                            <span class="status paid">پرداخت شده</span>
                                            @break
                                        @case('confirmed')
                                            <span class="status confirmed">تأیید شده</span>
                                            @break
                                        @case('approved')
                                            <span class="status approved">پذیرفته شده</span>
                                            @break
                                        @case('completed')
                                            <span class="status completed">تکمیل شده</span>
                                            @break
                                        @case('cancelled')
                                            <span class="status cancelled">لغو شده</span>
                                            @break
                                        @default
                                            <span class="status">{{ $booking->status }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-info">مشاهده</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<style>
    .stat-card .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-card .stat-number {
        font-size: 28px;
        font-weight: 800;
        color: var(--text-primary);
    }

    .stat-card .icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .stat-card .icon.blue { background: #dbeafe; }
    .stat-card .icon.green { background: #dcfce7; }
    .stat-card .icon.purple { background: #ede9fe; }
    .stat-card .icon.orange { background: #fef3c7; }

    .stat-card .stat-label {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 500;
        margin-top: 6px;
    }

    .status {
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }

    .status.pending { background: #fef3c7; color: #d97706; }
    .status.paid { background: #dbeafe; color: #2563eb; }
    .status.confirmed { background: #dcfce7; color: #16a34a; }
    .status.approved { background: #ede9fe; color: #7c3aed; }
    .status.completed { background: #d1fae5; color: #059669; }
    .status.cancelled { background: #fee2e2; color: #dc2626; }

    .btn-sm {
        padding: 3px 12px;
        font-size: 11px;
        border-radius: 6px;
    }

    .btn-info {
        background: #3b82f6;
        color: white;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-info:hover {
        background: #2563eb;
        transform: translateY(-1px);
    }

    .text-muted {
        color: var(--text-muted);
    }
</style>

@endsection