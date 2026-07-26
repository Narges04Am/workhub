<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورک‌هاب | فضای کار اشتراکی</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    @include('partials.navbar')

    <header class="hero-header">
        <div class="hero-banner">
            <img src="{{ asset('images/hero-banner.png') }}" alt="فضای کار اشتراکی">
        </div>
    </header>

    <section class="booking-search">
        <div class="search-card">
            <form class="search-form" action="{{ route('home') }}" method="GET" id="searchForm">
                <div class="search-filters">
                    <div class="form-group">
                        <select name="type" id="search-type">
                            <option value="">همه فضاها</option>
                            <option value="desk" {{ request('type') == 'desk' ? 'selected' : '' }}>میز کار</option>
                            <option value="meeting_room" {{ request('type') == 'meeting_room' ? 'selected' : '' }}>اتاق جلسه</option>
                            <option value="private_office" {{ request('type') == 'private_office' ? 'selected' : '' }}>دفتر خصوصی</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <select name="capacity" id="search-capacity">
                            <option value="">همه ظرفیت‌ها</option>
                            @foreach([1, 2, 3, 4, 6, 8, 10, 15, 20] as $cap)
                                <option value="{{ $cap }}" {{ request('capacity') == $cap ? 'selected' : '' }}>{{ $cap }} نفر</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        @php
                            $dateValue = request('date', '');
                            $displayDate = '';
                            if (!empty($dateValue) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateValue)) {
                                try {
                                    $displayDate = jdate($dateValue)->format('Y/m/d');
                                } catch (\Exception $e) {
                                    $displayDate = '';
                                }
                            }
                        @endphp

                        <input type="text" 
                               id="search-date-display" 
                               placeholder=" 📆 انتخاب تاریخ..."
                               value="{{ $displayDate }}"
                               readonly
                               onclick="openCalendar()"
                               style="cursor:pointer; width:100%; padding:8px 12px; border:1px solid #ddd; border-radius:6px; background-color: #fff;">

                        <input type="hidden" name="date" id="search-date-value" value="{{ $dateValue }}">
                    </div>

                    <button class="search-btn" type="submit">
                        جستجو
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="featured-spaces">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">
                    @if(request()->filled('type') && request('type') != '')
                        {{ $typeLabels[request('type')] ?? 'نتایج جستجو' }}
                    @elseif(request()->filled('capacity') && request()->filled('date') && request('date') != '1970-01-01')
                        فضاهای با ظرفیت {{ request('capacity') }} نفر در تاریخ {{ jdate(request('date'))->format('Y/m/d') }}
                    @elseif(request()->filled('capacity'))
                        فضاهای با ظرفیت {{ request('capacity') }} نفر
                    @elseif(request()->filled('date') && request('date') != '1970-01-01')
                        @php
                            $displayDate = request('date');
                            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $displayDate)) {
                                try {
                                    $displayDate = jdate($displayDate)->format('Y/m/d');
                                } catch (\Exception $e) {
                                    $displayDate = request('date');
                                }
                            }
                        @endphp
                        فضاهای موجود در تاریخ {{ $displayDate }}
                    @else
                        بهترین انتخاب‌ها
                    @endif
                </span>
                <h2>
                    @if(request()->filled('type') && request('type') != '')
                        {{ $typeLabels[request('type')] ?? 'فضاهای' }}
                        @if(request()->filled('capacity'))
                            با ظرفیت {{ request('capacity') }} نفر
                        @endif
                        @if(request()->filled('date') && request('date') != '1970-01-01')
                            در تاریخ {{ jdate(request('date'))->format('Y/m/d') }}
                        @endif
                    @elseif(request()->filled('capacity') && request()->filled('date') && request('date') != '1970-01-01')
                        فضاهای با ظرفیت {{ request('capacity') }} نفر در تاریخ {{ jdate(request('date'))->format('Y/m/d') }}
                    @elseif(request()->filled('capacity'))
                        فضاهای با ظرفیت {{ request('capacity') }} نفر
                    @elseif(request()->filled('date') && request('date') != '1970-01-01')
                        @php
                            $displayDate = request('date');
                            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $displayDate)) {
                                try {
                                    $displayDate = jdate($displayDate)->format('Y/m/d');
                                } catch (\Exception $e) {
                                    $displayDate = request('date');
                                }
                            }
                        @endphp
                        فضاهای موجود در تاریخ {{ $displayDate }}
                    @else
                        فضاهای محبوب ورک‌هاب
                    @endif
                </h2>
                <p>
                    @if(isset($featuredSpaces) && $featuredSpaces->count() > 0)
                        {{ $featuredSpaces->count() }} فضا پیدا شد
                    @else
                        مناسب برای فریلنسرها، استارتاپ‌ها و تیم‌های حرفه‌ای
                    @endif
                </p>
            </div>

            <div class="spaces-grid">
                @forelse($featuredSpaces ?? [] as $space)
                    @php
                        $statusClass = 'available';
                        $statusText = 'موجود';
                        
                        $hasActiveBooking = $space->bookings()
                            ->where('status', 'approved')
                            ->where('start_datetime', '<=', now()->addDays(7))
                            ->where('end_datetime', '>=', now())
                            ->exists();
                        
                        if (!$space->is_active){
                            $statusClass = 'maintenance';
                            $statusText = 'غیرفعال';
                        } elseif ($hasActiveBooking) {
                            $statusClass = 'booked';
                            $statusText = 'رزرو شده';
                        }
                        
                        $typeLabel = $typeLabels[$space->type] ?? $space->type;
                        
                        $descriptions = [
                            'desk' => 'میز کاری مناسب برای فریلنسرها و افراد حرفه‌ای با اینترنت پرسرعت',
                            'meeting_room' => 'اتاق مجهز برای جلسات، ارائه‌ها و مصاحبه‌های کاری با امکانات کامل',
                            'private_office' => 'دفتر اختصاصی برای تیم‌ها و استارتاپ‌ها با حریم خصوصی کامل'
                        ];
                        $description = $descriptions[$space->type] ?? $space->description ?? 'فضای کاری حرفه‌ای با امکانات کامل';
                        
                        $priceDisplay = '';
                        $priceUnit = '';
                        if ($space->price_per_hour > 0) {
                            $priceDisplay = number_format($space->price_per_hour) . ' هزار تومان';
                            $priceUnit = 'ساعتی';
                        } elseif ($space->price_per_day > 0) {
                            $priceDisplay = number_format($space->price_per_day) . ' هزار تومان';
                            $priceUnit = 'روزانه';
                        } elseif ($space->price_per_month > 0) {
                            $priceDisplay = number_format($space->price_per_month) . ' هزار تومان';
                            $priceUnit = 'ماهانه';
                        } else {
                            $priceDisplay = 'تماس بگیرید';
                            $priceUnit = '';
                        }
                    @endphp
                    
                    <div class="space-card">
                        <div class="space-image">
                            <img src="{{ $space->image_url }}" alt="{{ $space->name }}">
                            <span class="status {{ $statusClass }}">{{ $statusText }}</span>
                            @if($space->type == 'private_office')
                                <span class="badge vip">ویژه</span>
                            @endif
                        </div>
                        <div class="space-content">
                            <div class="space-header">
                                <h3>{{ $space->name }}</h3>
                                <span class="space-type">{{ $typeLabel }}</span>
                            </div>
                            <p>{{ $description }}</p>
                            <div class="space-info">
                                <span> {{ $space->capacity }} نفر</span>
                            </div>
                            <div class="space-footer">
                                <div class="price-wrapper">
                                    <span class="price">{{ $priceDisplay }}</span>
                                    @if($priceUnit)
                                        <small>/ {{ $priceUnit }}</small>
                                    @endif
                                </div>
                                <a href="{{ route('spaces.show', $space->id) }}" class="book-btn">
                                    @if($statusClass == 'available')
                                        رزرو
                                    @elseif($statusClass == 'booked')
                                        مشاهده
                                    @else
                                        جزئیات
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <span class="empty-icon">🔍</span>
                        <h3>هیچ فضایی یافت نشد</h3>
                        <p>با معیارهای جستجوی شما هیچ فضایی موجود نیست.</p>
                        <a href="{{ route('home') }}" class="btn btn-primary">مشاهده همه فضاها</a>
                    </div>
                @endforelse
            </div>
            
            @if(isset($featuredSpaces) && $featuredSpaces->count() > 0 && !request()->hasAny(['type', 'capacity', 'date']))
                <div class="view-all-wrapper">
                    <a href="{{ route('spaces.index') }}" class="view-all-btn">
                        مشاهده همه فضاها
                        <span>←</span>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <section class="services">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">خدمات ما</span>
                <h2>همه چیز برای یک روز کاری عالی</h2>
                <p>امکاناتی که بهره‌وری شما و تیمتان را افزایش می‌دهد.</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <img src="{{ asset('images/workspace.png') }}" alt="میز اشتراکی">
                    </div>
                    <h3>میز اشتراکی</h3>
                    <p>محیطی آرام، اینترنت پرسرعت و فضای مناسب برای فریلنسرها.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <img src="{{ asset('images/office.png') }}" alt="دفاتر خصوصی">
                    </div>
                    <h3>دفتر خصوصی</h3>
                    <p>دفترهای اختصاصی برای تیم‌ها و استارتاپ‌ها.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <img src="{{ asset('images/meeting-room.png') }}" alt="اتاق جلسه">
                    </div>
                    <h3>اتاق جلسه</h3>
                    <p>اتاق‌های مجهز برای جلسات، ارائه‌ها و مصاحبه‌ها.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <img src="{{ asset('images/drink_13630452.png') }}" alt="کافه">
                    </div>
                    <h3>کافه و استراحت</h3>
                    <p>فضای دوستانه برای استراحت و شبکه‌سازی با دیگر اعضا.</p>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')

    <div id="calendarModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:white; border-radius:16px; max-width:380px; width:90%; padding:20px; position:relative; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            <button onclick="closeCalendar()" style="position:absolute; top:12px; left:15px; background:none; border:none; font-size:20px; cursor:pointer; color:#666;">✕</button>
            
            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px; margin-bottom:15px;">
                <button onclick="changeMonth(-1)" style="background:#f0f0f0; border:none; padding:5px 12px; border-radius:6px; cursor:pointer;">قبلی</button>
                <h3 id="calendarMonthTitle" style="margin:0; font-size:16px; font-weight:bold;"></h3>
                <button onclick="changeMonth(1)" style="background:#f0f0f0; border:none; padding:5px 12px; border-radius:6px; cursor:pointer;">بعدی</button>
            </div>

            <div style="display:grid; grid-template-columns:repeat(7,1fr); gap:5px; text-align:center; font-weight:bold; font-size:12px; color:#888; margin-bottom:8px;">
                <div>ش</div><div>ی</div><div>د</div><div>س</div><div>چ</div><div>پ</div><div>ج</div>
            </div>

            <div id="calendarDaysGrid" style="display:grid; grid-template-columns:repeat(7,1fr); gap:5px; text-align:center;"></div>

            <div style="margin-top:15px; display:flex; gap:10px; justify-content:center;">
                <button onclick="selectToday()" style="background:#2563eb; color:white; border:none; padding:6px 16px; border-radius:6px; cursor:pointer; font-size:13px;">امروز</button>
                <button onclick="clearDate()" style="background:#f0f0f0; color:#666; border:none; padding:6px 16px; border-radius:6px; cursor:pointer; font-size:13px;">پاک کردن</button>
            </div>
        </div>
    </div>

    <script>
        @php
            $nowJalali = jdate();
            $currY = $nowJalali->getYear();
            $currM = $nowJalali->getMonth();
            $currD = $nowJalali->getDay();
        @endphp

        let currentYear = {{ $currY }};
        let currentMonth = {{ $currM }};
        const todayYear = {{ $currY }};
        const todayMonth = {{ $currM }};
        const todayDay = {{ $currD }};

        const monthNames = ["فروردین", "اردیبهشت", "خرداد", "تیر", "مرداد", "شهریور", "مهر", "آبان", "آذر", "دی", "بهمن", "اسفند"];

        function openCalendar() {
            document.getElementById('calendarModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
            renderCalendar();
        }

        function closeCalendar() {
            document.getElementById('calendarModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        function changeMonth(delta) {
            currentMonth += delta;
            if (currentMonth > 12) {
                currentMonth = 1;
                currentYear++;
            } else if (currentMonth < 1) {
                currentMonth = 12;
                currentYear--;
            }
            renderCalendar();
        }

        function jalaliToGregorian(j_y, j_m, j_d) {
            let jy = j_y - 979;
            let jm = j_m - 1;
            let jd = j_d - 1;

            let j_day_no = 365 * jy + parseInt(jy / 33) * 8 + parseInt((jy % 33 + 3) / 4);
            for (let i = 0; i < jm; ++i) {
                j_day_no += (i < 6) ? 31 : 30;
            }
            j_day_no += jd;

            let g_day_no = j_day_no + 79;

            let gy = 1600 + 400 * parseInt(g_day_no / 146097);
            g_day_no = g_day_no % 146097;

            let leap = true;
            if (g_day_no >= 36525) {
                g_day_no--;
                gy += 100 * parseInt(g_day_no / 36524);
                g_day_no = g_day_no % 36524;

                if (g_day_no >= 365) {
                    g_day_no++;
                } else {
                    leap = false;
                }
            }

            gy += 4 * parseInt(g_day_no / 1461);
            g_day_no %= 1461;

            if (g_day_no >= 366) {
                leap = false;
                g_day_no--;
                gy += parseInt(g_day_no / 365);
                g_day_no = g_day_no % 365;
            }

            let i = 0;
            let g_days_in_month = [31, (leap ? 29 : 28), 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
            for (; i < 12 && g_day_no >= g_days_in_month[i]; i++) {
                g_day_no -= g_days_in_month[i];
            }

            let gm = i + 1;
            let gd = g_day_no + 1;

            return `${gy}-${String(gm).padStart(2, '0')}-${String(gd).padStart(2, '0')}`;
        }

        function getFirstDayOfWeek(jy, jm) {
            let gDateStr = jalaliToGregorian(jy, jm, 1);
            let gDate = new Date(gDateStr);
            let day = gDate.getDay(); 
            return (day + 1) % 7;
        }

        function getDaysInMonth(jy, jm) {
            if (jm <= 6) return 31;
            if (jm <= 11) return 30;
            let isLeap = (((((jy - (jy > 0 ? 474 : 473)) % 2820) + 474) + 38) * 682) % 2816 < 682;
            return isLeap ? 30 : 29;
        }

        function renderCalendar() {
            document.getElementById('calendarMonthTitle').innerText = `${monthNames[currentMonth - 1]} ${currentYear}`;
            
            const grid = document.getElementById('calendarDaysGrid');
            grid.innerHTML = '';

            const firstDay = getFirstDayOfWeek(currentYear, currentMonth);
            const daysInMonth = getDaysInMonth(currentYear, currentMonth);

            for (let i = 0; i < firstDay; i++) {
                const emptyCell = document.createElement('div');
                emptyCell.style.aspectRatio = '1';
                grid.appendChild(emptyCell);
            }

            for (let d = 1; d <= daysInMonth; d++) {
                const cell = document.createElement('div');
                cell.innerText = d;
                cell.style.aspectRatio = '1';
                cell.style.display = 'flex';
                cell.style.alignItems = 'center';
                cell.style.justifyContent = 'center';
                cell.style.borderRadius = '6px';
                cell.style.cursor = 'pointer';
                cell.style.fontSize = '13px';
                cell.style.transition = 'all 0.1s';

                const isToday = (currentYear === todayYear && currentMonth === todayMonth && d === todayDay);
                if (isToday) {
                    cell.style.background = '#2563eb';
                    cell.style.color = 'white';
                    cell.style.fontWeight = 'bold';
                } else {
                    cell.style.background = '#f9f9f9';
                    cell.style.color = '#333';
                    cell.style.border = '1px solid #eee';
                }

                cell.onmouseover = () => cell.style.transform = 'scale(1.1)';
                cell.onmouseout = () => cell.style.transform = 'scale(1)';

                cell.onclick = () => {
                    const jalaliFormatted = `${currentYear}/${String(currentMonth).padStart(2, '0')}/${String(d).padStart(2, '0')}`;
                    const gregorianFormatted = jalaliToGregorian(currentYear, currentMonth, d);
                    
                    document.getElementById('search-date-display').value = jalaliFormatted;
                    document.getElementById('search-date-value').value = gregorianFormatted;
                    closeCalendar();
                };

                grid.appendChild(cell);
            }
        }

        function selectToday() {
            currentYear = todayYear;
            currentMonth = todayMonth;
            const jalaliFormatted = `${todayYear}/${String(todayMonth).padStart(2, '0')}/${String(todayDay).padStart(2, '0')}`;
            const gregorianFormatted = jalaliToGregorian(todayYear, todayMonth, todayDay);

            document.getElementById('search-date-display').value = jalaliFormatted;
            document.getElementById('search-date-value').value = gregorianFormatted;
            closeCalendar();
        }

        function clearDate() {
            document.getElementById('search-date-display').value = '';
            document.getElementById('search-date-value').value = '';
            closeCalendar();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('calendarModal');
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeCalendar();
                }
            });
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeCalendar();
            }
        });
    </script>

</body>

</html>