<!-- <style>
    .calendar-day.full {
        background-color: #fee2e2 !important;
        border: 1.5px solid #fca5a5 !important;
        cursor: not-allowed;
    }

    .calendar-day.full .day-number {
        color: #dc2626 !important;
    }

    .day-status.full {
        color: #ffffff !important;
        background-color: #dc2626 !important;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 11px;
    }

    .day-capacity-label {
        font-size: 12px;
        margin: 4px 0;
        font-weight: 600;
        text-align: center;
    }
    
    .day-capacity-label.available-text {
        color: #2563eb;
    }

    .day-capacity-label.full-text {
        color: #dc2626;
    }

    .day-price {
        font-size: 11px;
        color: #16a34a;
        margin-top: 2px;
        font-weight: bold;
    }
</style>

<div class="booking-wrapper">
    <div class="calendar-card">
        <div class="calendar-header">
            <a href="javascript:void(0)" class="calendar-nav" onclick="changeMonth({{ $previousYear }}, {{ $previousMonth }})">
                ‹
            </a>

            <div class="calendar-title">
                <h3>{{ $currentMonthName }} {{ $year }}</h3>
                <span>تقویم رزرو روزانه</span>
            </div>

            <a href="javascript:void(0)" class="calendar-nav" onclick="changeMonth({{ $nextYear }}, {{ $nextMonth }})">
                ›
            </a>
        </div> 

        <div class="calendar-weekdays">
            <div>شنبه</div>
            <div>یکشنبه</div>
            <div>دوشنبه</div>
            <div>سه‌شنبه</div>
            <div>چهارشنبه</div>
            <div>پنجشنبه</div>
            <div>جمعه</div>
        </div>

        <div class="calendar-grid">
            @foreach($calendarDays as $day)
                @if($day === null)
                    <div class="calendar-day empty"></div>
                @else
                    @php
                        $classes = 'calendar-day';

                        if ($day['status'] === 'available') {
                            $classes .= ' available';
                        }

                        if ($day['status'] === 'full') {
                            $classes .= ' full';
                        }

                        if ($day['status'] === 'disabled') {
                            $classes .= ' disabled';
                        }

                        if ($day['is_today']) {
                            $classes .= ' today';
                        }

                        $remainingCapacity = $day['remaining_capacity'] ?? 0;
                        $capacity = $space->capacity ?? 0;
                        $isFull = ($day['status'] === 'full' || $remainingCapacity <= 0);
                    @endphp

                    <div
                        class="{{ $classes }}"
                        data-date="{{ $day['date'] }}"
                        data-jalali="{{ $day['jalali'] }}"
                        data-price="{{ $day['price'] }}"
                        data-status="{{ $day['status'] }}"
                    >
                        <div class="day-number">
                            {{ $day['day'] }}
                        </div>

                        @if($day['status'] !== 'disabled' && $capacity > 0)
                            @if($isFull)
                                <div class="day-capacity-label full-text">تکمیل</div>
                            @else
                                <div class="day-capacity-label available-text">{{ $remainingCapacity }} صندلی</div>
                            @endif
                        @endif

                        @if($day['status'] === 'available' && $day['price'] > 0)
                            <div class="day-price">
                                {{ number_format($day['price']) }} <small>تومان</small>
                            </div>
                        @endif

                        @if($day['status'] === 'available')
                            <span class="day-status available" style="display:flex; justify-content:center; align-items:center;">
                                قابل رزرو
                            </span>
                        @elseif($day['status'] === 'full')
                            <span class="day-status full" style="display:flex; justify-content:center; align-items:center;">
                                تکمیل ظرفیت
                            </span>
                        @else
                            <span class="day-status disabled" style="display:flex; justify-content:center; align-items:center;">
                                گذشته
                            </span>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const days = document.querySelectorAll('.calendar-day.available');
    const hiddenDate = document.getElementById('start_date');
    const selectedDate = document.getElementById('selectedDate');
    const selectedPrice = document.getElementById('selectedPrice');

    days.forEach(function(day){
        day.addEventListener('click', function(){
            days.forEach(function(item){
                item.classList.remove('selected');
            });
            this.classList.add('selected');
            
            hiddenDate.value = this.dataset.date;
            if(selectedDate) {
                selectedDate.innerText = this.dataset.jalali;
            }

            const price = this.dataset.price;
            if(selectedPrice) {
                if(price && price > 0){
                    selectedPrice.innerText = Number(price).toLocaleString('fa-IR') + ' تومان';
                }
                else {
                    selectedPrice.innerText = 'رایگان';
                }
            }
        });
    });

    const bookingForm = document.querySelector('form');
    if(bookingForm) {
        bookingForm.addEventListener('submit', function (e) {
            if (!hiddenDate.value) {
                e.preventDefault();
                alert('لطفاً ابتدا یک روز از تقویم را انتخاب کنید.');
                return;
            }

            const bookingType = document.getElementById('booking_type');
            if (bookingType && !bookingType.value) {
                e.preventDefault();
                alert('لطفاً نوع رزرو را انتخاب کنید.');
                return;
            }
        });
    }
});
</script>
@endpush -->


<style>
    .calendar-day.full {
        background-color: #fee2e2 !important;
        border: 1.5px solid #fca5a5 !important;
        cursor: not-allowed;
    }

    .calendar-day.full .day-number {
        color: #dc2626 !important;
    }

    .day-status.full {
        color: #ffffff !important;
        background-color: #dc2626 !important;
        padding: 1px 4px;
        border-radius: 3px;
        font-size: 8px;
    }

    .day-capacity-label {
        font-size: 8px;
        margin: 1px 0;
        font-weight: 600;
        text-align: center;
        line-height: 1.2;
    }
    
    .day-capacity-label.available-text {
        color: #2563eb;
    }

    .day-capacity-label.full-text {
        color: #dc2626;
    }

    .day-price {
        font-size: 8px;
        color: #16a34a;
        margin-top: 1px;
        font-weight: bold;
        line-height: 1.2;
    }

    .calendar-day {
        aspect-ratio: 1/1.1;
        border-radius: 8px;
        padding: 2px 1px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: white;
        border: 2px solid #e5e7eb;
        cursor: default;
        transition: all 0.2s;
        min-height: 55px;
        width: 100%;
        overflow: hidden;
    }

    .calendar-day .day-number {
        font-weight: 700;
        font-size: 13px;
        color: #1f2937;
        line-height: 1.3;
        margin-bottom: 1px;
    }

    .calendar-day .day-status {
        font-size: 7px;
        padding: 1px 4px;
        border-radius: 999px;
        white-space: nowrap;
        font-weight: 600;
        margin-top: 1px;
        line-height: 1.3;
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

    .calendar-weekdays div {
        text-align: center;
        font-weight: 600;
        color: #64748b;
        font-size: 10px;
        padding: 3px 0;
        background: #f8fafc;
        border-radius: 4px;
    }

    .calendar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .calendar-title h3 {
        font-size: 15px;
        margin: 0;
        color: #1f2937;
        font-weight: 700;
    }

    .calendar-title span {
        font-size: 9px;
        color: #94a3b8;
    }

    .calendar-nav {
        width: 28px;
        height: 28px;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f8fafc;
        color: #1f2937;
        text-decoration: none;
        border: 1px solid #e5e7eb;
        transition: all 0.25s;
    }

    .calendar-nav:hover {
        background: #2563eb;
        color: white;
        border-color: #2563eb;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 3px;
    }

    .calendar-weekdays {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 3px;
        margin-bottom: 4px;
    }

    .calendar-day.empty {
        background: transparent;
        border: none;
        cursor: default;
    }

    .calendar-day.today {
        border-color: #2563eb;
        border-width: 2px;
        background: #eff6ff;
    }

    .calendar-day.today .day-number {
        color: #2563eb;
    }

    .calendar-day.selected {
        background: #2563eb;
        border-color: #2563eb;
        transform: scale(1.05);
        box-shadow: 0 2px 10px rgba(37, 99, 235, 0.3);
    }

    .calendar-day.selected .day-number {
        color: white;
    }

    .calendar-day.selected .day-price {
        color: #bfdbfe;
    }

    .calendar-day.available:hover {
        background: #eff6ff;
        border-color: #2563eb;
        transform: scale(1.05);
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.15);
        cursor: pointer;
    }

    .calendar-day.disabled {
        background: #f1f5f9;
        opacity: 0.4;
        cursor: not-allowed;
    }

    .calendar-day.disabled .day-number {
        color: #94a3b8;
    }

    .calendar-card {
        background: white;
        border-radius: 16px;
        padding: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        border: 1px solid #f1f5f9;
    }

    @media (max-width: 768px) {
        .calendar-day {
            min-height: 45px;
        }
        
        .calendar-day .day-number {
            font-size: 11px;
        }
        
        .calendar-day .day-status {
            font-size: 6px;
            padding: 1px 3px;
        }
        
        .day-price {
            font-size: 7px;
        }
        
        .day-capacity-label {
            font-size: 7px;
        }
        
        .calendar-weekdays div {
            font-size: 8px;
            padding: 2px 0;
        }
        
        .calendar-title h3 {
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {
        .calendar-day {
            min-height: 38px;
            border-radius: 6px;
            padding: 1px;
        }
        
        .calendar-day .day-number {
            font-size: 10px;
        }
        
        .calendar-grid {
            gap: 2px;
        }
        
        .calendar-weekdays {
            gap: 2px;
        }
    }
</style>

<div class="booking-wrapper">
    <div class="calendar-card">
        <div class="calendar-header">
            <a href="javascript:void(0)" class="calendar-nav" onclick="changeMonth({{ $previousYear }}, {{ $previousMonth }})">
                ‹
            </a>

            <div class="calendar-title">
                <h3>{{ $currentMonthName }} {{ $year }}</h3>
                <span>تقویم رزرو روزانه</span>
            </div>

            <a href="javascript:void(0)" class="calendar-nav" onclick="changeMonth({{ $nextYear }}, {{ $nextMonth }})">
                ›
            </a>
        </div> 

        <div class="calendar-weekdays">
            <div>شنبه</div>
            <div>یکشنبه</div>
            <div>دوشنبه</div>
            <div>سه‌شنبه</div>
            <div>چهارشنبه</div>
            <div>پنجشنبه</div>
            <div>جمعه</div>
        </div>

        <div class="calendar-grid">
            @foreach($calendarDays as $day)
                @if($day === null)
                    <div class="calendar-day empty"></div>
                @else
                    @php
                        $classes = 'calendar-day';

                        if ($day['status'] === 'available') {
                            $classes .= ' available';
                        }

                        if ($day['status'] === 'full') {
                            $classes .= ' full';
                        }

                        if ($day['status'] === 'disabled') {
                            $classes .= ' disabled';
                        }

                        if ($day['is_today']) {
                            $classes .= ' today';
                        }

                        $remainingCapacity = $day['remaining_capacity'] ?? 0;
                        $capacity = $space->capacity ?? 0;
                        $isFull = ($day['status'] === 'full' || $remainingCapacity <= 0);
                    @endphp

                    <div
                        class="{{ $classes }}"
                        data-date="{{ $day['date'] }}"
                        data-jalali="{{ $day['jalali'] }}"
                        data-price="{{ $day['price'] }}"
                        data-status="{{ $day['status'] }}"
                    >
                        <div class="day-number">
                            {{ $day['day'] }}
                        </div>

                        @if($day['status'] !== 'disabled' && $capacity > 0)
                            @if($isFull)
                                <div class="day-capacity-label full-text">تکمیل</div>
                            @else
                                <div class="day-capacity-label available-text">{{ $remainingCapacity }}</div>
                            @endif
                        @endif

                        @if($day['status'] === 'available' && $day['price'] > 0)
                            <div class="day-price">
                                {{ number_format($day['price']) }}
                            </div>
                        @endif

                        @if($day['status'] === 'available')
                            <span class="day-status available">رزرو</span>
                        @elseif($day['status'] === 'full')
                            <span class="day-status full">پر</span>
                        @else
                            <span class="day-status disabled">گذشته</span>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const days = document.querySelectorAll('.calendar-day.available');
    const hiddenDate = document.getElementById('start_date');
    const selectedDate = document.getElementById('selectedDate');
    const selectedPrice = document.getElementById('selectedPrice');

    days.forEach(function(day){
        day.addEventListener('click', function(){
            days.forEach(function(item){
                item.classList.remove('selected');
            });
            this.classList.add('selected');
            
            hiddenDate.value = this.dataset.date;
            if(selectedDate) {
                selectedDate.innerText = this.dataset.jalali;
            }

            const price = this.dataset.price;
            if(selectedPrice) {
                if(price && price > 0){
                    selectedPrice.innerText = Number(price).toLocaleString('fa-IR') + ' تومان';
                }
                else {
                    selectedPrice.innerText = 'رایگان';
                }
            }
        });
    });

    const bookingForm = document.querySelector('form');
    if(bookingForm) {
        bookingForm.addEventListener('submit', function (e) {
            if (!hiddenDate.value) {
                e.preventDefault();
                alert('لطفاً ابتدا یک روز از تقویم را انتخاب کنید.');
                return;
            }

            const bookingType = document.getElementById('booking_type');
            if (bookingType && !bookingType.value) {
                e.preventDefault();
                alert('لطفاً نوع رزرو را انتخاب کنید.');
                return;
            }
        });
    }
});
</script>
@endpush