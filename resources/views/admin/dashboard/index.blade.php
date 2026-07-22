@extends('admin.layouts.app')

@section('title', 'داشبورد')

@section('content')

<div class="dashboard">

    <h1>داشبورد</h1>
    <p>به پنل مدیریت فضای کار اشتراکی خوش آمدید.</p>

    <div class="stats-grid">

        <div class="stat-card">
            <h3>فضاها</h3>
            <span>{{ $spacesCount }}</span>
        </div>

        <div class="stat-card">
            <h3>رزروها</h3>
            <span>{{ $bookingsCount }}</span>
        </div>

        <div class="stat-card">
            <h3>کاربران</h3>
            <span>{{ $usersCount }}</span>
        </div>

        <div class="stat-card">
            <h3>فضاهای فعال</h3>
            <span>{{ $activeSpaces }}</span>
        </div>

    </div>

    <div class="card">
        <h2>آخرین رزروها</h2>
        <p>در این بخش بعداً آخرین رزروهای ثبت‌شده نمایش داده می‌شوند.</p>
    </div>

</div>

@endsection