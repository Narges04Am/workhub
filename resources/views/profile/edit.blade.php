<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پروفایل</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        .avatar-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }
        .avatar-text {
            font-size: 24px;
            font-weight: 600;
            color: #fff;
            text-transform: uppercase;
        }
        .card {
            border-radius: 10px;
        }
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 4px;
        }
        .form-control {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 14px;
            transition: 0.2s;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
        }
        .btn-primary {
            background: #2563eb;
            border: none;
            border-radius: 8px;
            padding: 9px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            transition: 0.2s;
        }
        .btn-primary:hover {
            background: #1d4ed8;
        }
        .btn-outline-primary {
            border: 1px solid #2563eb;
            border-radius: 8px;
            padding: 9px;
            font-size: 14px;
            font-weight: 600;
            color: #2563eb;
            background: transparent;
            transition: 0.2s;
        }
        .btn-outline-primary:hover {
            background: #2563eb;
            color: #fff;
        }
        .alert-success {
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #166534;
            border-radius: 8px;
            font-size: 13px;
            padding: 8px;
        }
        .invalid-feedback {
            font-size: 12px;
            color: #dc2626;
        }
        .form-control.is-invalid {
            border-color: #dc2626;
        }
        .form-control.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(220,38,38,0.08);
        }
        body {
            background: #f8fafc;
            font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
        }
    </style>
</head>
<body>

    @include('partials.navbar')

    <main>
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-6">

                    <div class="text-center mb-4">
                        <div class="avatar-circle mx-auto mb-2">
                            <span class="avatar-text">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                        <h5 class="fw-bold mb-0">{{ auth()->user()->name }}</h5>
                        <span class="text-muted small">{{ auth()->user()->email }}</span>
                    </div>

                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <form method="post" action="{{ route('profile.update') }}">
                                @csrf
                                @method('patch')

                                <div class="mb-3">
                                    <label class="form-label">نام و نام خانوادگی</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name) }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">ایمیل</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">شماره موبایل</label>
                                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', auth()->user()->phone) }}" placeholder="09123456789" maxlength="11">
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <button type="submit" class="btn btn-primary w-100">ذخیره تغییرات</button>

                                @if (session('status') === 'profile-updated')
                                    <div class="alert alert-success mt-3 text-center">اطلاعات کاربری بروزرسانی شد</div>
                                @endif
                            </form>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mt-3">
                        <div class="card-body p-4">
                            <form method="post" action="{{ route('password.update') }}">
                                @csrf
                                @method('put')

                                <div class="mb-3">
                                    <label class="form-label">رمز عبور فعلی</label>
                                    <input type="password" name="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" autocomplete="current-password">
                                    @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">رمز عبور جدید</label>
                                    <input type="password" name="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
                                    @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">تکرار رمز عبور جدید</label>
                                    <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                                </div>

                                <button type="submit" class="btn btn-outline-primary w-100">تغییر رمز عبور</button>

                                @if (session('status') === 'password-updated')
                                    <div class="alert alert-success mt-3 text-center">رمز عبور تغییر کرد</div>
                                @endif
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>