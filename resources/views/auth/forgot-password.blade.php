<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>بازیابی رمز عبور | ورک‌هاب</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<a href="/" class="floating-home">
    <img src="{{ asset('images/icons8-home.png') }}" alt="خانه" width="35" height="35">
</a>
<body>


    <main class="login-page">

        <div class="login-card">

            <h2>بازیابی رمز عبور</h2>

            <p>
                ایمیل خود را وارد کنید تا لینک بازیابی رمز عبور برای شما ارسال شود.
            </p>

            <x-auth-session-status
                class="mb-4"
                :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}">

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


                <button
                    type="submit"
                    class="login-button">

                    ارسال لینک بازیابی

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