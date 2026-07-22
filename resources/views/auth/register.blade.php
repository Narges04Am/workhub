<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ثبت‌نام | ورک‌هاب</title>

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

            <h2>ایجاد حساب کاربری</h2>

            <p>
                برای شروع اطلاعات خود را وارد کنید.
            </p>

            <form method="POST" action="{{ route('register') }}">

                @csrf

                <div class="form-group">

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder=" "
                        required
                        autofocus
                        autocomplete="name">

                    <label for="name">
                        نام و نام خانوادگی
                    </label>

                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder=" "
                        required
                        autocomplete="username">

                    <label for="email">
                        ایمیل
                    </label>

                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder=" "
                        required
                        autocomplete="new-password">

                    <label for="password">
                        رمز عبور
                    </label>

                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder=" "
                        required
                        autocomplete="new-password">

                    <label for="password_confirmation">
                        تکرار رمز عبور
                    </label>

                    @error('password_confirmation')
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>

                <button
                    type="submit"
                    class="login-button">

                    ثبت‌نام

                </button>

                <div class="register-link">

                    <span>
                        قبلاً حساب کاربری دارید؟
                    </span>

                    <a href="{{ route('login') }}">
                        ورود
                    </a>

                </div>

            </form>

        </div>

    </main>


</body>

</html>