<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تأیید ایمیل | ورک‌هاب</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<a href="/" class="floating-home">
    <img src="{{ asset('images/icons8-home.png') }}" alt="خانه" width="35" height="35">
</a>
<body>


    <main class="login-page">

    <a href="/" class="logo login-logo">
        <span class="work">ورکـ</span>
        <span class="hub">هابــ</span>
    </a>

        <div class="login-card">

            <h2>تأیید ایمیل</h2>

            <p>
                از ثبت‌نام شما سپاسگزاریم.
                قبل از ادامه، لطفاً روی لینکی که به ایمیل شما ارسال شده است کلیک کنید.
                اگر ایمیلی دریافت نکرده‌اید، می‌توانید دوباره درخواست ارسال لینک بدهید.
            </p>

            @if (session('status') == 'verification-link-sent')

                <div class="success-message">
                    لینک تأیید جدید برای ایمیل شما ارسال شد.
                </div>

            @endif

            <form method="POST" action="{{ route('verification.send') }}">

                @csrf

                <button
                    type="submit"
                    class="login-button">

                    ارسال مجدد لینک تأیید

                </button>

            </form>

            <form
                method="POST"
                action="{{ route('logout') }}"
                style="margin-top:15px;">

                @csrf

                <button
                    type="submit"
                    class="login-button">

                    خروج از حساب

                </button>

            </form>

        </div>

    </main>


</body>

</html>