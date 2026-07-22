@extends('admin.layouts.app')

@section('title', 'جزئیات پیام')

@section('content')
<style>
    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }
    .detail-header h2 {
        font-size: 22px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    .detail-header h2 span {
        color: #94a3b8;
        font-weight: 400;
        font-size: 16px;
    }
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 20px;
        border-radius: 10px;
        background: #f1f5f9;
        color: #475569;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.25s;
        border: 1px solid #e2e8f0;
    }
    .btn-back:hover {
        background: #e2e8f0;
        color: #1e293b;
    }
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    .detail-item {
        background: #f8fafc;
        padding: 14px 18px;
        border-radius: 12px;
        border: 1px solid #f1f5f9;
    }
    .detail-item .label {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
        margin-bottom: 4px;
    }
    .detail-item .value {
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
    }
    .detail-item .value .badge-status {
        display: inline-block;
        padding: 3px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-status.read {
        background: #dcfce7;
        color: #16a34a;
    }
    .badge-status.unread {
        background: #fee2e2;
        color: #dc2626;
    }
    .message-box {
        background: #f8fafc;
        padding: 24px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        margin: 16px 0 24px 0;
        min-height: 100px;
        white-space: pre-wrap;
        line-height: 1.9;
        font-size: 15px;
        color: #1e293b;
    }
    .message-box .label {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
        margin-bottom: 12px;
    }
    .action-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
    .btn-action {
        padding: 10px 24px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.25s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    .btn-action.primary {
        background: #2563eb;
        color: white;
    }
    .btn-action.primary:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37,99,235,0.3);
    }
    .btn-action.danger {
        background: #fee2e2;
        color: #dc2626;
    }
    .btn-action.danger:hover {
        background: #dc2626;
        color: white;
    }
    .btn-action.danger:hover svg {
        stroke: white;
    }
    .subject-tag-lg {
        display: inline-block;
        padding: 4px 16px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
    }
    .subject-tag-lg.reservation { background: #dbeafe; color: #2563eb; }
    .subject-tag-lg.consultation { background: #fef3c7; color: #d97706; }
    .subject-tag-lg.support { background: #dcfce7; color: #16a34a; }
    .subject-tag-lg.partnership { background: #ede9fe; color: #7c3aed; }
    .subject-tag-lg.other { background: #f1f5f9; color: #64748b; }

    @media (max-width: 768px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
        .detail-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .action-buttons {
            flex-direction: column;
        }
        .action-buttons .btn-action {
            justify-content: center;
        }
    }
</style>

<div class="detail-header">
    <h2>
        📩 جزئیات پیام
        <span>#{{ $contact->id }}</span>
    </h2>
    <a href="{{ route('admin.contacts.index') }}" class="btn-back">
        ← بازگشت به لیست
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item">
                <span class="label">👤 نام</span>
                <span class="value">{{ $contact->name }}</span>
            </div>
            <div class="detail-item">
                <span class="label">📧 ایمیل</span>
                <span class="value">{{ $contact->email }}</span>
            </div>
            <div class="detail-item">
                <span class="label">📱 شماره موبایل</span>
                <span class="value">{{ $contact->phone }}</span>
            </div>
            <div class="detail-item">
                <span class="label">📌 موضوع</span>
                <span class="value">
                    <span class="subject-tag-lg {{ $contact->subject }}">
                        @switch($contact->subject)
                            @case('reservation') رزرو فضا @break
                            @case('consultation') مشاوره و بازدید @break
                            @case('support') پشتیبانی اعضا @break
                            @case('partnership') همکاری و مشارکت @break
                            @default سایر موارد
                        @endswitch
                    </span>
                </span>
            </div>
            <div class="detail-item">
                <span class="label">📊 وضعیت</span>
                <span class="value">
                    @if($contact->is_read)
                        <span class="badge-status read">✓ خوانده شده</span>
                    @else
                        <span class="badge-status unread">● جدید</span>
                    @endif
                </span>
            </div>
            <div class="detail-item">
                <span class="label">📅 تاریخ ارسال</span>
                <span class="value">{{ $contact->created_at->format('Y/m/d H:i') }}</span>
            </div>
        </div>

        <div class="message-box">
            <span class="label">📝 متن پیام</span>
            {{ $contact->message }}
        </div>

        <div class="action-buttons">
            <a href="mailto:{{ $contact->email }}" class="btn-action primary">
                📧 پاسخ با ایمیل
            </a>
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display:inline;" onsubmit="return confirm('آیا مطمئن هستید؟')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-action danger">
                    🗑️ حذف پیام
                </button>
            </form>
        </div>
    </div>
</div>
@endsection