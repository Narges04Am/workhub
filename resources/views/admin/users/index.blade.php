@extends('admin.layouts.app')

@section('title', 'مدیریت کاربران')

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }
    .page-header h2 {
        font-size: 22px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    .table-wrap {
        background: white;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .table thead {
        background: #f8fafc;
        border-bottom: 2px solid #eef2f6;
    }
    .table thead th {
        text-align: right;
        padding: 14px 18px;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table tbody td {
        padding: 14px 18px;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .table tbody tr:last-child td { border-bottom: none; }
    .table tbody tr:hover { background: #fafcff; }
    .table-actions {
        display: flex;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
    }
    .btn-action {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.25s;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        background: #f1f5f9;
        color: #1e293b;
    }
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .btn-action.view {
        background: #dbeafe;
        color: #2563eb;
    }
    .btn-action.view:hover {
        background: #2563eb;
        color: white;
    }
    .btn-action.edit {
        background: #fef3c7;
        color: #d97706;
    }
    .btn-action.edit:hover {
        background: #d97706;
        color: white;
    }
    .empty-state {
        text-align: center;
        padding: 50px 20px;
    }
    .empty-state p { color: #94a3b8; }
    .alert-success {
        background: #dcfce7;
        color: #16a34a;
        padding: 12px 18px;
        border-radius: 10px;
        border: 1px solid #86efac;
        margin-bottom: 16px;
    }
    @media (max-width: 768px) {
        .table-actions { flex-direction: column; gap: 4px; }
        .btn-action { width: 100%; justify-content: center; }
    }
</style>

<div class="page-header">
    <h2>مدیریت کاربران</h2>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>نام</th>
                <th>ایمیل</th>
                <th>تعداد رزروها</th>
                <th>تاریخ عضویت</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>#{{ $user->id }}</td>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->bookings_count ?? $user->bookings()->count() }}</td>
                    <td>{{ $user->created_at->format('Y/m/d') }}</td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn-action view" title="مشاهده">مشاهده</a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn-action edit" title="ویرایش">ویرایش</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        <p>هیچ کاربری یافت نشد</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection