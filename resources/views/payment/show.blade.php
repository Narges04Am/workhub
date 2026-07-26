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
        .btn-success { background: #22c55e; color: white; }
        .btn-success:hover { background: #16a34a; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(34,197,94,0.3); }
        .btn-outline { background: transparent; border: 2px solid #e2e8f0; color: #475569; }
        .btn-outline:hover { border-color: #2563eb; color: #2563eb; }
        .alert { padding: 16px 20px; border-radius: 12px; margin-bottom: 20px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .alert-info { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
        
        .payment-methods { margin: 24px 0; }
        .payment-methods h4 { font-size: 16px; color: #1f2937; margin-bottom: 15px; }
        .payment-method { display: flex; align-items: center; gap: 14px; padding: 16px 20px; border: 2px solid #e5e7eb; border-radius: 12px; cursor: pointer; transition: all 0.25s; margin-bottom: 10px; }
        .payment-method:hover { border-color: #2563eb; background: #eff6ff; }
        .payment-method.selected { border-color: #2563eb; background: #eff6ff; }
        .payment-method input[type="radio"] { width: 18px; height: 18px; accent-color: #2563eb; cursor: pointer; flex-shrink: 0; }
        .payment-method .method-info { display: flex; flex-direction: column; }
        .payment-method .method-name { font-weight: 600; color: #1f2937; }
        .payment-method .method-desc { font-size: 13px; color: #94a3b8; }
        .payment-method .method-icon { font-size: 28px; margin-right: auto; }
        
        .payment-info-box { padding: 14px 18px; border-radius: 12px; margin: 16px 0; font-size: 14px; display: none; }
        .payment-info-box.info { display: block; background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
        .payment-info-box.success { display: block; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        
        .btn:disabled { opacity: 0.6; cursor: not-allowed; }
        @media (max-width: 600px) { .btn-group { flex-direction: column; } }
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

                <form action="{{ route('payment.pay', $booking) }}" method="POST" id="paymentForm">
                    @csrf
                    <input type="hidden" name="payment_method" id="paymentMethod" value="bank">

                    <div class="payment-methods">
                        <h4>💳 روش پرداخت</h4>

                        <label class="payment-method selected" onclick="selectPaymentMethod(this)" id="bankMethod">
                            <input type="radio" name="payment_method_radio" value="bank" checked>
                            <div class="method-info">
                                <span class="method-name">درگاه بانکی</span>
                                <span class="method-desc">پرداخت از طریق کلیه کارت‌های بانکی</span>
                            </div>
                            <span class="method-icon">🏦</span>
                        </label>

                        <label class="payment-method" onclick="selectPaymentMethod(this)" id="cashMethod">
                            <input type="radio" name="payment_method_radio" value="cash">
                            <div class="method-info">
                                <span class="method-name">پرداخت نقدی</span>
                                <span class="method-desc">پرداخت در محل (درباره فضا)</span>
                            </div>
                            <span class="method-icon">💵</span>
                        </label>
                    </div>

                    <div id="paymentInfo" class="payment-info-box info">
                        <span id="paymentMessage">🔐 پس از کلیک روی پرداخت، به درگاه بانکی هدایت می‌شوید.</span>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary" id="payButton" style="flex:1;">
                            💳 پرداخت {{ number_format($booking->total_price) }} تومان
                        </button>
                        <a href="{{ route('payment.cancel', $booking) }}" class="btn btn-outline">❌ انصراف</a>
                    </div>
                </form>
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
                updatePaymentMethod(radio.value);
            }
        }

        function updatePaymentMethod(method) {
            const infoDiv = document.getElementById('paymentInfo');
            const messageSpan = document.getElementById('paymentMessage');
            const payButton = document.getElementById('payButton');
            const paymentMethodInput = document.getElementById('paymentMethod');
            const totalPrice = {{ $booking->total_price }};
            
            paymentMethodInput.value = method;
            
            if (method === 'bank') {
                infoDiv.className = 'payment-info-box info';
                messageSpan.textContent = '🔐 پس از کلیک روی پرداخت، به درگاه بانکی هدایت می‌شوید.';
                payButton.innerHTML = `💳 پرداخت آنلاین ${new Intl.NumberFormat().format(totalPrice)} تومان`;
                payButton.className = 'btn btn-primary';
            } else if (method === 'cash') {
                infoDiv.className = 'payment-info-box success';
                messageSpan.textContent = '💰 پرداخت در محل انجام خواهد شد. نیازی به پرداخت آنلاین نیست.';
                payButton.innerHTML = '✅ تایید رزرو (پرداخت در محل)';
                payButton.className = 'btn btn-success';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const selectedRadio = document.querySelector('input[name="payment_method_radio"]:checked');
            if (selectedRadio) {
                updatePaymentMethod(selectedRadio.value);
            }

            document.querySelectorAll('input[name="payment_method_radio"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    updatePaymentMethod(this.value);
                });
            });
        });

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
    </script>
</body>
</html>