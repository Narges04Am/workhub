<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لغو پرداخت | ورک‌هاب</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .container { max-width: 600px; margin: 0 auto; padding: 60px 20px; }
        .card { background: white; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); padding: 40px; text-align: center; }
        .icon { font-size: 80px; margin-bottom: 20px; }
        h2 { color: #dc2626; font-size: 28px; margin-bottom: 10px; }
        p { color: #475569; font-size: 16px; margin: 10px 0; }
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
            <div class="icon">⚠️</div>
            <h2>پرداخت لغو شد</h2>
            <p>شما پرداخت را لغو کردید. در صورت نیاز می‌توانید دوباره تلاش کنید.</p>
            
            <div class="gap-10 mt-20">
                <a href="{{ route('spaces.book', $booking->space) }}" class="btn btn-primary">🔄 تلاش مجدد</a>
                <a href="{{ route('spaces.index') }}" class="btn btn-outline">🏠 صفحه اصلی</a>
            </div>
        </div>
    </div>
</body>
</html>