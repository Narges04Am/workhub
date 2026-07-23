<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $space->name }} | ورک‌هاب</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f6f8fc;
            color: #1f2937;
            font-family: inherit;
        }

        .space-page {
            max-width: 1250px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .breadcrumb {
            margin-bottom: 35px;
            font-size: 14px;
        }

        .breadcrumb a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .breadcrumb span {
            color: #94a3b8;
            margin: 0 8px;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.25fr .95fr;
            gap: 45px;
            align-items: start;
        }

        .hero-image img {
            width: 100%;
            height: 560px;
            object-fit: cover;
            border-radius: 28px;
            box-shadow: 0 25px 60px rgba(0,0,0,.12);
        }

        .hero-image {
            position: relative;
        }

        .image-badge {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(10px);
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .hero-info {
            display: flex;
            flex-direction: column;
        }

        .badge {
            width: max-content;
            padding: 8px 18px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 999px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero-info h1 {
            font-size: 46px;
            margin-bottom: 15px;
        }

        .rating {
            color: #f59e0b;
            font-size: 18px;
            margin-bottom: 30px;
        }

        .description {
            color: #64748b;
            line-height: 2;
            margin-bottom: 35px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 18px;
            margin-bottom: 20px;
        }

        .info-card {
            background: white;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 8px 20px rgba(0,0,0,.05);
            text-align: center;
            transition: .3s;
            border: 1px solid transparent;
        }

        .info-card:hover {
            transform: translateY(-5px);
            border-color: #2563eb;
        }

        .info-card small {
            display: block;
            color: #64748b;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .info-card .price {
            color: #2563eb;
            font-size: 24px;
            font-weight: bold;
        }

        .info-card .unit {
            font-size: 14px;
            color: #64748b;
        }

        .booking-type-box {
            margin-top: 25px;
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0,0,0,.05);
            width: 100%;
            border: 1px solid #e5e7eb;
            transition: .3s;
        }

        .booking-type-box:hover {
            border-color: #2563eb;
        }

        .booking-type-box h3 {
            margin-bottom: 18px;
            font-size: 18px;
            color: #1f2937;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .booking-type-box h3::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, #e5e7eb, transparent);
        }

        .booking-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            cursor: pointer;
            margin-bottom: 12px;
            transition: .25s;
            position: relative;
        }

        .booking-option:last-child {
            margin-bottom: 0;
        }

        .booking-option:hover {
            border-color: #2563eb;
            background: #eff6ff;
            transform: translateX(-5px);
        }

        .booking-option input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: #2563eb;
            cursor: pointer;
            flex-shrink: 0;
        }

        .booking-option input[type="radio"]:checked + span {
            color: #2563eb;
            font-weight: 700;
        }

        .booking-option input[type="radio"]:checked ~ .booking-check {
            display: flex;
        }

        .booking-option span {
            font-size: 15px;
            color: #1f2937;
            font-weight: 500;
        }

        .booking-check {
            display: none;
            margin-right: auto;
            color: #2563eb;
            font-size: 18px;
        }

        .booking-option input[type="radio"]:checked + span + .booking-check {
            display: flex;
        }

        .booking-option.selected {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .reserve-btn {
            margin-top: 20px;
            width: 100%;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 18px;
            text-align: center;
            border-radius: 16px;
            font-size: 17px;
            font-weight: bold;
            transition: .3s;
            display: block;
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .reserve-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: .5s;
        }

        .reserve-btn:hover::before {
            left: 100%;
        }

        .reserve-btn:hover {
            background: #1d4ed8;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(37,99,235,0.3);
        }

        .reviews-section {
            margin-top: 60px;
            padding-top: 40px;
            border-top: 2px solid #e5e7eb;
        }

        .reviews-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .reviews-header h2 {
            font-size: 28px;
            color: #1f2937;
        }

        .reviews-header .rating-summary {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .rating-big {
            font-size: 42px;
            font-weight: bold;
            color: #1f2937;
        }

        .rating-stars {
            color: #f59e0b;
            font-size: 20px;
        }

        .rating-count {
            color: #64748b;
            font-size: 14px;
        }

        .reviews-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .review-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0,0,0,.05);
            border: 1px solid #e5e7eb;
            transition: .3s;
            position: relative;
        }

        .review-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .review-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .review-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
            font-weight: bold;
            font-size: 18px;
        }

        .review-name {
            font-weight: 600;
            color: #1f2937;
        }

        .review-date {
            font-size: 13px;
            color: #94a3b8;
        }

        .review-stars {
            color: #f59e0b;
            font-size: 14px;
        }

        .review-text {
            color: #64748b;
            line-height: 1.8;
            margin-top: 10px;
        }

        .review-booking-badge {
            display: inline-block;
            background: #dbeafe;
            color: #2563eb;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            margin-top: 12px;
        }

        .delete-review-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 6px 16px;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            transition: .3s;
            margin-top: 12px;
        }

        .delete-review-btn:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        }

        .add-review {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0,0,0,.05);
            border: 1px solid #e5e7eb;
            margin-top: 30px;
            transition: 0.3s;
        }

        .add-review:hover {
            border-color: #2563eb;
        }

        .add-review h3 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        .add-review textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
            font-size: 15px;
            transition: .3s;
        }

        .add-review textarea:focus {
            outline: none;
            border-color: #2563eb;
        }

        .star-rating-wrapper {
            margin: 15px 0;
            text-align: right;
        }

        .rating-label {
            font-size: 16px;
            color: #1f2937;
            margin-bottom: 8px;
            display: block;
            text-align: right;
        }

        .star-rating {
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 4px;
            justify-content: flex-start;
            direction: ltr;
            flex-direction: row-reverse;
            margin-right:977px;

        }

        .star-rating [type="radio"] {
            appearance: none;
            display: none;
        }

        .star-rating label {
            font-size: 2.2em;
            transition: 0.3s;
            color: #d1d5db;
            cursor: pointer;
            line-height: 1;
        }

        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #faec1b;
            transform: scale(1.2);
            text-shadow: 0 0 10px #ffee58;
        }

        .star-rating input[type="radio"]:checked ~ label {
            color: #faec1b;
            text-shadow: 0 0 10px #ffee58;
        }

        .submit-review-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px 35px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
            margin-top: 10px;
            width: 100%;
        }

        .submit-review-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37,99,235,0.3);
        }

        .submit-review-btn:disabled {
            background: #94a3b8;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .login-to-review {
            background: #fef3c7;
            padding: 15px;
            border-radius: 12px;
            color: #92400e;
            text-align: center;
            margin-top: 20px;
        }

        .login-to-review a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }

        .error-message {
            color: #dc2626;
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }

        @media(max-width:950px) {
            .hero {
                grid-template-columns: 1fr;
            }
            .hero-image img {
                height: 360px;
            }
            .reviews-grid {
                grid-template-columns: 1fr;
            }
            .reviews-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .star-rating label {
                font-size: 1.8em;
            }
       }
        .reviews-header {
        margin-bottom: 20px;
        }
        .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        }
        .title-icon {
            width: 30px;
            height: 30px;
            display: inline-block;
        }
    </style>
</head>

<body>
    @include('partials.navbar')

    <div class="space-page">
        <div class="breadcrumb">
            <a href="/">خانه</a>
            <span>/</span>
            <a href="{{ route('spaces.index') }}">فضاهای کاری</a>
            <span>/</span>
            <strong>{{ $space->name }}</strong>
        </div>

        <div class="hero">
            <div class="hero-image">
                @if($space->image)
                    @if(\Illuminate\Support\Str::startsWith($space->image,['http://','https://']))
                        <img src="{{ $space->image }}" alt="{{ $space->name }}">
                    @else
                        <img src="{{ asset('storage/'.$space->image) }}" alt="{{ $space->name }}">
                    @endif
                @else
                    <img src="{{ asset('images/no-image.png') }}" alt="No Image">
                @endif
            
            </div>

            <div class="hero-info">
                <span class="badge">{{ $space->type ?? 'فضای کاری' }}</span>
                <h1>{{ $space->name }}</h1>
                <div class="rating">
                    @if(isset($averageRating) && $averageRating > 0)
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($averageRating)) ⭐ @else ☆ @endif
                        @endfor
                        <span style="color:#64748b;font-size:15px;">
                            ({{ $reviewsCount ?? 0 }} نظر)
                        </span>
                    @else
                        <span style="color:#64748b;font-size:15px;">☆☆☆☆☆ (هنوز نظری ثبت نشده)</span>
                    @endif
                </div>
                <p class="description">
                    {{ $space->description ?? 'این فضای کاری با طراحی مدرن و امکانات کامل، محیطی آرام و حرفه‌ای برای جلسات، دورکاری، استارتاپ‌ها و تیم‌های کوچک فراهم می‌کند.' }}
                </p>

                <div class="info-grid">
                    <div class="info-card">
                        <small> ظرفیت</small>
                        <div class="price">{{ $space->capacity }}</div>
                        <span class="unit">نفر</span>
                    </div>

                    @if($space->price_per_hour && $space->price_per_hour > 0)
                        <div class="info-card">
                            <small> قیمت ساعتی</small>
                            <div>
                                <span class="price">{{ number_format($space->price_per_hour) }}</span>
                                <span class="unit">تومان</span>
                            </div>
                        </div>
                    @endif

                    @if($space->price_per_day && $space->price_per_day > 0)
                        <div class="info-card">
                            <small> قیمت روزانه</small>
                            <div>
                                <span class="price">{{ number_format($space->price_per_day) }}</span>
                                <span class="unit">تومان</span>
                            </div>
                        </div>
                    @endif

                    @if($space->price_per_month && $space->price_per_month > 0)
                        <div class="info-card">
                            <small> قیمت ماهانه</small>
                            <div>
                                <span class="price">{{ number_format($space->price_per_month) }}</span>
                                <span class="unit">تومان</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="booking-type-box">
                    <h3>📅 نوع رزرو</h3>
                    @forelse($space->bookingTypes() as $value => $label)
                        <label class="booking-option" onclick="selectBooking(this)">
                            <input type="radio" name="booking_type" value="{{ $value }}" {{ $loop->first ? 'checked' : '' }}>
                            <span>{{ $label }}</span>
                            <span class="booking-check">✓</span>
                        </label>
                    @empty
                        <p style="color:#94a3b8;text-align:center;padding:10px 0;">
                            ⚠️ هیچ نوع رزروی برای این فضا تعریف نشده است.
                        </p>
                    @endforelse
                </div>

                <a href="{{ route('spaces.book', $space) }}" class="reserve-btn" id="reserveBtn">
                    رزرو این فضا
                </a>
            </div>
        </div>

        <div class="reviews-section">
          <div class="reviews-header">
                <h2 class="section-title">
                    <img src="{{ asset('images/icons/comment.png') }}" alt="نظرات" class="title-icon">
                            نظرات کاربران
                </h2>
            </div>

            <div class="reviews-grid">
                @forelse($reviews ?? [] as $review)
                    <div class="review-card">
                        <div class="review-header">
                            <div class="review-user">
                                <div class="review-avatar">
                                    {{ mb_substr($review->user->name ?? 'کاربر', 0, 1) }}
                                </div>
                                <div>
                                    <div class="review-name">{{ $review->user->name ?? 'کاربر ناشناس' }}</div>
                                    <div class="review-date">{{ $review->created_at->format('Y/m/d') }}</div>
                                </div>
                            </div>
                            <div class="review-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating) ⭐ @else ☆ @endif
                                @endfor
                            </div>
                        </div>
                        <div class="review-text">{{ $review->comment }}</div>
                        <span class="review-booking-badge">✓ رزرو شده</span>
                        
                        @auth
                            @if(auth()->id() === $review->user_id || auth()->user()->isAdmin())
                                <form action="{{ route('reviews.destroy', $review) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-review-btn" onclick="return confirm('آیا مطمئن هستید؟')">
                                         حذف نظر
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                @empty
                    <div class="review-card" style="grid-column:1/-1;text-align:center;padding:40px;color:#94a3b8;">
                        <p>😊 هنوز نظری برای این فضا ثبت نشده است.</p>
                        <p style="font-size:14px;margin-top:8px;">اولین نفری باشید که نظر می‌دهید!</p>
                    </div>
                @endforelse
            </div>

            @auth
                @if(auth()->user()->hasBooked($space))
                    <div class="add-review">
                        <h3>✍️ نظر خود را بنویسید</h3>
                        <form action="{{ route('reviews.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="space_id" value="{{ $space->id }}">

                            <div class="star-rating-wrapper">
                                <span class="rating-label">⭐ امتیاز شما:</span>
                                <span class="star-rating" id="starRating">
                                    <input type="radio" name="rating" id="rate-5" value="5">
                                    <label for="rate-5" style="--i:5">★</label>
                                    
                                    <input type="radio" name="rating" id="rate-4" value="4">
                                    <label for="rate-4" style="--i:4">★</label>
                                    
                                    <input type="radio" name="rating" id="rate-3" value="3">
                                    <label for="rate-3" style="--i:3">★</label>
                                    
                                    <input type="radio" name="rating" id="rate-2" value="2">
                                    <label for="rate-2" style="--i:2">★</label>
                                    
                                    <input type="radio" name="rating" id="rate-1" value="1">
                                    <label for="rate-1" style="--i:1">★</label>
                                </span>
                            </div>

                            <textarea
                                name="comment"
                                placeholder="تجربه خود را از این فضا بنویسید..."
                                required
                            >{{ old('comment') }}</textarea>

                            @error('comment')
                                <span class="error-message">{{ $message }}</span>
                            @enderror

                            <button type="submit" class="submit-review-btn">
                                 ارسال نظر
                            </button>
                        </form>
                    </div>
                @else
                    <div class="login-to-review">
                        ℹ️ برای ثبت نظر باید این فضا را رزرو کرده باشید.
                        <br>
                        <a href="{{ route('spaces.book', $space) }}">همین حالا رزرو کنید</a>
                    </div>
                @endif
            @else
                <div class="login-to-review">
                    🔒 برای ثبت نظر ابتدا 
                    <a href="{{ route('login') }}">وارد حساب کاربری</a> 
                    خود شوید.
                </div>
            @endauth
        </div>
    </div>

    @include('partials.footer')

    <script>
        function selectBooking(label) {
            const radio = label.querySelector('input[type="radio"]');
            radio.checked = true;
            document.querySelectorAll('.booking-option').forEach(opt => opt.classList.remove('selected'));
            label.classList.add('selected');
            updateReserveLink();
        }

        function updateReserveLink() {
            const reserveBtn = document.getElementById('reserveBtn');
            const selected = document.querySelector('input[name="booking_type"]:checked');
            if (selected && reserveBtn) {
                reserveBtn.href = "{{ route('spaces.book', $space) }}" + "?type=" + selected.value;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const firstOption = document.querySelector('.booking-option');
            if (firstOption) {
                firstOption.classList.add('selected');
            }
            updateReserveLink();

            const oldRating = "{{ old('rating') }}";
            if (oldRating) {
                const radio = document.getElementById('rate-' + oldRating);
                if (radio) {
                    radio.checked = true;
                }
            }
        });
    </script>
</body>
</html>