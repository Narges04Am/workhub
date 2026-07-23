<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">

        <a href="{{ route('admin.dashboard') }}" class="logo">

            <span class="work">ورکـ</span>
            <span class="hub">هابــ</span>

        </a>

        <small>پنل مدیریت</small>

    </div>

    <div class="sidebar-menu">

        <p class="menu-label">منوی اصلی</p>

        <ul>

         
            <li>
                <a href="{{ route('admin.dashboard') }}">
                    <span class="icon"><img src="{{ asset('images/icons/dashboard.png') }}" alt="داشبورد" width="20"></span>
                    داشبورد
                </a>
            </li>

            <li>
                <a href="{{ route('admin.spaces.index') }}"
                   class="{{ request()->routeIs('admin.spaces.*') ? 'active' : '' }}">

                    <span class="icon"><img src="{{ asset('images/icons/office.png') }}" alt="فضا" width="20"></span>
                    <span>فضاها</span>

                </a>
            </li>

            <li>
                <a href="{{ route('admin.bookings.index') }}"
                   class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">

                    <span class="icon"><img src="{{ asset('images/icons/booking.png') }}" alt="رزرو" width="20"></span>
                    <span>رزروها</span>

                </a>
            </li>

            <li>
                <a href="{{ route('admin.users.index') }}"
                   class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">

                    <span class="icon"><img src="{{ asset('images/icons/users.png') }}" alt="کاربران" width="20"></span>
                    <span>کاربران</span>

                </a>
            </li>
            
            
            <li>
                <a href="{{ route('admin.contacts.index') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">
                    <span class="icon"><img src="{{ asset('images/icons/message1.png') }}" alt="پیام ها" width="20"></span>
                    <span>پیام ها</span>
    

                    @php
                    $unreadCount = App\Models\Contact::where('is_read', false)->count();
                    @endphp
                    @if($unreadCount > 0)
                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $unreadCount }}</span>
                    @endif
                </a>
            </li>

        </ul>

    </div>

 <div class="sidebar-footer">

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit" class="logout-btn">
            <span class="icon"></span>
            خروج از سیستم
        </button>

    </form>

</div>

</aside>