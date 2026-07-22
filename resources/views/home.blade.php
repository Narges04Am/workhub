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
                    <!-- فیلتر نوع فضا -->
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
                            <option value="1" {{ request('capacity') == 1 ? 'selected' : '' }}>1 نفر</option>
                            <option value="2" {{ request('capacity') == 2 ? 'selected' : '' }}>2 نفر</option>
                            <option value="3" {{ request('capacity') == 3 ? 'selected' : '' }}>3 نفر</option>
                            <option value="4" {{ request('capacity') == 4 ? 'selected' : '' }}>4 نفر</option>
                            <option value="6" {{ request('capacity') == 6 ? 'selected' : '' }}>6 نفر</option>
                            <option value="8" {{ request('capacity') == 8 ? 'selected' : '' }}>8 نفر</option>
                            <option value="10" {{ request('capacity') == 10 ? 'selected' : '' }}>10 نفر</option>
                            <option value="15" {{ request('capacity') == 15 ? 'selected' : '' }}>15 نفر</option>
                            <option value="20" {{ request('capacity') == 20 ? 'selected' : '' }}>20 نفر</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <!-- <label>📅 تاریخ</label> -->
                        <input type="date" name="date" id="search-date" value="{{ request('date') }}">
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
                    @elseif(request()->filled('capacity') && request()->filled('date'))
                        فضاهای با ظرفیت {{ request('capacity') }} نفر در تاریخ {{ request('date') }}
                    @elseif(request()->filled('capacity'))
                        فضاهای با ظرفیت {{ request('capacity') }} نفر
                    @elseif(request()->filled('date'))
                        فضاهای موجود در تاریخ {{ request('date') }}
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
                        @if(request()->filled('date'))
                            در تاریخ {{ request('date') }}
                        @endif
                    @elseif(request()->filled('capacity') && request()->filled('date'))
                        فضاهای با ظرفیت {{ request('capacity') }} نفر در تاریخ {{ request('date') }}
                    @elseif(request()->filled('capacity'))
                        فضاهای با ظرفیت {{ request('capacity') }} نفر
                    @elseif(request()->filled('date'))
                        فضاهای موجود در تاریخ {{ request('date') }}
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
                        
                        if (!$space->is_active) {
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
                        
                        $features = [];
                        if ($space->type == 'desk') 
                        {
                            $features = ['WiFi', 'برق'];
                        } 
                        elseif ($space->type == 'meeting_room')
                        {
                            $features = ['WiFi', 'نمایشگر', 'ویدئوکنفرانس', 'تخته وایت‌برد'];
                        }
                        elseif ($space->type == 'private_office') 
                        {
                            $features = ['وایفای', 'کافی‌شاپ', 'پارکینگ'];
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
                                <span>👥 {{ $space->capacity }} نفر</span>
                                @foreach($features as $feature)
                                    <span>✅ {{ $feature }}</span>
                                @endforeach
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


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('searchForm');
            
            const typeSelect = document.getElementById('search-type');
            if (typeSelect) {
                typeSelect.addEventListener('change', function() {
                    form.submit();
                });
            }
            
            const capacitySelect = document.getElementById('search-capacity');
            if (capacitySelect) {
                capacitySelect.addEventListener('change', function() {
                    form.submit();
                });
            }
            
        
        });
    </script>

</body>

</html>