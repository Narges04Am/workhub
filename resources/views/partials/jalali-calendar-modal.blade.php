@php
    $nowJalali = jdate();
    $currY = $nowJalali->getYear();
    $currM = $nowJalali->getMonth();
    $currD = $nowJalali->getDay();
@endphp

<!-- Modal Structure -->
<div id="calendarModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:16px; max-width:380px; width:90%; padding:20px; position:relative; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
        <button type="button" onclick="closeCalendar()" style="position:absolute; top:12px; left:15px; background:none; border:none; font-size:20px; cursor:pointer; color:#666;">✕</button>
        
        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px; margin-bottom:15px;">
            <button type="button" onclick="changeMonth(-1)" style="background:#f0f0f0; border:none; padding:5px 12px; border-radius:6px; cursor:pointer; font-family:inherit;">قبلی</button>
            <h3 id="calendarMonthTitle" style="margin:0; font-size:16px; font-weight:bold;"></h3>
            <button type="button" onclick="changeMonth(1)" style="background:#f0f0f0; border:none; padding:5px 12px; border-radius:6px; cursor:pointer; font-family:inherit;">بعدی</button>
        </div>

        <div style="display:grid; grid-template-columns:repeat(7,1fr); gap:5px; text-align:center; font-weight:bold; font-size:12px; color:#888; margin-bottom:8px;">
            <div>ش</div><div>ی</div><div>د</div><div>س</div><div>چ</div><div>پ</div><div>ج</div>
        </div>

        <div id="calendarDaysGrid" style="display:grid; grid-template-columns:repeat(7,1fr); gap:5px; text-align:center;"></div>

        <div style="margin-top:15px; display:flex; gap:10px; justify-content:center;">
            <button type="button" onclick="selectToday()" style="background:#2563eb; color:white; border:none; padding:6px 16px; border-radius:6px; cursor:pointer; font-size:13px; font-family:inherit;">امروز</button>
            <button type="button" onclick="clearDate()" style="background:#f0f0f0; color:#666; border:none; padding:6px 16px; border-radius:6px; cursor:pointer; font-size:13px; font-family:inherit;">پاک کردن</button>
        </div>
    </div>
</div>

<script>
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
                
                const displayInput = document.getElementById('search-date-display');
                const valueInput = document.getElementById('search-date-value');

                if (displayInput) displayInput.value = jalaliFormatted;
                if (valueInput) valueInput.value = gregorianFormatted;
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

        const displayInput = document.getElementById('search-date-display');
        const valueInput = document.getElementById('search-date-value');

        if (displayInput) displayInput.value = jalaliFormatted;
        if (valueInput) valueInput.value = gregorianFormatted;
        closeCalendar();
    }

    function clearDate() {
        const displayInput = document.getElementById('search-date-display');
        const valueInput = document.getElementById('search-date-value');

        if (displayInput) displayInput.value = '';
        if (valueInput) valueInput.value = '';
        closeCalendar();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('calendarModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) closeCalendar();
            });
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeCalendar();
    });
</script>