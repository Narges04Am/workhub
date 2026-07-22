<a href="/" class="floating-home">
    <img src="{{ asset('images/icons8-home.png') }}" alt="خانه" width="35" height="35">
</a>
<nav class="navbar">

    <div class="navbar-left">

        <button class="mobile-toggle" id="mobileToggle">
            ☰
        </button>

        <div class="page-title">

            <h3>@yield('title')</h3>

            <small>پنل مدیریت فضای کار اشتراکی</small>

        </div>

    </div>

    <div class="navbar-right">

        <div class="admin-info">

            <span class="admin-name">
                {{ auth()->user()->name }}
            </span>

        </div>

    </div>

</nav>