<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فضاهای کاری | ورک‌هاب</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    @include('partials.navbar')

    <main>
        <div class="spaces-container">

            <div class="filter-wrapper">
                <form action="{{ url('/spaces') }}" method="GET" class="filter-form">

                    <div class="filter-item">
                        <label for="type">نوع فضا</label>
                        <div class="input-icon">
                            <span>🏢</span>
                            <select name="type" id="type">
                                <option value="">همه</option>
                                <option value="desk" {{ request('type') == 'desk' ? 'selected' : '' }}>میز اشتراکی</option>
                                <option value="meeting_room" {{ request('type') == 'meeting_room' ? 'selected' : '' }}>اتاق جلسات</option>
                                <option value="private_office" {{ request('type') == 'private_office' ? 'selected' : '' }}>دفتر خصوصی</option>
                            </select>
                        </div>
                    </div>

                    <div class="filter-item">
                        <label for="status">وضعیت رزرو</label>
                        <div class="input-icon">
                            <span>🔔</span>
                            <select name="status" id="status">
                                <option value="">همه</option>
                                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>در دسترس</option>
                                <option value="booked" {{ request('status') == 'booked' ? 'selected' : '' }}>رزرو شده</option>
                            </select>
                        </div>
                    </div>

                    <div class="filter-item">
                        <label for="date">تاریخ</label>
                        <div class="input-icon">
                            <span>📆</span>
                            <input type="text" name="date" id="date"  value="{{ request('date') ?? '' }}">
                        </div>
                    </div>

                    <div class="filter-actions">
                        <button type="submit">✨ اعمال فیلتر</button>
                        <a href="{{ url('/spaces') }}" class="btn-reset">🔄 حذف فیلترها</a>
                    </div>

                </form>
            </div>

            <div class="spaces-grid">

                @forelse($spaces as $s)

                    <div class="space-card">

                        <div class="space-image-wrapper">
                            <img src="{{ $s->image_url }}" alt="{{ $s->name }}" class="space-image">
                        </div>

                        <div class="space-content">

                            <h2>{{ $s->name }}</h2>

                            <p>
                                <strong>نوع:</strong>
                                @switch($s->type)
                                    @case('desk')          میز اشتراکی @break
                                    @case('meeting_room')  اتاق جلسات @break
                                    @case('private_office') دفتر خصوصی @break
                                    @default               {{ $s->type }}
                                @endswitch
                            </p>

                            <p>
                                <strong>ظرفیت:</strong>
                                {{ $s->capacity }} نفر
                            </p>

                            @if($s->type === 'meeting_room')
                                <p>
                                    <strong>قیمت هر ساعت:</strong>
                                    <span class="price">{{ number_format($s->price_per_hour) }} تومان</span>
                                </p>
                            @elseif($s->type === 'desk')
                                <p>
                                    <strong>قیمت هر روز:</strong>
                                    <span class="price">{{ number_format($s->price_per_day) }} تومان</span>
                                </p>
                                <p>
                                    <strong>قیمت ماهانه:</strong>
                                    <span class="price">{{ number_format($s->price_per_month) }} تومان</span>
                                </p>
                            @elseif($s->type === 'private_office')
                                <p>
                                    <strong>قیمت ماهانه:</strong>
                                    <span class="price">{{ number_format($s->price_per_month) }} تومان</span>
                                </p>
                            @endif

                            <p>
                                <strong>وضعیت:</strong>
                                @if($s->is_active)
                                    <span class="status-indicator status-available">
                                        <span class="dot"></span> فعال
                                    </span>
                                @else
                                    <span class="status-indicator status-booked">
                                        <span class="dot"></span> غیرفعال
                                    </span>
                                @endif
                            </p>

                            <div class="space-footer">
                                <a href="{{ route('spaces.show', $s) }}" class="btn btn-primary">
                                    مشاهده و رزرو
                                </a>
                            </div>

                        </div>
                    </div>

                @empty

                    <div class="empty-state">
                        <div class="empty-icon">🔍</div>
                        <h3>فضایی یافت نشد!</h3>
                        <p>با فیلترهای انتخاب‌شده هیچ فضایی موجود نیست.</p>
                    </div>

                @endforelse

            </div>

        </div>
    </main>

    @include('partials.footer')

    <script>
        document.getElementById('menuBtn')?.addEventListener('click', function() {
            document.querySelector('.nav-links')?.classList.toggle('open');
        });

        const dateInput = document.getElementById('date');
        if (dateInput) {
            dateInput.addEventListener('focus', function() {
                this.type = 'date';
            });
            dateInput.addEventListener('blur', function() {
                if (!this.value) {
                    this.type = 'text';
                    this.placeholder = 'سال/ماه/روز';
                }
            });
        }
    </script>

</body>
</html>