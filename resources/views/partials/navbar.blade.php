<nav class="navbar">
    <div class="container">

        <a href="/" class="logo">
            <span class="work">ورکـ</span>
            <span class="hub">هابــ</span>
        </a>

        <ul class="nav-links">
            <li>
                <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
                    خانه
                </a>
            </li>
            <li>
                <a href="/spaces" class="{{ request()->is('spaces') || request()->is('spaces/*') ? 'active' : '' }}">
                    فضاهای کاری
                </a>
            </li>
            <li>
                <a href="/about" class="{{ request()->is('about') ? 'active' : '' }}">
                    درباره ما
                </a>
            </li>
            <li>
                <a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">
                    تماس با ما
                </a>
            </li>
        </ul>

        <div class="nav-actions">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="admin-panel-btn">
                            پنل
                    </a>
                @endif
            @endauth

            @auth

                @if(!request()->routeIs('dashboard'))
               
                        <a href="{{ route('dashboard') }}" class="dashboard-btn">
                             داشبورد
                        </a>

                @endif

                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="logout-btn">
                         خروج
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}" class="login-btn">
                     ورود
                </a>

            @endauth

        </div>



    </div>
</nav>
