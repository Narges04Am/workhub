<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ورود | ورک‌هاب</title>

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

        <div class="container">

            <div class="login-card">

                <h2>ورود به حساب کاربری</h2>

                <p>
                    برای ادامه وارد حساب کاربری خود شوید.
                </p>

                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">

                    @csrf

                    <div class="form-group">

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder=" "
                            required
                            autofocus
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
                            autocomplete="current-password">

                        <label for="password">
                            رمز عبور
                        </label>

                        @error('password')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

    
                    <div class="remember">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember">
                                <span class="checkmark"></span>
                                    مرا به خاطر بسپار               
                        </label>
                    </div>
                    @if (Route::has('password.request'))

                        <a
                            href="{{ route('password.request') }}"
                            class="forgot-password">

                            رمز عبور را فراموش کرده‌اید؟

                        </a>

                    @endif


                    <button
                        type="submit"
                        class="login-button">

                        ورود

                    </button>


                    <div class="register-link">

                        <span>
                            حساب کاربری ندارید؟
                        </span>

                        <a href="{{ route('register') }}">
                            ثبت‌نام
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </main>


</body>

</html>