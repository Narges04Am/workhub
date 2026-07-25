@extends('admin.layouts.app')

@section('title', 'افزودن فضای جدید')

@section('content')

<div class="card">

    <div class="card-header">

        <h2>افزودن فضای جدید</h2>

        <a href="{{ route('admin.spaces.index') }}" class="btn btn-outline">
            ← بازگشت به فضاها
        </a>

    </div>

    <form action="{{ route('admin.spaces.store') }}" method="POST" id="spaceForm" enctype="multipart/form-data">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <span class="field-title">نام فضا</span>
                <input type="text" name="name" class="form-control" placeholder="مثلا اتاق جلسات" required>
            </div>

            <div class="form-group">
                
                <span class="field-title">نوع فضا</span>
                <select name="type" id="spaceType" class="form-control" required>
                    <option value="">نوع فضا را انتخاب کنید...</option>
                    <option value="desk">میز اشتراکی</option>
                    <option value="meeting_room">اتاق جلسه</option>
                    <option value="private_office">دفتر خصوصی</option>
                </select>
            </div>

            <div class="form-group">
                <span class="field-title">ظرفیت</span>
                <input type="number" name="capacity" class="form-control" min="1" value="1" placeholder="ظرفیت" required>
            </div>

            <div class="form-group">
                <span class="field-title">وضعیت</span>
                <select name="is_active" class="form-control">
                    <option value="1">فعال</option>
                    <option value="0">غیرفعال</option>
                </select>
            </div>

        </div>

        <div class="form-group" style="margin-top:10px;">
            <!-- <label style="display:block; font-weight:600; margin-bottom:6px; font-size:14px; color:#1e293b;">تصویر فضا</label> -->
            <span class="field-title">تصویر فضا</span>
            <input type="file" name="image" class="form-control" accept="image/*" style="padding:8px;">
            <p style="color:#94a3b8; font-size:12px; margin-top:6px;">فرمت‌های مجاز: JPG, PNG, WEBP | حداکثر حجم: ۲ مگابایت</p>
        </div>

        <hr style="margin:30px 0;">

        <h3 style="margin-bottom:20px;">اطلاعات قیمت‌گذاری</h3>
        <p style="color:#94a3b8; font-size:13px; margin-bottom:20px;">
            ⚡ فقط کافی است یکی از قیمت‌ها را وارد کنید، بقیه به‌صورت خودکار محاسبه می‌شوند.
        </p>

        <div class="form-group" id="hourPrice">
            قیمت ساعتی
            <input type="number" name="price_per_hour" id="hourInput" class="form-control" min="0" step="1000" placeholder="قیمت ساعتی (تومان)">
        </div>

        <div class="form-group" id="dayPrice">
            قیمت روزانه
            <input type="number" name="price_per_day" id="dayInput" class="form-control" min="0" step="1000" placeholder="قیمت روزانه (تومان)">
        </div>

        <div class="form-group" id="monthPrice">
            قیمت ماهانه
            <input type="number" name="price_per_month" id="monthInput" class="form-control" min="0" step="1000" placeholder="قیمت ماهانه (تومان)">
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.spaces.index') }}" class="btn btn-outline">لغو</a>
            <button type="submit" class="btn btn-primary" id="submitBtn">ذخیره فضا</button>
        </div>

    </form>

</div>

<script>
    const type = document.getElementById('spaceType');

    const hour = document.getElementById('hourPrice');
    const day = document.getElementById('dayPrice');
    const month = document.getElementById('monthPrice');

    const hourInput = document.getElementById('hourInput');
    const dayInput = document.getElementById('dayInput');
    const monthInput = document.getElementById('monthInput');

    function changeFields() {

        hour.style.display = "none";
        day.style.display = "none";
        month.style.display = "none";

        hourInput.value = "";
        dayInput.value = "";
        monthInput.value = "";

        if (type.value === "meeting_room") {

            hour.style.display = "block";

        } else if (type.value === "desk") {

            day.style.display = "block";
            month.style.display = "block";

        } else if (type.value === "private_office") {

            month.style.display = "block";

        }

    }

    changeFields();

    type.addEventListener("change", changeFields);

    document.querySelectorAll('input[type="number"]').forEach(function(input){

        input.addEventListener('input', function(){

            if(this.value < 0){

                this.value = 0;

            }

        });

    });

    document.getElementById("spaceForm").addEventListener("submit", function(e){

        if(type.value === ""){

            e.preventDefault();

            alert("لطفاً نوع فضا را انتخاب کنید.");

            return;

        }

        let validPrice = false;

        if(type.value === "meeting_room"){

            validPrice = hourInput.value !== "";

        }

        if(type.value === "desk"){

            validPrice = dayInput.value !== "" || monthInput.value !== "";

        }

        if(type.value === "private_office"){

            validPrice = monthInput.value !== "";

        }

        if(!validPrice){

            e.preventDefault();

            alert("لطفاً قیمت مربوط به این نوع فضا را وارد کنید.");

        }

    });

</script>

<style>
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 14px;
        color: #1e293b;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.3s;
        font-family: inherit;
        background: #f8fafc;
    }

    .form-control:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        background: #ffffff;
    }

    .form-control::placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .btn {
        padding: 10px 24px;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 14px;
        font-family: inherit;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-primary:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    .btn-outline {
        background: transparent;
        border: 1.5px solid #e2e8f0;
        color: #475569;
    }

    .btn-outline:hover {
        border-color: #2563eb;
        color: #2563eb;
        background: #f8fafc;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e2e8f0;
    }

    .card-header h2 {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
    }

    hr {
        border: none;
        border-top: 1px solid #e2e8f0;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        .form-actions {
            flex-direction: column;
        }
        .form-actions .btn {
            justify-content: center;
        }
    }
    .field-title {
        display: block !important;
        font-weight: 600 !important;
        margin-bottom: 6px !important;
        font-size: 14px !important;
        color: #1e293b !important;
        text-align: right !important;
        order: 1 !important; 
    }

</style>

@endsection