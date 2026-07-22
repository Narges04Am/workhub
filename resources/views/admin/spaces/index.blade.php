@extends('admin.layouts.app')

@section('title', 'مدیریت فضاها')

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
    .btn-primary {
        background: #2563eb;
        color: white;
        padding: 10px 24px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.3s;
        border: none;
        cursor: pointer;
    }
    .btn-primary:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37,99,235,0.3);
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
    .badge {
        padding: 4px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    .badge-success { background: #dcfce7; color: #16a34a; }
    .badge-danger { background: #fee2e2; color: #dc2626; }
    .badge-warning { background: #fef3c7; color: #d97706; }
    .badge-info { background: #dbeafe; color: #2563eb; }
    .badge-secondary { background: #f1f5f9; color: #64748b; }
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
    .btn-action.edit {
        background: #dbeafe;
        color: #2563eb;
    }
    .btn-action.edit:hover {
        background: #2563eb;
        color: white;
    }
    .btn-action.delete {
        background: #fee2e2;
        color: #dc2626;
    }
    .btn-action.delete:hover {
        background: #dc2626;
        color: white;
    }
    .empty-state {
        text-align: center;
        padding: 50px 20px;
    }
    .empty-state p { color: #94a3b8; margin-bottom: 16px; }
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
    <h2>مدیریت فضاها</h2>
    <a href="{{ route('admin.spaces.create') }}" class="btn-primary">افزودن فضای جدید</a>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>نام فضا</th>
                <th>نوع</th>
                <th>ظرفیت</th>
                <th>قیمت ساعتی</th>
                <th>قیمت روزانه</th>
                <th>قیمت ماهانه</th>
                <th>وضعیت</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($spaces as $space)
                <tr>
                    <td><strong>{{ $space->name }}</strong></td>
                    <td>
                        <span class="badge badge-info">
                            @switch($space->type)
                                @case('desk') میز اشتراکی @break
                                @case('meeting_room') اتاق جلسه @break
                                @case('private_office') دفتر خصوصی @break
                                @default {{ $space->type }}
                            @endswitch
                        </span>
                    </td>
                    <td>{{ $space->capacity }} نفر</td>
                    <td>{{ $space->price_per_hour ? number_format($space->price_per_hour) : '—' }}</td>
                    <td>{{ $space->price_per_day ? number_format($space->price_per_day) : '—' }}</td>
                    <td>{{ $space->price_per_month ? number_format($space->price_per_month) : '—' }}</td>
                    <td>
                        @if($space->is_active)
                            <span class="badge badge-success">فعال</span>
                        @else
                            <span class="badge badge-danger">غیرفعال</span>
                        @endif
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('admin.spaces.edit', $space) }}" class="btn-action edit" title="ویرایش">ویرایش</a>
                            <form action="{{ route('admin.spaces.destroy', $space) }}" method="POST" style="display:inline;" onsubmit="return confirm('آیا مطمئن هستید؟')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action delete" title="حذف">حذف</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        <p>هیچ فضایی ثبت نشده است</p>
                        <a href="{{ route('admin.spaces.create') }}" class="btn-primary">افزودن اولین فضا</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection