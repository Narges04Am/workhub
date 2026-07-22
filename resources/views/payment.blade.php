<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تکمیل پرداخت | ورک‌هاب</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f6f8fc;
            font-family: inherit;
        }

        .payment-container {
            max-width: 700px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .payment-card {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
        }

        .payment-header {
            text-align: center;
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 2px solid #f1f5f9;
        }

        .payment-header h2 {
            font-size: 28px;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .payment-header p {
            color: #94a3b8;
            font-size: 15px;
        }

        .payment-header .status-badge {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 6px 18px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            margin-top: 10px;
        }

        .booking-details {
            background: #f8fafc;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 30px;
        }

        .booking-details h4 {
            font-size: 16px;
            color: #1f2937;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row .label {
            color: #64748b;
            font-size: 14px;
        }

        .detail-row .value {
            color: #1f2937;
            font-weight: 600;
            font-size: 15px;
        }

        .detail-row .value.highlight {
            color: #2563eb;
            font-size: 22px;
        }

        .payment-methods {
            margin-bottom: 30px;
        }

        .payment-methods h4 {
            font-size: 16px;
            color: #1f2937;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.25s;
            margin-bottom: 10px;
        }

        .payment-method:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .payment-method.selected {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .payment-method input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: #2563eb;
            cursor: pointer;
            flex-shrink: 0;
        }

        .payment-method .method-info {
            display: flex;
            flex-direction: column;
        }

        .payment-method .method-name {
            font-weight: 600;
            color: #1f2937;
        }

        .payment-method .method-desc {
            font-size: 13px;
            color: #94a3b8;
        }

        .payment-method .method-icon {
            font-size: 28px;
            margin-right: auto;
        }

        .payment-actions {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .btn-cancel {
            flex: 1;
            padding: 14px;
            border: 2px solid #e5e7eb;
            border-radius: 14px;
            background: white;
            color: #64748b;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            text-align: center;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .btn-pay {
            flex: 2;
            padding: 14px;
            border: none;
            border-radius: 14px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-pay:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37,99,235,0.25);
        }

        .security-note {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #94a3b8;
        }

        .security-note span {
            color: #22c55e;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .btn-pay:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        @media (max-width: 600px) {
            .payment-card {
                padding: 24px;
            }
            .payment-actions {
                flex-direction: column;
            }
            .payment-header h2 {
                font-size: 22px;
            }
            .detail-row .value.highlight {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>

    <div class="payment-container">
        <div class="payment-card">

            <div class="payment-header">
                <h2>💳 تکمیل پرداخت</h2>
                <p>لطفاً اطلاعات زیر را بررسی کرده و پرداخت را تکمیل کنید.</p>
                <span class="status-badge">⏳ در انتظار پرداخت</span>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p style="margin:0;">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @php
                $jalaliDate = 'نامشخص';
                $startTime = 'نامشخص';
                $endTime = 'نامشخص';

                if ($booking->start_datetime) {
                    try {
                        $jalaliDate = \Morilog\Jalali\Jalalian::fromCarbon($booking->start_datetime)->format('Y/m/d');
                        $startTime = $booking->start_datetime->format('H:i');
                    } catch (\Exception $e) {
                        $jalaliDate = 'خطا در تاریخ';
                        $startTime = 'خطا';
                    }
                }

                if ($booking->end_datetime) {
                    try {
                        $endTime = $booking->end_datetime->format('H:i');
                    } catch (\Exception $e) {
                        $endTime = 'خطا';
                    }
                }
            @endphp

            <div class="booking-details">
                <h4>📋 جزئیات رزرو</h4>

                <div class="detail-row">
                    <span class="label">فضا</span>
                    <span class="value">{{ $space->name }}</span>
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
                    <span class="label">تاریخ</span>
                    <span class="value">{{ $jalaliDate }}</span>
                </div>

                <div class="detail-row">
                    <span class="label">ساعت شروع</span>
                    <span class="value">{{ $startTime }}</span>
                </div>

                <div class="detail-row">
                    <span class="label">ساعت پایان</span>
                    <span class="value">{{ $endTime }}</span>
                </div>

                <div class="detail-row" style="border-top: 2px solid #e5e7eb; padding-top: 16px; margin-top: 6px;">
                    <span class="label" style="font-weight: 700; font-size: 16px;">قیمت کل</span>
                    <span class="value highlight">{{ number_format($booking->total_price) }} تومان</span>
                </div>
            </div>

            <form action="{{ route('payment.pay', $booking) }}" method="POST" id="paymentForm">
                @csrf

                <div class="payment-methods">
                    <h4>💳 روش پرداخت</h4>

                    <label class="payment-method selected" onclick="selectPaymentMethod(this)">
                        <input type="radio" name="payment_method" value="bank" checked>
                        <div class="method-info">
                            <span class="method-name">درگاه بانکی</span>
                            <span class="method-desc">پرداخت از طریق کلیه کارت‌های بانکی</span>
                        </div>
                        <span class="method-icon">🏦</span>
                    </label>

                    <label class="payment-method" onclick="selectPaymentMethod(this)">
                        <input type="radio" name="payment_method" value="cash">
                        <div class="method-info">
                            <span class="method-name">پرداخت نقدی</span>
                            <span class="method-desc">پرداخت در محل (درباره فضا)</span>
                        </div>
                        <span class="method-icon">💵</span>
                    </label>
                </div>

                <div class="payment-actions">
                    <a href="{{ route('spaces.book', ['space' => $space->id]) }}" class="btn-cancel">
                        ↩️ بازگشت
                    </a>
                    <button type="submit" class="btn-pay" id="payButton">
                        💳 پرداخت {{ number_format($booking->total_price) }} تومان
                    </button>
                </div>
            </form>

            <div class="security-note">
                <span>🔒</span> اطلاعات شما با امنیت کامل منتقل می‌شود.
            </div>

        </div>
    </div>

    <script>
        function selectPaymentMethod(label) {
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('selected');
            });
            label.classList.add('selected');
            const radio = label.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
            }
        }

        let isSubmitting = false;

        document.getElementById('paymentForm')?.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }
            
            const payButton = document.getElementById('payButton');
            if (payButton) {
                payButton.disabled = true;
                payButton.innerHTML = '⏳ در حال پردازش...';
                isSubmitting = true;
            }
        });

        if (window.history && window.history.pushState) {
            window.history.pushState('forward', null, '');
            window.onpopstate = function () {
                if (confirm('آیا مطمئن هستید که می‌خواهید از صفحه پرداخت خارج شوید؟')) {
                    window.location.href = '{{ route("dashboard") }}';
                } else {
                    window.history.pushState('forward', null, '');
                }
            };
        }

        window.addEventListener('beforeunload', function(e) {
            e.preventDefault();
            e.returnValue = '';
        });
    </script>

</body>
</html>