<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password --><!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تأیید رمز عبور | ورک‌هاب</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<a href="/" class="floating-home">
    <img src="{{ asset('images/icons8-home.png') }}" alt="خانه" width="35" height="35">
</a>
<body>


    <main class="login-page">

        <div class="login-card">

            <h2>تأیید رمز عبور</h2>

            <p>
                برای ادامه، لطفاً رمز عبور خود را دوباره وارد کنید.
            </p>

            <form method="POST" action="{{ route('password.confirm') }}">

                @csrf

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

                <button
                    type="submit"
                    class="login-button">

                    تأیید

                </button>

            </form>

        </div>

    </main>


</body>

</html>
        <div>
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
