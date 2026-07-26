<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد | ورک‌هاب</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #eff6ff;
            --primary-dark: #1d4ed8;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --bg-white: #ffffff;
            --bg-gray: #f8fafc;
            --border-color: #e2e8f0;
            --shadow: 0 1px 3px rgba(0,0,0,0.06);
            --shadow-hover: 0 4px 12px rgba(0,0,0,0.08);
            --radius: 12px;
            --green: #16a34a;
            --green-bg: #dcfce7;
            --yellow: #f59e0b;
            --yellow-bg: #fef3c7;
            --blue: #2563eb;
            --blue-bg: #dbeafe;
            --purple: #7c3aed;
            --purple-bg: #ede9fe;
            --orange: #ea580c;
            --orange-bg: #ffedd5;
            --red: #dc2626;
            --red-bg: #fee2e2;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #f1f5f9;
            font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
            min-height: 100vh;
            color: var(--text-primary);
        }

        .dashboard-container {
            max-width: 1320px;
            margin: 0 auto;
            padding: 24px 20px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 24px;
            align-items: start;
        }

        .welcome-hero {
            grid-column: 1 / -1;
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            padding: 20px 28px;
            border-radius: var(--radius);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: var(--shadow);
        }
        .welcome-hero h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-primary);
        }
        .welcome-hero h1 span {
            color: var(--primary);
        }
        .welcome-hero p {
            color: var(--text-secondary);
            font-size: 14px;
            margin-top: 2px;
        }
        .welcome-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }
        .btn-profile {
            background: var(--primary);
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-profile:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37,99,235,0.3);
        }
        .btn-outline-sm {
            border: 1px solid var(--border-color);
            background: var(--bg-white);
            color: var(--text-secondary);
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 13px;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-outline-sm:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }
        .btn-profile-sm {
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 13px;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-profile-sm:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }
        .btn-profile-sm .avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
        }

        .alert {
            grid-column: 1 / -1;
            padding: 12px 18px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 14px;
            border: 1px solid transparent;
        }
        .alert-success {
            background: var(--green-bg);
            color: #166534;
            border-color: #86efac;
        }
        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fca5a5;
        }

        .upcoming-ticket {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 16px 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
            transition: all 0.25s;
        }
        .upcoming-ticket:hover {
            box-shadow: var(--shadow-hover);
        }
        .ticket-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .ticket-icon {
            font-size: 26px;
            background: var(--primary-light);
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ticket-details h4 {
            font-size: 16px;
            color: var(--text-primary);
            margin: 2px 0 4px;
        }
        .upcoming-badge {
            font-size: 11px;
            color: var(--primary);
            background: var(--primary-light);
            padding: 2px 10px;
            border-radius: 999px;
            display: inline-block;
            font-weight: 600;
        }
        .ticket-meta {
            display: flex;
            gap: 14px;
            font-size: 13px;
            color: var(--text-secondary);
            flex-wrap: wrap;
            align-items: center;
        }
        .space-type-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            background: var(--bg-gray);
            color: var(--text-muted);
        }
        .space-type-badge.desk { background: var(--blue-bg); color: var(--blue); }
        .space-type-badge.office { background: var(--purple-bg); color: var(--purple); }
        .space-type-badge.meeting { background: var(--orange-bg); color: var(--orange); }

        .btn-ticket-action {
            background: var(--primary);
            color: white;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.25s;
            white-space: nowrap;
        }
        .btn-ticket-action:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37,99,235,0.25);
        }

        .bookings-card-container {
            display: flex;
            flex-direction: column;
        }

        .bookings-card {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 16px 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }
        .bookings-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-color);
        }
        .bookings-header h3 {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-primary);
        }
        .booking-count {
            font-size: 12px;
            color: var(--text-muted);
            background: var(--bg-gray);
            padding: 2px 10px;
            border-radius: 999px;
        }

        .filter-tabs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .filter-tab {
            padding: 4px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s;
            background: var(--bg-white);
            color: var(--text-secondary);
        }
        .filter-tab:hover {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary);
        }
        .filter-tab.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .table-wrap {
            overflow-x: auto;
            margin: 0 -4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        th {
            text-align: right;
            padding: 10px 12px;
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-secondary);
            vertical-align: middle;
        }
        td:first-child {
            font-weight: 600;
            color: var(--text-primary);
        }
        tr:hover td {
            background: #fafbfc;
        }

        .booking-label {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 12px;
            border-radius: 999px;
            display: inline-block;
        }
        .booking-label.active {
            background: var(--green-bg);
            color: var(--green);
        }
        .booking-label.completed {
            background: var(--red-bg);
            color: var(--red);
        }
        .booking-label.pending {
            background: var(--yellow-bg);
            color: var(--yellow);
        }
        .booking-label.upcoming {
            background: var(--blue-bg);
            color: var(--blue);
        }
        .booking-label.cancelled {
            background: var(--red-bg);
            color: var(--red);
        }

        .space-type-badge-sm {
            font-size: 10px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 999px;
            background: var(--bg-gray);
            color: var(--text-muted);
            white-space: nowrap;
        }
        .space-type-badge-sm.desk { background: var(--blue-bg); color: var(--blue); }
        .space-type-badge-sm.office { background: var(--purple-bg); color: var(--purple); }
        .space-type-badge-sm.meeting { background: var(--orange-bg); color: var(--orange); }

        .stats-sidebar {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .sidebar-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .stat-card {
            background: var(--bg-white);
            border-radius: var(--radius);
            padding: 14px 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s;
        }
        .stat-card:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow-hover);
        }
        .stat-label {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .stat-number {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            margin-top: 2px;
            line-height: 1.2;
        }
        .stat-icon {
            font-size: 24px;
            opacity: 0.6;
        }

        .stat-card.total .stat-number { color: var(--blue); }
        .stat-card.active .stat-number { color: var(--green); }
        .stat-card.completed .stat-number { color: var(--red); }

        .empty-state {
            text-align: center;
            padding: 40px 16px;
        }
        .empty-icon {
            font-size: 48px;
            margin-bottom: 12px;
        }
        .empty-state h3 {
            font-size: 17px;
            color: var(--text-primary);
            margin-bottom: 6px;
        }
        .empty-state p {
            color: var(--text-secondary);
            font-size: 14px;
            margin-bottom: 16px;
        }
        .btn-outline {
            display: inline-block;
            padding: 8px 24px;
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.25s;
        }
        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 700px) {
            .welcome-hero {
                flex-direction: column;
                align-items: flex-start;
            }
            .welcome-hero h1 { font-size: 20px; }
            .upcoming-ticket {
                flex-direction: column;
                align-items: stretch;
            }
            .ticket-info {
                flex-direction: column;
                align-items: flex-start;
            }
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
            .table-wrap table { font-size: 12px; }
            td, th { padding: 6px 8px; }
            .bookings-card { padding: 12px; }
        }

        @media (max-width: 450px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .dashboard-container {
                padding: 12px 8px;
            }
        }
    </style>
</head>
<body>

    @include('partials.navbar')

    <main>
        <div class="dashboard-container">

            <div class="dashboard-grid">

                <div class="welcome-hero">
                    <div>
                        <h1>سلام <span>{{ auth()->user()->name }}</span> 👋</h1>
                        <p>به پنل کاربری ورک‌هاب خوش آمدید</p>
                    </div>
                    <div class="welcome-actions">
                        <a href="{{ route('spaces.index') }}" class="btn-outline-sm">🔍 جستجوی فضا</a>
                        <a href="{{ route('profile.edit') }}" class="btn-profile-sm">
                            <span class="avatar">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            پروفایل
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="bookings-card-container">

                    @if(isset($upcomingBooking) && $upcomingBooking)
                        @php
                            $upcoming = $upcomingBooking;
                            $now = \Carbon\Carbon::now();
                            $start = \Carbon\Carbon::parse($upcoming->start_datetime);
                            $end = \Carbon\Carbon::parse($upcoming->end_datetime);

                            if ($upcoming->status === 'pending') {
                                $statusDisplay = 'pending';
                                $statusLabel = 'در انتظار';
                                $statusClass = 'pending';
                                $badgeText = 'در انتظار پرداخت';
                            } elseif ($upcoming->status === 'paid') {
                                if ($end->lt($now)) {
                                    $statusDisplay = 'completed';
                                    $statusLabel = 'تمام شده';
                                    $statusClass = 'completed';
                                    $badgeText = 'آخرین رزرو';
                                } else {
                                    $statusDisplay = 'active';
                                    $statusLabel = 'فعال';
                                    $statusClass = 'active';
                                    $badgeText = 'نزدیک‌ترین زمان حضور';
                                }
                            } else {
                                $statusDisplay = 'unknown';
                                $statusLabel = 'نامشخص';
                                $statusClass = 'completed';
                                $badgeText = 'رزرو';
                            }

                            $spaceType = $upcoming->space->type ?? 'unknown';
                            $typeClass = match($spaceType) {
                                'desk' => 'desk',
                                'private_office' => 'office',
                                'meeting_room' => 'meeting',
                                default => ''
                            };
                            $typeLabel = match($spaceType) {
                                'desk' => 'میز اشتراکی',
                                'private_office' => 'دفتر خصوصی',
                                'meeting_room' => 'اتاق جلسه',
                                default => $spaceType
                            };
                        @endphp
                        <div class="upcoming-ticket">
                            <div class="ticket-info">
                                <div class="ticket-icon">🎟️</div>
                                <div class="ticket-details">
                                    <span class="upcoming-badge">{{ $badgeText }}</span>
                                    <h4>{{ $upcoming->space->name }}</h4>
                                    <div class="ticket-meta">
                                        <span>⏱️ {{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($upcoming->start_datetime))->format('Y/m/d H:i') }}</span>
                                        <span>📌 {{ $upcoming->booking_type == 'hourly' ? 'ساعتی' : ($upcoming->booking_type == 'daily' ? 'روزانه' : 'ماهانه') }}</span>
                                        <span class="space-type-badge {{ $typeClass }}">{{ $typeLabel }}</span>
                                        <span class="booking-label {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="upcoming-ticket" style="opacity:0.7;">
                            <div class="ticket-info">
                                <div class="ticket-icon" style="color:#94a3b8;">📅</div>
                                <div class="ticket-details">
                                    <span class="upcoming-badge" style="color:#94a3b8;">رزرو فعالی ندارید</span>
                                    <h4 style="color:var(--text-secondary);">برای شروع، یک فضا را رزرو کنید</h4>
                                </div>
                            </div>
                            <a href="{{ route('spaces.index') }}" class="btn-ticket-action">مشاهده فضاها</a>
                        </div>
                    @endif

                    <div class="bookings-card">

                        <div class="bookings-header">
                            <h3>📋 رزروهای شما</h3>
                            <span class="booking-count">{{ isset($bookings) ? $bookings->count() : 0 }} رزرو</span>
                        </div>

                        <div class="filter-tabs">
                            <button class="filter-tab active" onclick="filterBookings('all', this)">همه</button>
                            <button class="filter-tab" onclick="filterBookings('active', this)">🟢 فعال</button>
                            <button class="filter-tab" onclick="filterBookings('pending', this)">⏳ در انتظار</button>
                            <button class="filter-tab" onclick="filterBookings('completed', this)">🔴 تمام شده</button>
                        </div>

                        @if(isset($bookings) && $bookings->count())
                            <div class="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>فضا</th>
                                            <th>نوع فضا</th>
                                            <th>نوع رزرو</th>
                                            <th>شروع</th>
                                            <th>پایان</th>
                                            <th>قیمت</th>
                                            <th>وضعیت</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bookings as $booking)
                                            @php
                                                $now = \Carbon\Carbon::now();
                                                $start = \Carbon\Carbon::parse($booking->start_datetime);
                                                $end = \Carbon\Carbon::parse($booking->end_datetime);

                                                if ($booking->status === 'pending') {
                                                    $statusDisplay = 'pending';
                                                    $statusLabel = 'در انتظار';
                                                    $statusClass = 'pending';
                                                } elseif ($booking->status === 'paid') {
                                                    if ($end->lt($now)) {
                                                        $statusDisplay = 'completed';
                                                        $statusLabel = 'تمام شده';
                                                        $statusClass = 'completed';
                                                    } else {
                                                        $statusDisplay = 'active';
                                                        $statusLabel = 'فعال';
                                                        $statusClass = 'active';
                                                    }
                                                } else {
                                                    $statusDisplay = 'unknown';
                                                    $statusLabel = 'نامشخص';
                                                    $statusClass = 'completed';
                                                }

                                                $spaceType = $booking->space->type ?? 'unknown';
                                                $typeClass = match($spaceType) {
                                                    'desk' => 'desk',
                                                    'private_office' => 'office',
                                                    'meeting_room' => 'meeting',
                                                    default => ''
                                                };
                                                $typeLabel = match($spaceType) {
                                                    'desk' => 'میز اشتراکی',
                                                    'private_office' => 'دفتر خصوصی',
                                                    'meeting_room' => 'اتاق جلسه',
                                                    default => $spaceType
                                                };
                                            @endphp
                                            <tr class="booking-row" data-status="{{ $statusDisplay }}">
                                                <td>{{ $booking->space->name }}</td>
                                                <td>
                                                    <span class="space-type-badge-sm {{ $typeClass }}">{{ $typeLabel }}</span>
                                                </td>
                                                <td>
                                                    @switch($booking->booking_type)
                                                        @case('hourly') ساعتی @break
                                                        @case('daily') روزانه @break
                                                        @case('monthly') ماهانه @break
                                                        @default {{ $booking->booking_type }}
                                                    @endswitch
                                                </td>
                                                <td>{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($booking->start_datetime))->format('Y/m/d H:i') }}</td>
                                                <td>{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($booking->end_datetime))->format('Y/m/d H:i') }}</td>
                                                <td>{{ number_format($booking->total_price) }} تومان</td>
                                                <td>
                                                    <span class="booking-label {{ $statusClass }}">{{ $statusLabel }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-icon">📅</div>
                                <h3>هیچ رزروی ندارید</h3>
                                <p>برای شروع، یک فضای کاری را رزرو کنید.</p>
                                <a href="{{ route('spaces.index') }}" class="btn-outline">مشاهده فضاها</a>
                            </div>
                        @endif

                    </div>

                </div>

                <div class="stats-sidebar">

                    <h3 class="sidebar-title">📊 خلاصه وضعیت</h3>

                    <div class="stats-grid">

                        <div class="stat-card total">
                            <div>
                                <div class="stat-label">کل رزروها</div>
                                <div class="stat-number">{{ $stats['total'] ?? 0 }}</div>
                            </div>
                            <div class="stat-icon">📋</div>
                        </div>

                        <div class="stat-card active">
                            <div>
                                <div class="stat-label">فعال</div>
                                <div class="stat-number">{{ $stats['active'] ?? 0 }}</div>
                            </div>
                            <div class="stat-icon">⚡</div>
                        </div>

                        <div class="stat-card completed">
                            <div>
                                <div class="stat-label">تمام شده</div>
                                <div class="stat-number">{{ $stats['completed'] ?? 0 }}</div>
                            </div>
                            <div class="stat-icon">✅</div>
                        </div>

                    </div>

                    @if(isset($spaceStats) && count($spaceStats) > 0)
                        <div style="margin-top: 8px;">
                            <h3 style="font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px;">🏢 بر اساس نوع فضا</h3>
                            <div style="display: flex; flex-direction: column; gap: 6px;">
                                @foreach($spaceStats as $stat)
                                    @php
                                        $typeClass = match($stat['type']) {
                                            'desk' => 'desk',
                                            'private_office' => 'office',
                                            'meeting_room' => 'meeting',
                                            default => ''
                                        };
                                        $typeLabel = match($stat['type']) {
                                            'desk' => 'میز اشتراکی',
                                            'private_office' => 'دفتر خصوصی',
                                            'meeting_room' => 'اتاق جلسه',
                                            default => $stat['name']
                                        };
                                    @endphp
                                    <div style="display: flex; justify-content: space-between; align-items: center; background: var(--bg-white); padding: 8px 14px; border-radius: 8px; border: 1px solid var(--border-color); font-size: 13px;">
                                        <span style="font-weight: 500; color: var(--text-primary);">
                                            <span class="space-type-badge-sm {{ $typeClass }}">{{ $typeLabel }}</span>
                                            {{ $stat['name'] }}
                                        </span>
                                        <span style="font-weight: 600; color: var(--primary);">{{ $stat['count'] }} رزرو</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(isset($typeStats))
                        <div style="margin-top: 8px;">
                            <h3 style="font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px;">📌 بر اساس نوع رزرو</h3>
                            <div style="display: flex; flex-direction: column; gap: 6px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; background: var(--bg-white); padding: 8px 14px; border-radius: 8px; border: 1px solid var(--border-color); font-size: 13px;">
                                    <span style="font-weight: 500; color: var(--text-primary);">ساعتی</span>
                                    <span style="font-weight: 600; color: var(--orange);">{{ $typeStats['hourly'] ?? 0 }}</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; background: var(--bg-white); padding: 8px 14px; border-radius: 8px; border: 1px solid var(--border-color); font-size: 13px;">
                                    <span style="font-weight: 500; color: var(--text-primary);">روزانه</span>
                                    <span style="font-weight: 600; color: var(--blue);">{{ $typeStats['daily'] ?? 0 }}</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; background: var(--bg-white); padding: 8px 14px; border-radius: 8px; border: 1px solid var(--border-color); font-size: 13px;">
                                    <span style="font-weight: 500; color: var(--text-primary);">ماهانه</span>
                                    <span style="font-weight: 600; color: var(--purple);">{{ $typeStats['monthly'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

            </div>

        </div>
    </main>

    @include('partials.footer')

    <script>
        document.getElementById('menuBtn')?.addEventListener('click', function() {
            document.querySelector('.nav-links')?.classList.toggle('open');
        });

        function filterBookings(status, btn) {
            const rows = document.querySelectorAll('.booking-row');
            const tabs = document.querySelectorAll('.filter-tab');

            tabs.forEach(tab => tab.classList.remove('active'));
            btn.classList.add('active');

            rows.forEach(row => {
                if (status === 'all') {
                    row.style.display = '';
                } else {
                    const rowStatus = row.dataset.status;
                    if (status === 'pending') {
                        row.style.display = (rowStatus === 'pending' || rowStatus === 'upcoming') ? '' : 'none';
                    } else {
                        row.style.display = rowStatus === status ? '' : 'none';
                    }
                }
            });
        }
    </script>

</body>
</html>