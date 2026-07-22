<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تغییر رمز عبور | ورک‌هاب</title>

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

            <h2>تغییر رمز عبور</h2>

            <p>
                رمز عبور جدید خود را وارد کنید.
            </p>

            <form method="POST" action="{{ route('password.store') }}">

                @csrf

                <input
                    type="hidden"
                    name="token"
                    value="{{ $request->route('token') }}">

                <div class="form-group">

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $request->email) }}"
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
                        autocomplete="new-password">

                    <label for="password">
                        رمز عبور جدید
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

                    تغییر رمز عبور

                </button>


                <div class="register-link">

                    <span>
                        رمز عبور خود را به خاطر آوردید؟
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