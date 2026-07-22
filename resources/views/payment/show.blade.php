<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پرداخت | ورک‌هاب</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .container { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
        .card { background: white; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden; }
        .card-header { padding: 24px 30px; border-bottom: 2px solid #f1f5f9; }
        .card-header h2 { margin: 0; font-size: 24px; color: #1f2937; }
        .card-body { padding: 30px; }
        .detail-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
        .detail-row .label { color: #64748b; font-weight: 500; }
        .detail-row .value { color: #1f2937; font-weight: 600; }
        .total-price { background: #eff6ff; padding: 20px; border-radius: 12px; margin: 20px 0; text-align: center; }
        .total-price .amount { font-size: 28px; font-weight: 700; color: #2563eb; }
        .total-price .label { font-size: 14px; color: #64748b; }
        .btn-group { display: flex; gap: 12px; margin-top: 24px; }
        .btn { padding: 12px 30px; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: 0.3s; font-size: 16px; text-decoration: none; display: inline-block; }
        .btn-primary { background: #2563eb; color: white; }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(37,99,235,0.3); }
        .btn-outline { background: transparent; border: 2px solid #e2e8f0; color: #475569; }
        .btn-outline:hover { border-color: #2563eb; color: #2563eb; }
        .alert { padding: 16px 20px; border-radius: 12px; margin-bottom: 20px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .alert-info { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>💰 تکمیل پرداخت</h2>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                
                @if(session('info'))
                    <div class="alert alert-info">{{ session('info') }}</div>
                @endif

                <div class="detail-row">
                    <span class="label">فضا</span>
                    <span class="value">{{ $booking->space->name ?? 'نامشخص' }}</span>
                </div>

                <div class="detail-row">
                    <span class="label">نوع رزرو</span>
                    <span class="value">
                        @if($booking->booking_type == 'hourly')
                            ساعتی
                        @elseif($booking->booking_type == 'daily')
                            روزانه
                        @else
                            ماهانه
                        @endif
                    </span>
                </div>

                <div class="detail-row">
                    <span class="label">تاریخ شروع</span>
                    <span class="value">{{ $booking->start_datetime }}</span>
                </div>

                <div class="detail-row">
                    <span class="label">تاریخ پایان</span>
                    <span class="value">{{ $booking->end_datetime }}</span>
                </div>

                <div class="total-price">
                    <div class="label">مبلغ قابل پرداخت</div>
                    <div class="amount">{{ number_format($booking->total_price) }} <small style="font-size:16px;">تومان</small></div>
                </div>

                <div class="btn-group">
                    <form action="{{ route('payment.pay', $booking) }}" method="POST" style="flex:1;">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="width:100%;">✅ پرداخت</button>
                    </form>
                    <a href="{{ route('payment.cancel', $booking) }}" class="btn btn-outline">❌ انصراف</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>