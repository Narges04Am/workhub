<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پرداخت موفق | ورک‌هاب</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .container { max-width: 600px; margin: 0 auto; padding: 60px 20px; }
        .card { background: white; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); padding: 40px; text-align: center; }
        .icon { font-size: 80px; margin-bottom: 20px; }
        h2 { color: #16a34a; font-size: 28px; margin-bottom: 10px; }
        p { color: #475569; font-size: 16px; margin: 10px 0; }
        .booking-id { background: #f1f5f9; padding: 12px; border-radius: 10px; margin: 20px 0; font-size: 18px; }
        .btn { padding: 12px 30px; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: 0.3s; font-size: 16px; text-decoration: none; display: inline-block; }
        .btn-primary { background: #2563eb; color: white; }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(37,99,235,0.3); }
        .btn-outline { background: transparent; border: 2px solid #e2e8f0; color: #475569; margin-right: 10px; }
        .btn-outline:hover { border-color: #2563eb; color: #2563eb; }
        .mt-20 { margin-top: 20px; }
        .gap-10 { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="container">
        <div class="card">
            <div class="icon">✅</div>
            <h2>پرداخت با موفقیت انجام شد</h2>
            <p>رزرو شما با موفقیت ثبت و پرداخت شد.</p>
            
            <div class="booking-id">
                <strong>کد رزرو:</strong> {{ $booking->id }}
            </div>

            <div class="detail-row" style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f1f5f9;">
                <span style="color:#64748b;">فضا:</span>
                <span style="font-weight:600;">{{ $booking->space->name ?? 'نامشخص' }}</span>
            </div>
            <div class="detail-row" style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f1f5f9;">
                <span style="color:#64748b;">مبلغ پرداختی:</span>
                <span style="font-weight:600;">{{ number_format($booking->total_price) }} تومان</span>
            </div>

            <div class="gap-10 mt-20">
                <a href="{{ route('dashboard') }}" class="btn btn-primary">📊 پنل کاربری</a>
                <a href="{{ route('spaces.index') }}" class="btn btn-outline">🏠 صفحه اصلی</a>
            </div>
        </div>
    </div>
</body>
</html>