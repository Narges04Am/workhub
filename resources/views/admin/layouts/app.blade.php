<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>پنل مدیریت | @yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>

    <div class="admin-container">

        @include('admin.layouts.sidebar')

        <div class="main-content">

            {{-- نوار بالای صفحه --}}
            @include('admin.layouts.navbar')

            {{-- محتوای هر صفحه --}}
            <main class="content">
                @yield('content')
            </main>

        </div>

    </div>

    <script>

        const mobileToggle = document.getElementById('mobileToggle');
        const sidebar = document.getElementById('sidebar');

        if (mobileToggle && sidebar) {

            mobileToggle.addEventListener('click', function () {
                sidebar.classList.toggle('open');
            });

        }

        // بستن منو با کلیک بیرون از آن
        document.addEventListener('click', function (e) {

            if (window.innerWidth <= 992 && sidebar && mobileToggle) {

                if (
                    !sidebar.contains(e.target) &&
                    !mobileToggle.contains(e.target)
                ) {
                    sidebar.classList.remove('open');
                }

            }

        });

    </script>

</body>

</html>