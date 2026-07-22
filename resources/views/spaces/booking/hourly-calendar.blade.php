@if(empty($weeklyData) || empty($weeklyData['weekDays']))
    <div class="alert alert-warning text-center">اطلاعات تقویم در دسترس نیست.</div>
@else

<div style="background:#fff; border-radius:16px; padding:20px; box-shadow:0 2px 12px rgba(0,0,0,0.06); margin-top:20px;">
    
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <button type="button" onclick="loadWeek('{{ $weeklyData['previousWeek'] ?? '' }}', 'hourly')" style="background:none; border:1px solid #ddd; border-radius:50%; width:40px; height:40px; font-size:20px; cursor:pointer; transition:0.3s;" onmouseover="this.style.background='#2563eb'; this.style.color='white'; this.style.borderColor='#2563eb';" onmouseout="this.style.background='none'; this.style.color='black'; this.style.borderColor='#ddd';">‹</button>
        
        <div style="text-align:center;">
            <h4 style="margin:0; font-size:18px; color:#1f2937;">انتخاب تاریخ و ساعت</h4>
            <small style="color:#999;">
                {{ $weeklyData['weekDays'][0]['jalali'] ?? '' }} 
                تا 
                {{ $weeklyData['weekDays'][6]['jalali'] ?? '' }}
            </small>
        </div>
        
        <button type="button" onclick="loadWeek('{{ $weeklyData['nextWeek'] ?? '' }}', 'hourly')" style="background:none; border:1px solid #ddd; border-radius:50%; width:40px; height:40px; font-size:20px; cursor:pointer; transition:0.3s;" onmouseover="this.style.background='#2563eb'; this.style.color='white'; this.style.borderColor='#2563eb';" onmouseout="this.style.background='none'; this.style.color='black'; this.style.borderColor='#ddd';">›</button>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:separate; border-spacing:6px; font-size:13px; min-width:650px;">
            <thead>
                <tr>
                    <th style="padding:10px 8px; background:#f8f9fa; text-align:center; font-weight:700; color:#475569; border-radius:10px; font-size:14px;">ساعت</th>
                    @foreach($weeklyData['weekDays'] as $day)
                        <th style="padding:10px 8px; background:{{ $day['is_today'] ? '#e8f0fe' : '#f8f9fa' }}; text-align:center; min-width:80px; border-radius:10px;">
                            <div style="font-weight:700; color:#1f2937; font-size:15px;">{{ $day['day_name'] }}</div>
                            <div style="font-size:12px; color:#6b7280; margin-top:2px;">{{ $day['jalali'] }}</div>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php 
                    $startHour = $weeklyData['startHour'] ?? 8; 
                    $endHour = $weeklyData['endHour'] ?? 22; 
                @endphp
                @for($h = $startHour; $h < $endHour; $h++)
                    <tr>
                        <td style="padding:10px 8px; text-align:center; font-weight:600; background:#fafafa; color:#475569; border-radius:10px; font-size:13px;">{{ sprintf('%02d:00', $h) }}</td>
                        @foreach($weeklyData['weekDays'] as $dayIndex => $day)
                            @php
                                $slot = $day['slots'][$h - $startHour] ?? null;
                                $isAvailable = $slot && $slot['status'] === 'available' && !($slot['disabled'] ?? false);
                                $isBooked = $slot && $slot['status'] === 'booked';
                                $date = $day['date'] ?? '';
                                $slotTime = $slot['time'] ?? '';
                                $price = $slot['price'] ?? 0;
                                
                                $bgColor = $isAvailable ? '#ffffff' : ($isBooked ? '#fef2f2' : '#f8fafc');
                                $borderColor = $isAvailable ? '#93c5fd' : ($isBooked ? '#fca5a5' : '#e5e7eb');
                                $textColor = $isAvailable ? '#1f2937' : ($isBooked ? '#b91c1c' : '#9ca3af');
                                $cursor = $isAvailable ? 'pointer' : 'not-allowed';
                            @endphp
                            <td 
                                style="padding:14px 8px; text-align:center; background:{{ $bgColor }}; color:{{ $textColor }}; cursor:{{ $cursor }}; border-radius:12px; border:2.5px solid {{ $borderColor }}; transition:all 0.2s ease; font-size:13px; min-height:50px;"
                                data-date="{{ $date }}"
                                data-time="{{ $slotTime }}"
                                data-hour="{{ $h }}"
                                data-day-index="{{ $dayIndex }}"
                                data-price="{{ $price }}"
                                data-status="{{ $slot['status'] ?? 'disabled' }}"
                                data-available="{{ $isAvailable ? 'true' : 'false' }}"
                                onclick="selectHour(this)"
                            >
                                @if($isAvailable)
                                    <span style="font-size:13px; font-weight:500; color:#374151;">آزاد</span>
                                @elseif($isBooked)
                                    <span style="font-size:13px; font-weight:500; color:#b91c1c;">رزرو</span>
                                @else
                                    <span style="font-size:13px; font-weight:500; color:#9ca3af;">—</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>

    <div style="margin-top:24px; padding:16px 20px; background:#fafafa; border-radius:12px; border:1px solid #f1f3f4; display:flex; flex-wrap:wrap; gap:20px 40px; justify-content:center;">
        <div style="text-align:center;">
            <div style="font-size:12px; color:#9ca3af; font-weight:500;">📆 تاریخ</div>
            <div style="font-size:16px; font-weight:700; color:#1f2937; margin-top:2px;" id="selectedDateDisplay">انتخاب نشده</div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:12px; color:#9ca3af; font-weight:500;">⏰ شروع</div>
            <div style="font-size:16px; font-weight:700; color:#2563eb; margin-top:2px;" id="selectedStartTimeDisplay">—</div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:12px; color:#9ca3af; font-weight:500;">⏰ پایان</div>
            <div style="font-size:16px; font-weight:700; color:#2563eb; margin-top:2px;" id="selectedEndTimeDisplay">—</div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:12px; color:#9ca3af; font-weight:500;">💰 قیمت</div>
            <div style="font-size:20px; font-weight:700; color:#2563eb; margin-top:2px;" id="selectedPriceDisplay">۰ تومان</div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedCell = null;

    window.selectHour = function(el) {
        if (el.dataset.available !== 'true') {
            console.warn('این سلول قابل انتخاب نیست');
            return;
        }

        if (selectedCell === el) {
            deselectCell(el);
            selectedCell = null;
            return;
        }

        if (selectedCell !== null) {
            deselectCell(selectedCell);
        }

        selectedCell = el;
        
        el.style.background = '#2563eb';
        el.style.color = 'white';
        el.style.borderColor = '#2563eb';
        
        const span = el.querySelector('span');
        if (span) {
            span.style.color = 'white';
        }
        
        const date = el.dataset.date;
        const startTime = el.dataset.time;
        const hour = parseInt(el.dataset.hour);
        const endHour = hour + 1;
        const endTime = String(endHour).padStart(2, '0') + ':00';
        const price = parseInt(el.dataset.price) || 0;
        const dayIndex = parseInt(el.dataset.dayIndex);

        const startDateInput = document.getElementById('start_date');
        const startTimeInput = document.getElementById('start_time');
        const endTimeInput = document.getElementById('end_time');
        
        if (startDateInput) {
            startDateInput.value = date;
        }
        
        if (startTimeInput) {
            startTimeInput.value = startTime;
        }
        
        if (endTimeInput) {
            endTimeInput.value = endTime;
        }

        const selectedDateDisplay = document.getElementById('selectedDateDisplay');
        const selectedStartDisplay = document.getElementById('selectedStartTimeDisplay');
        const selectedEndDisplay = document.getElementById('selectedEndTimeDisplay');
        const selectedPriceDisplay = document.getElementById('selectedPriceDisplay');

        const dayHeaders = document.querySelectorAll('thead th');
        const jalaliDate = dayHeaders[dayIndex + 1]?.querySelector('div:last-child')?.innerText || date;
        
        if (selectedDateDisplay) selectedDateDisplay.innerText = jalaliDate;
        if (selectedStartDisplay) selectedStartDisplay.innerText = startTime;
        if (selectedEndDisplay) selectedEndDisplay.innerText = endTime;
        if (selectedPriceDisplay) selectedPriceDisplay.innerText = price.toLocaleString('fa-IR') + ' تومان';

        const selectedDateEl = document.getElementById('selectedDate');
        const selectedPriceEl = document.getElementById('selectedPrice');
        if (selectedDateEl) {
            selectedDateEl.innerText = jalaliDate;
        }
        if (selectedPriceEl) {
            selectedPriceEl.innerText = price.toLocaleString('fa-IR') + ' تومان';
        }
    };

    function deselectCell(el) {
        const isAvailable = el.dataset.available === 'true';
        const isBooked = el.dataset.status === 'booked';
        
        el.style.background = isAvailable ? '#ffffff' : (isBooked ? '#fef2f2' : '#f8fafc');
        el.style.color = isAvailable ? '#1f2937' : (isBooked ? '#b91c1c' : '#9ca3af');
        el.style.borderColor = isAvailable ? '#93c5fd' : (isBooked ? '#fca5a5' : '#e5e7eb');
        
        const span = el.querySelector('span');
        if (span) {
            span.style.color = isAvailable ? '#374151' : (isBooked ? '#b91c1c' : '#9ca3af');
        }
        
        const startDateInput = document.getElementById('start_date');
        const startTimeInput = document.getElementById('start_time');
        const endTimeInput = document.getElementById('end_time');
        if (startDateInput) startDateInput.value = '';
        if (startTimeInput) startTimeInput.value = '';
        if (endTimeInput) endTimeInput.value = '';
        
        const selectedDateDisplay = document.getElementById('selectedDateDisplay');
        const selectedStartDisplay = document.getElementById('selectedStartTimeDisplay');
        const selectedEndDisplay = document.getElementById('selectedEndTimeDisplay');
        const selectedPriceDisplay = document.getElementById('selectedPriceDisplay');
        if (selectedDateDisplay) selectedDateDisplay.innerText = 'انتخاب نشده';
        if (selectedStartDisplay) selectedStartDisplay.innerText = '—';
        if (selectedEndDisplay) selectedEndDisplay.innerText = '—';
        if (selectedPriceDisplay) selectedPriceDisplay.innerText = '۰ تومان';
        
        const selectedDateEl = document.getElementById('selectedDate');
        const selectedPriceEl = document.getElementById('selectedPrice');
        if (selectedDateEl) selectedDateEl.innerText = 'انتخاب نشده';
        if (selectedPriceEl) selectedPriceEl.innerText = '-';
    }

    window.loadWeek = function(date, type) {
        if (!date) return;
        
        if (!type) {
            type = 'hourly';
        }
        
        if (selectedCell !== null) {
            deselectCell(selectedCell);
            selectedCell = null;
        }
        
        const startDateInput = document.getElementById('start_date');
        const startTimeInput = document.getElementById('start_time');
        const endTimeInput = document.getElementById('end_time');
        if (startDateInput) startDateInput.value = '';
        if (startTimeInput) startTimeInput.value = '';
        if (endTimeInput) endTimeInput.value = '';
        
        const selectedDateEl = document.getElementById('selectedDate');
        const selectedPriceEl = document.getElementById('selectedPrice');
        if (selectedDateEl) selectedDateEl.innerText = 'انتخاب نشده';
        if (selectedPriceEl) selectedPriceEl.innerText = '-';
        
        window.location.href = window.location.pathname + '?week=' + date + '&type=' + type;
    };
});
</script>

@endif