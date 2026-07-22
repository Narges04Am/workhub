@extends('admin.layouts.app')

@section('title', 'ویرایش کاربر')

@section('content')

<div class="page-header">

    <h2>ویرایش کاربر</h2>

    <div class="page-actions">
        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline">
            ← بازگشت
        </a>
    </div>

</div>

<div class="card">

    <form action="{{ route('admin.users.update', $user) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">نام</label>
            <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                value="{{ old('name', $user->name) }}"
                required>
        </div>

        <div class="form-group">
            <label for="email">ایمیل</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                value="{{ old('email', $user->email) }}"
                required>
        </div>

        <div class="form-actions">

            <button type="submit" class="btn btn-primary">
                💾 ذخیره تغییرات
            </button>

            <a href="{{ route('admin.users.index') }}" class="btn btn-outline">
                انصراف
            </a>

        </div>

    </form>

</div>

@endsection