<div class="calendar-card">

    <div class="calendar-header">
        <a href="{{ route('spaces.book', [
            'space' => $space->id,
            'year' => $year - 1,
        ]) }}" class="calendar-nav">
            ‹
        </a>

        <div class="calendar-title">
            <h3>{{ $year }}</h3>
            <span>تقویم سالانه</span>
        </div>

        <a href="{{ route('spaces.book', [
            'space' => $space->id,
            'year' => $year + 1,
        ]) }}" class="calendar-nav">
            ›
        </a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">

        @foreach($months as $month)

            @php
                $monthStatus = $month['status'] ?? 'available';
                $monthName = $month['name'] ?? '';
                $monthNumber = $month['month'] ?? 0;
                $daysCount = $month['days'] ?? 30;
                $price = $month['price'] ?? $space->price_per_month ?? 0;
                
                $startDate = $month['start_date'] ?? '';
                $endDate = $month['end_date'] ?? '';
                
                $bgStyle = 'white';
                $borderStyle = '#e5e7eb';
                if ($monthStatus === 'full') {
                    $bgStyle = '#fee2e2';
                    $borderStyle = '#fca5a5';
                }
            @endphp

            <div
                class="month-card"
                data-month="{{ $monthNumber }}"
                data-year="{{ $year }}"
                data-price="{{ $price }}"
                data-start-date="{{ $startDate }}"
                data-end-date="{{ $endDate }}"
                onclick="if('{{ $monthStatus }}' === 'available'){ selectMonth(this); }"
                style="
                    background: {{ $bgStyle }};
                    border-radius: 16px;
                    padding: 20px 15px;
                    text-align: center;
                    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
                    border: 2px solid {{ $borderStyle }};
                    cursor: {{ $monthStatus === 'available' ? 'pointer' : 'not-allowed' }};
                    transition: all 0.3s ease;
                    opacity: {{ $monthStatus === 'disabled' ? '0.4' : '1' }};
                "
                onmouseover="if(this.style.cursor !== 'not-allowed'){this.style.background='#eff6ff'; this.style.borderColor='#2563eb'; this.style.transform='translateY(-5px)';}"
                onmouseout="if(this.style.cursor !== 'not-allowed'){this.style.background='{{ $bgStyle }}'; this.style.borderColor='{{ $borderStyle }}'; this.style.transform='translateY(0)';}"
            >

                <div style="font-size: 28px; margin-bottom: 8px;">
                    @switch($monthNumber)
                        @case(1)  🌸 @break
                        @case(2)  🌸 @break
                        @case(3)  🌸 @break
                        @case(4)  ☀️ @break
                        @case(5)  ☀️ @break
                        @case(6)  ☀️ @break
                        @case(7)  🍂 @break
                        @case(8)  🍂 @break
                        @case(9)  🍂 @break
                        @case(10) ❄️ @break
                        @case(11) ❄️ @break
                        @case(12) ❄️ @break
                        @default 📅
                    @endswitch
                </div>

                <div style="font-weight: 700; font-size: 18px; color: #1f2937;">{{ $monthName }}</div>
                <div style="font-size: 13px; color: #94a3b8; margin-top: 4px;">{{ $daysCount }} روز</div>

                @if($price > 0)
                    <div style="font-size: 16px; color: #2563eb; font-weight: 600; margin-top: 8px;">
                        {{ number_format($price) }}
                        <small style="font-size: 11px; color: #94a3b8;">تومان</small>
                    </div>
                @endif

                @if($monthStatus === 'available')
                    <span style="display: inline-block; background: #dbeafe; color: #2563eb; font-size: 11px; padding: 3px 12px; border-radius: 999px; margin-top: 8px;">قابل رزرو</span>
                @elseif($monthStatus === 'full')
                    <span style="display: inline-block; background: #dc2626; color: #ffffff; font-size: 11px; padding: 3px 12px; border-radius: 999px; margin-top: 8px; font-weight: bold;">تکمیل ظرفیت</span>
                @else
                    <span style="display: inline-block; background: #f1f5f9; color: #94a3b8; font-size: 11px; padding: 3px 12px; border-radius: 999px; margin-top: 8px;">گذشته / غیرفعال</span>
                @endif

            </div>

        @endforeach

    </div>

</div>