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
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}"
                            placeholder="نام و نام خانوادگی">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}"
                            placeholder="ایمیل">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="شماره موبایل"
                            pattern="[0-9]{11}"
                            maxlength="11">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">مثال: 09123456789</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="رمز عبور جدید"
                            autocomplete="new-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">در صورت تمایل به تغییر رمز عبور، جدید را وارد کنید</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="تکرار رمز عبور جدید"
                            autocomplete="new-password">
                    </div>
                </div>
            </div>

            <hr>

            <div class="form-actions d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    ذخیره تغییرات
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                    انصراف
                </a>
      
            </div>

        </form>
    </div>
</div>

@endsection