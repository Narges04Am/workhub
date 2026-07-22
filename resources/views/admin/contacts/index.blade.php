@extends('admin.layouts.app')

@section('title', 'پیام‌های تماس')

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
    .page-header .badge-count {
        background: #2563eb;
        color: white;
        padding: 4px 16px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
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
    .badge-info { background: #dbeafe; color: #2563eb; }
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
    .btn-action.delete {
        background: #fee2e2;
        color: #dc2626;
    }
    .btn-action.delete:hover {
        background: #dc2626;
        color: white;
    }
    .status-badge {
        padding: 4px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .status-badge.read {
        background: #dcfce7;
        color: #16a34a;
    }
    .status-badge.unread {
        background: #fee2e2;
        color: #dc2626;
        animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    .subject-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 500;
        background: #f1f5f9;
        color: #475569;
    }
    .subject-tag.reservation { background: #dbeafe; color: #2563eb; }
    .subject-tag.consultation { background: #fef3c7; color: #d97706; }
    .subject-tag.support { background: #dcfce7; color: #16a34a; }
    .subject-tag.partnership { background: #ede9fe; color: #7c3aed; }
    .subject-tag.other { background: #f1f5f9; color: #64748b; }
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
    <h2>پیام‌های تماس</h2>
    <span class="badge-count">{{ $contacts->total() }} پیام</span>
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
                <th>موضوع</th>
                <th>وضعیت</th>
                <th>تاریخ</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $contact)
                <tr>
                    <td>#{{ $contact->id }}</td>
                    <td><strong>{{ $contact->name }}</strong></td>
                    <td>{{ $contact->email }}</td>
                    <td>
                        <span class="subject-tag {{ $contact->subject }}">
                            @switch($contact->subject)
                                @case('reservation') رزرو فضا @break
                                @case('consultation') مشاوره @break
                                @case('support') پشتیبانی @break
                                @case('partnership') همکاری @break
                                @default سایر
                            @endswitch
                        </span>
                    </td>
                    <td>
                        @if($contact->is_read)
                            <span class="status-badge read">خوانده شده</span>
                        @else
                            <span class="status-badge unread">جدید</span>
                        @endif
                    </td>
                    <td style="color:#64748b; font-size:13px;">{{ $contact->created_at->diffForHumans() }}</td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="btn-action view" title="مشاهده">مشاهده</a>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display:inline;" onsubmit="return confirm('آیا مطمئن هستید؟')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action delete" title="حذف">حذف</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection