<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رزرو {{ $space->name }} | ورک‌هاب</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        .booking-wrapper {
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }
        .booking-wrapper .calendar-side {
            flex: 1.6;
            min-width: 0;
        }
        .booking-wrapper .booking-card {
            flex: 0 0 420px;
            min-width: 380px;
            background: white;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.08);
            border: 1px solid #e8edf5;
            position: sticky;
            top: 20px;
        }

        .calendar-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #f1f5f9;
        }

        .calendar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .calendar-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f8fafc;
            color: #1f2937;
            font-size: 18px;
            text-decoration: none;
            border: 1px solid #e5e7eb;
            transition: all 0.25s;
        }
        .calendar-nav:hover {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }
        .calendar-title {
            text-align: center;
        }
        .calendar-title h3 {
            font-size: 20px;
            margin: 0;
            color: #1f2937;
            font-weight: 700;
        }
        .calendar-title span {
            font-size: 13px;
            color: #94a3b8;
        }

        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
            margin-bottom: 10px;
            direction: rtl;
        }
        .calendar-weekdays div {
            text-align: center;
            font-weight: 600;
            color: #64748b;
            font-size: 13px;
            padding: 8px 0;
            background: #f8fafc;
            border-radius: 8px;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
            direction: rtl;
        }

        .calendar-day {
            aspect-ratio: 1/1;
            border-radius: 12px;
            padding: 4px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: white;
            border: 2px solid #e5e7eb;
            cursor: default;
            transition: all 0.2s;
        }
        .calendar-day.available { cursor: pointer; }
        .calendar-day.available:hover {
            background: #eff6ff;
            border-color: #2563eb;
            transform: scale(1.05);
        }
        .calendar-day.full {
            background: #fef2f2;
            border-color: #fecaca;
            opacity: 0.6;
        }
        .calendar-day.disabled {
            background: #f1f5f9;
            opacity: 0.4;
        }
        .calendar-day.today { border-color: #2563eb; }
        .calendar-day.selected {
            background: #2563eb;
            border-color: #2563eb;
            transform: scale(1.05);
        }
        .calendar-day.selected .day-number { color: white; }
        .calendar-day.selected .day-price { color: #bfdbfe; }

        .day-number {
            font-weight: 700;
            font-size: 17px;
            color: #1f2937;
        }
        .day-status {
            font-size: 9px;
            margin-top: 2px;
            padding: 2px 6px;
            border-radius: 999px;
        }
        .day-status.available {
            background: #dbeafe;
            color: #2563eb;
        }
        .day-status.full {
            background: #fee2e2;
            color: #dc2626;
        }
        .day-status.disabled {
            background: #e5e7eb;
            color: #94a3b8;
        }

        .booking-title {
            font-size: 22px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 22px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 16px;
        }

        .booking-summary {
            background: #f1f5f9;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 22px;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 16px;
        }
        .summary-item:not(:last-child) {
            border-bottom: 1px solid #e2e8f0;
        }
        .summary-item span { 
            color: #64748b; 
            font-weight: 500;
        }
        .summary-item strong { 
            color: #1f2937; 
            font-weight: 700;
            font-size: 17px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 6px;
            font-size: 14px;
        }
        .form-select, .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 14px;
            font-size: 16px;
            background: white;
            transition: 0.25s;
        }
        .form-select:focus, .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37,99,235,0.08);
        }

        .booking-note {
            background: #fef3c7;
            padding: 14px 20px;
            border-radius: 14px;
            color: #92400e;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .booking-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 16px 20px;
            border-radius: 16px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
        }
        .booking-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37,99,235,0.25);
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .mt-4 { margin-top: 18px; }

        .no-data-message {
            padding: 20px;
            background: #fef9e7;
            border: 1px solid #fcd34d;
            border-radius: 12px;
            color: #92400e;
            text-align: center;
        }

        #monthlyCalendarContainer {
            margin-right: 0;
            margin-left: auto;
        }

        #monthlyCalendarContainer .calendar-card {
            max-width: 750px;
            margin: 0 auto;
        }

        #monthlyCalendarContainer .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            margin-bottom: 12px;
            direction: rtl;
        }

        #monthlyCalendarContainer .calendar-weekdays div {
            text-align: center;
            font-weight: 700;
            color: #475569;
            font-size: 13px;
            padding: 8px 0;
            background: #f1f5f9;
            border-radius: 10px;
        }

        #monthlyCalendarContainer .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            direction: rtl;
        }

        #monthlyCalendarContainer .calendar-day {
            aspect-ratio: 1/1.1;
            border-radius: 12px;
            padding: 6px 2px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: white;
            border: 2px solid #e5e7eb;
            cursor: default;
            transition: all 0.2s;
            min-height: 75px;
        }

        #monthlyCalendarContainer .calendar-day .day-number {
            font-weight: 700;
            font-size: 16px;
            color: #1f2937;
            margin-bottom: 2px;
        }

        #monthlyCalendarContainer .calendar-day .day-status {
            font-size: 9px;
            margin-top: 2px;
            padding: 2px 8px;
            border-radius: 999px;
            white-space: nowrap;
            font-weight: 600;
        }

        #monthlyCalendarContainer .day-capacity-label {
            font-size: 10px;
            margin: 2px 0;
            font-weight: 600;
            text-align: center;
        }

        #monthlyCalendarContainer .day-capacity-label.available-text {
            color: #2563eb;
        }

        #monthlyCalendarContainer .day-capacity-label.full-text {
            color: #dc2626;
        }

        #monthlyCalendarContainer .day-price {
            font-size: 10px;
            color: #16a34a;
            margin-top: 1px;
            font-weight: 600;
        }

        #monthlyCalendarContainer .day-price small {
            font-size: 8px;
            font-weight: 400;
            color: #64748b;
        }

        #monthlyCalendarContainer .calendar-day.empty {
            background: transparent;
            border: none;
            cursor: default;
        }

        #monthlyCalendarContainer .calendar-day.disabled {
            background: #f1f5f9;
            opacity: 0.4;
            cursor: not-allowed;
        }

        #monthlyCalendarContainer .calendar-day.disabled .day-number {
            color: #94a3b8;
        }

        #monthlyCalendarContainer .calendar-day.full {
            background: #fef2f2;
            border-color: #fca5a5;
            opacity: 0.7;
            cursor: not-allowed;
        }

        #monthlyCalendarContainer .calendar-day.full .day-number {
            color: #dc2626;
        }

        #monthlyCalendarContainer .calendar-day.today {
            border-color: #2563eb;
            border-width: 3px;
            background: #eff6ff;
        }

        #monthlyCalendarContainer .calendar-day.today .day-number {
            color: #2563eb;
        }

        #monthlyCalendarContainer .calendar-day.selected {
            background: #2563eb;
            border-color: #2563eb;
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        #monthlyCalendarContainer .calendar-day.selected .day-number {
            color: white;
        }

        #monthlyCalendarContainer .calendar-day.selected .day-price {
            color: #bfdbfe;
        }

        #monthlyCalendarContainer .calendar-day.available:hover {
            background: #eff6ff;
            border-color: #2563eb;
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        }

        #monthlyCalendarContainer .day-status.available {
            background: #dbeafe;
            color: #2563eb;
        }

        #monthlyCalendarContainer .day-status.full {
            background: #fee2e2;
            color: #dc2626;
        }

        #monthlyCalendarContainer .day-status.disabled {
            background: #e5e7eb;
            color: #94a3b8;
        }

        #monthlyCalendarContainer .calendar-title h3 {
            font-size: 18px;
            margin: 0;
            color: #1f2937;
            font-weight: 700;
        }

        #monthlyCalendarContainer .calendar-title span {
            font-size: 12px;
            color: #94a3b8;
        }

        #monthlyCalendarContainer .calendar-nav {
            width: 36px;
            height: 36px;
            font-size: 16px;
        }

        @media (max-width: 1200px) {
            .booking-wrapper .booking-card {
                flex: 0 0 380px;
                min-width: 340px;
            }
        }

        @media (max-width: 992px) {
            .booking-wrapper .booking-card {
                flex: 0 0 340px;
                min-width: 300px;
            }
        }

        @media (max-width: 768px) {
            .booking-wrapper {
                flex-direction: column;
                gap: 30px;
            }
            .booking-wrapper .booking-card {
                flex: 1;
                min-width: 100%;
                position: static;
            }
            #monthlyCalendarContainer .calendar-card {
                max-width: 100%;
            }
            #monthlyCalendarContainer .calendar-day {
                min-height: 60px;
                padding: 4px 2px;
                border-radius: 10px;
            }
            #monthlyCalendarContainer .calendar-day .day-number {
                font-size: 14px;
            }
            #monthlyCalendarContainer .calendar-weekdays div {
                font-size: 11px;
                padding: 6px 0;
            }
            #monthlyCalendarContainer .day-status {
                font-size: 8px;
                padding: 2px 5px;
            }
            #monthlyCalendarContainer .day-capacity-label {
                font-size: 8px;
            }
            #monthlyCalendarContainer .day-price {
                font-size: 8px;
            }
        }

        @media (max-width: 480px) {
            #monthlyCalendarContainer .calendar-day {
                min-height: 50px;
                border-radius: 8px;
                padding: 2px;
            }
            #monthlyCalendarContainer .calendar-day .day-number {
                font-size: 12px;
            }
            #monthlyCalendarContainer .calendar-weekdays div {
                font-size: 9px;
                padding: 4px 0;
            }
            #monthlyCalendarContainer .calendar-weekdays {
                gap: 4px;
            }
            #monthlyCalendarContainer .calendar-grid {
                gap: 4px;
            }
            #monthlyCalendarContainer .day-status {
                font-size: 7px;
                padding: 1px 4px;
            }
        }

        .booking-card .booking-title {
            text-align: right;
        }

        .booking-card .booking-summary {
            text-align: right;
        }

        .booking-card .summary-item {
            display: flex;
            justify-content: space-between;
            flex-direction: row-reverse;
            text-align: right;
        }

        .booking-card .summary-item span {
            text-align: right;
        }

        .booking-card .summary-item strong {
            text-align: right;
        }

        .booking-card .form-group > div {
            text-align: right !important;
            padding-right: 0 !important;
        }

        .booking-card .form-select {
            text-align: right;
        }

        .booking-card .booking-note {
            text-align: right;
            justify-content: flex-start;
        }

        .booking-card .booking-note i {
            margin-left: 8px;
        }

        .booking-card .booking-btn {
            text-align: center;
        }
    </style>
    
</head>
<body>

    @include('partials.navbar')

    <div class="container py-5">

        <div class="mb-4">
            <h1 style="font-size: 34px; font-weight: 700; color: #1f2937; border-bottom: 3px solid #8db0fd; padding-bottom: 12px; padding-right: 20px; margin-bottom: 20px;">
                {{ $space->name }}
            </h1>
            @if($space->description)
                <p class="text-muted">{{ $space->description }}</p>
            @endif
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('space.booking.store', $space) }}" method="POST" id="bookingForm">
            @csrf
            <input type="hidden" name="booking_token" value="{{ $booking_token ?? '' }}">

            <div class="booking-wrapper">

                <div class="calendar-side">

                    <div id="monthlyCalendarContainer">
                        @include('spaces.booking.monthly-calendar')
                    </div>

                    <div id="yearlyCalendarContainer" style="display: none;">
                        @include('spaces.booking.yearly-calendar')
                    </div>

                    @if($space->type === 'meeting_room')
                        <div id="hourlyCalendarContainer" style="display: none; margin-top: 20px;">
                            @if(isset($weeklyData) && !empty($weeklyData['weekDays']))
                                @include('spaces.booking.hourly-calendar')
                            @else
                                <div class="no-data-message">
                                    <span style="font-size: 18px;">⚠️</span>
                                    <p style="margin-top: 8px; font-weight: 500;">اطلاعات تقویم هفتگی در دسترس نیست.</p>
                                    <small style="color: #78716c;">لطفاً با پشتیبانی تماس بگیرید.</small>
                                </div>
                            @endif
                        </div>
                    @endif

                </div>

                <div class="booking-card">

                    <h4 class="booking-title">📋 اطلاعات رزرو</h4>

                    <div style="background: #f8fafc; border-radius: 12px; padding: 14px 16px; margin-bottom: 18px;">
                        <div style="margin-bottom: 8px;">
                            <div style="color: #64748b; font-weight: 500; font-size: 12px; margin-bottom: 2px;">تاریخ</div>
                            <p id="selectedDate" style="color: #1f2937; font-weight: 700; font-size: 16px;">-</p>

                    </div>  

                    <div style="border-top: 1px solid #e2e8f0; padding-top: 8px;">
                        <div style="color: #64748b; font-weight: 500; font-size: 12px; margin-bottom: 2px;">هزینه</div>
                            <p id="selectedPrice" style="color: #1f2937; font-weight: 700; font-size: 16px;">-</p>
                        </div>
                    </div>
                    
                    <input type="hidden" name="start_date" id="start_date" value="{{ old('start_date') }}">
                    <input type="hidden" name="selected_month" id="selected_month" value="{{ old('selected_month') }}">
                    <input type="hidden" name="selected_year" id="selected_year" value="{{ old('selected_year') }}">
                    <input type="hidden" name="space_id" value="{{ $space->id }}">

                    <input type="hidden" name="start_time" id="start_time" value="{{ old('start_time') }}">
                    <input type="hidden" name="end_time" id="end_time" value="{{ old('end_time') }}">
                        <div style="font-weight:600;color:#475569;font-size:15px;margin-bottom:8px;padding-right:15px;">📌 نوع رزرو</div>

                    <div class="form-group">
                        <select name="booking_type" id="booking_type" class="form-select" required onchange="toggleCalendar()">
                            <option value="">انتخاب کنید</option>
                            @if($space->type == 'private_office')
                                <option value="monthly" {{ old('booking_type') == 'monthly' ? 'selected' : '' }}>ماهانه</option>
                            @elseif($space->type == 'meeting_room')
                                <option value="hourly" {{ old('booking_type') == 'hourly' ? 'selected' : '' }}>ساعتی</option>
                            @else
                                @foreach($priceTypes as $key => $title)
                                    <option value="{{ $key }}" {{ old('booking_type') == $key ? 'selected' : '' }}>
                                        {{ $title }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="booking-note mt-4">
                        <span style="font-size: 18px;"></span>
                        <span id="noteText">ابتدا یک روز از تقویم انتخاب کنید.</span>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="booking-btn" onclick="return validateBooking();">
                            ✅ ثبت رزرو
                        </button>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('spaces.show', $space) }}" style="display:block; width:100%; text-align:center; padding:14px; border-radius:14px; border:2px solid #e2e8f0; color:#475569; text-decoration:none; transition:0.3s; font-weight:600; font-size:15px; background:white;" 
                           onmouseover="this.style.borderColor='#2563eb'; this.style.color='#2563eb';" 
                           onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#475569';">
                            ← بازگشت به صفحه فضا
                        </a>
                    </div>

                </div>

            </div>

        </form>

    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const typeFromUrl = urlParams.get('type');
        const spaceType = '{{ $space->type }}';
        const selectedType = '{{ $type ?? 'monthly' }}';

        function changeMonth(year, month) {
            const currentUrl = new URL(window.location.href);
            const currentType = currentUrl.searchParams.get('type') || 'monthly';
            currentUrl.searchParams.set('year', year);
            currentUrl.searchParams.set('month', month);
            currentUrl.searchParams.set('type', currentType);
            window.location.href = currentUrl.toString();
        }
   

        function toggleCalendar() {
            let type = document.getElementById('booking_type').value;
            
            if (!type && typeFromUrl) {
                type = typeFromUrl;
            }
            
            if (!type && selectedType) {
                type = selectedType;
            }
            
            if (type && !typeFromUrl) {
                const currentUrl = new URL(window.location.href);
                currentUrl.searchParams.set('type', type);
                window.history.replaceState({}, '', currentUrl.toString());
            }
            
            const monthlyContainer = document.getElementById('monthlyCalendarContainer');
            const yearlyContainer = document.getElementById('yearlyCalendarContainer');
            const hourlyContainer = document.getElementById('hourlyCalendarContainer');
            const note = document.getElementById('noteText');

            document.getElementById('selectedDate').innerText = 'انتخاب نشده';
            document.getElementById('selectedPrice').innerText = '-';
            document.getElementById('start_date').value = '';
            document.getElementById('selected_month').value = '';
            document.getElementById('selected_year').value = '';
            document.getElementById('start_time').value = '';
            document.getElementById('end_time').value = '';

            document.querySelectorAll('.calendar-day.selected').forEach(el => el.classList.remove('selected'));
            document.querySelectorAll('.month-card').forEach(el => {
                el.style.borderColor = '#e5e7eb';
                el.style.background = 'white';
            });

            if (spaceType === 'private_office') {
                monthlyContainer.style.display = 'none';
                yearlyContainer.style.display = 'block';
                if (hourlyContainer) hourlyContainer.style.display = 'none';
                note.innerText = 'یک ماه از تقویم سالانه انتخاب کنید.';
                return;
            }

            if (spaceType === 'meeting_room' && type === 'hourly') {
                monthlyContainer.style.display = 'none';
                yearlyContainer.style.display = 'none';
                if (hourlyContainer) {
                    hourlyContainer.style.display = 'block';
                }
                note.innerText = 'ابتدا یک روز از تقویم انتخاب کنید، سپس بازه ساعتی را مشخص کنید.';
                return;
            }

            if (type === 'monthly') {
                monthlyContainer.style.display = 'none';
                yearlyContainer.style.display = 'block';
                if (hourlyContainer) hourlyContainer.style.display = 'none';
                note.innerText = 'یک ماه از تقویم سالانه انتخاب کنید.';
                return;
            }

            monthlyContainer.style.display = 'block';
            yearlyContainer.style.display = 'none';
            if (hourlyContainer) hourlyContainer.style.display = 'none';
            note.innerText = 'یک روز از تقویم انتخاب کنید.';
        }

        window.selectDay = function(el) {
            if (el.classList.contains('disabled') || el.classList.contains('full')) return;

            document.querySelectorAll('.calendar-day.available, .calendar-day.selected')
                .forEach(d => d.classList.remove('selected'));

            el.classList.add('selected');

            document.getElementById('start_date').value = el.dataset.date;
            document.getElementById('selectedDate').innerText = el.dataset.jalali;
            document.getElementById('selectedPrice').innerText =
                Number(el.dataset.price).toLocaleString('fa-IR') + ' تومان';
        };

        window.selectMonth = function(el) {
            if (el.style.cursor === 'not-allowed') return;

            document.querySelectorAll('.month-card').forEach(c => {
                c.style.borderColor = '#e5e7eb';
                c.style.background = 'white';
            });

            el.style.borderColor = '#2563eb';
            el.style.background = '#eff6ff';

            const name = el.querySelector('div:nth-child(2)').innerText;
            const month = el.dataset.month;
            const year = el.dataset.year;
            const price = el.dataset.price;

            document.getElementById('selectedDate').innerText = name + ' ' + year;
            document.getElementById('selectedPrice').innerText =
                Number(price).toLocaleString('fa-IR') + ' تومان';

            document.getElementById('selected_month').value = month;
            document.getElementById('selected_year').value = year;
        };

        function validateBooking() {
            const type = document.getElementById('booking_type').value;

            if (spaceType === 'private_office') {
                if (type !== 'monthly') {
                    alert('برای پرایوت آفیس فقط رزرو ماهانه امکان‌پذیر است.');
                    return false;
                }
                const month = document.getElementById('selected_month').value;
                const year = document.getElementById('selected_year').value;
                if (!month || !year) {
                    alert('لطفاً یک ماه از تقویم سالانه انتخاب کنید.');
                    return false;
                }
                return true;
            }

            if (spaceType === 'meeting_room') {
                if (!type) {
                    alert('لطفاً نوع رزرو را انتخاب کنید.');
                    return false;
                }

                if (type === 'hourly') {
                    const startDate = document.getElementById('start_date').value;
                    const startTime = document.getElementById('start_time').value;
                    const endTime = document.getElementById('end_time').value;
                    
                    if (!startDate) {
                        alert('لطفاً یک روز از تقویم انتخاب کنید.');
                        return false;
                    }
                    if (!startTime || !endTime) {
                        alert('لطفاً بازه ساعتی را به‌طور کامل انتخاب کنید.');
                        return false;
                    }
                    return true;
                }

                const startDate = document.getElementById('start_date').value;
                if (!startDate) {
                    alert('لطفاً یک روز از تقویم انتخاب کنید.');
                    return false;
                }
                return true;
            }

            if (!type) {
                alert('لطفاً نوع رزرو را انتخاب کنید.');
                return false;
            }

            if (type === 'monthly') {
                const month = document.getElementById('selected_month').value;
                const year = document.getElementById('selected_year').value;
                if (!month || !year) {
                    alert('لطفاً یک ماه از تقویم سالانه انتخاب کنید.');
                    return false;
                }
            } else {
                const startDate = document.getElementById('start_date').value;
                if (!startDate) {
                    alert('لطفاً یک روز از تقویم انتخاب کنید.');
                    return false;
                }
            }

            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('booking_type');

            if (typeFromUrl) {
                for (let opt of select.options) {
                    if (opt.value === typeFromUrl) {
                        opt.selected = true;
                        break;
                    }
                }
            } else if (selectedType) {
                for (let opt of select.options) {
                    if (opt.value === selectedType) {
                        opt.selected = true;
                        break;
                    }
                }
            }

            if (spaceType === 'meeting_room' && !typeFromUrl && !selectedType) {
                const hourlyOption = Array.from(select.options).find(opt => opt.value === 'hourly');
                if (hourlyOption && !select.value) {
                    select.value = 'hourly';
                }
            }

            select.addEventListener('change', function() {
                const currentUrl = new URL(window.location.href);
                currentUrl.searchParams.set('type', this.value);
                window.history.replaceState({}, '', currentUrl.toString());
                toggleCalendar();
            });

            toggleCalendar();
        });
    </script>

</body>
</html>