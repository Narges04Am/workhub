@extends('admin.layouts.app')

@section('title', 'ویرایش فضا')

@section('content')

<div class="card">

    <div class="card-header">

        <h2>ویرایش فضا</h2>

        <a href="{{ route('admin.spaces.index') }}" class="btn btn-outline">
            ← بازگشت به فضاها
        </a>

    </div>

    <form action="{{ route('admin.spaces.update', $space->id) }}"
          method="POST"
          id="spaceForm"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="نام فضا"
                    value="{{ old('name', $space->name) }}"
                    required>
            </div>

            <div class="form-group">
                <select
                    name="type"
                    id="spaceType"
                    class="form-control"
                    required>
                    <option value="">نوع فضا را انتخاب کنید...</option>
                    <option value="desk"
                        {{ old('type', $space->type) == 'desk' ? 'selected' : '' }}>
                        میز اشتراکی
                    </option>
                    <option value="meeting_room"
                        {{ old('type', $space->type) == 'meeting_room' ? 'selected' : '' }}>
                        اتاق جلسه
                    </option>
                    <option value="private_office"
                        {{ old('type', $space->type) == 'private_office' ? 'selected' : '' }}>
                        دفتر خصوصی
                    </option>
                </select>
            </div>

            <div class="form-group">
                <input
                    type="number"
                    name="capacity"
                    class="form-control"
                    min="1"
                    placeholder="ظرفیت"
                    value="{{ old('capacity', $space->capacity) }}"
                    required>
            </div>

            <div class="form-group">
                <select
                    name="is_active"
                    class="form-control">
                    <option value="1"
                        {{ old('is_active', $space->is_active) ? 'selected' : '' }}>
                        فعال
                    </option>
                    <option value="0"
                        {{ !old('is_active', $space->is_active) ? 'selected' : '' }}>
                        غیرفعال
                    </option>
                </select>
            </div>

        </div>

        {{-- فیلد آپلود تصویر --}}
        <div class="form-group" style="margin-top:10px;">

            <p style="display:block; font-weight:600; margin-bottom:6px; font-size:14px; color:#1e293b;">تصویر فضا</p>

            @if($space->image)
                <div style="margin-bottom:12px;">
                    <img src="{{ asset('storage/' . $space->image) }}"
                         alt="{{ $space->name }}"
                         style="max-width:200px; max-height:150px; border-radius:10px; border:1px solid #e2e8f0; padding:4px; object-fit:cover;">
                    <p style="color:#94a3b8; font-size:12px; margin-top:4px;">تصویر فعلی</p>
                </div>
            @endif

            <input type="file" name="image" class="form-control" accept="image/*" style="padding:8px;">

            <p style="color:#94a3b8; font-size:12px; margin-top:6px;">
                فرمت‌های مجاز: JPG, PNG, WEBP | حداکثر حجم: ۲ مگابایت
                @if($space->image)
                    <br>برای تغییر تصویر، فایل جدید را انتخاب کنید (تصویر قبلی حذف می‌شود).
                @endif
            </p>

        </div>

        <hr style="margin:30px 0;">

        <h3 style="margin-bottom:20px;">
            اطلاعات قیمت‌گذاری
        </h3>

        <p style="color:#94a3b8;font-size:13px;margin-bottom:20px;">
            فقط قیمت‌های مربوط به نوع فضای انتخاب‌شده نمایش داده می‌شوند.
        </p>

        <div class="form-group" id="hourPrice">
            <input
                type="number"
                name="price_per_hour"
                id="hourInput"
                class="form-control"
                min="0"
                step="1000"
                placeholder="قیمت ساعتی (تومان)"
                value="{{ old('price_per_hour', $space->price_per_hour) }}">
        </div>

        <div class="form-group" id="dayPrice">
            <input
                type="number"
                name="price_per_day"
                id="dayInput"
                class="form-control"
                min="0"
                step="1000"
                placeholder="قیمت روزانه (تومان)"
                value="{{ old('price_per_day', $space->price_per_day) }}">
        </div>

        <div class="form-group" id="monthPrice">
            <input
                type="number"
                name="price_per_month"
                id="monthInput"
                class="form-control"
                min="0"
                step="1000"
                placeholder="قیمت ماهانه (تومان)"
                value="{{ old('price_per_month', $space->price_per_month) }}">
        </div>

        <div class="form-actions">

            <a href="{{ route('admin.spaces.index') }}"
               class="btn btn-outline">
                لغو
            </a>

            <button
                type="submit"
                class="btn btn-primary">
                ذخیره تغییرات
            </button>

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

        if (type.value === "meeting_room") {

            hour.style.display = "block";

        }

        else if (type.value === "desk") {

            day.style.display = "block";
            month.style.display = "block";

        }

        else if (type.value === "private_office") {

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

        let validPrice = false;

        if(type.value === "meeting_room"){

            validPrice = hourInput.value !== "";

        }

        if(type.value === "desk"){

            validPrice =
                dayInput.value !== "" ||
                monthInput.value !== "";

        }

        if(type.value === "private_office"){

            validPrice = monthInput.value !== "";

        }

        if(!validPrice){

            e.preventDefault();

            alert("لطفاً قیمت مربوط به این نوع فضا را وارد کنید.");

            return;

        }

    });

</script>

<style>

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-size:14px;
    font-weight:600;
    color:#1e293b;
}

.form-control{
    width:100%;
    padding:10px 14px;
    border:1.5px solid #e2e8f0;
    border-radius:10px;
    background:#f8fafc;
    font-size:14px;
    font-family:inherit;
    transition:.3s;
}

.form-control:focus{
    outline:none;
    border-color:#2563eb;
    background:#fff;
    box-shadow:0 0 0 3px rgba(37,99,235,.12);
}

.form-control::placeholder{
    color:#94a3b8;
    font-weight:500;
}

.form-actions{
    display:flex;
    gap:12px;
    margin-top:30px;
    padding-top:20px;
    border-top:1px solid #e2e8f0;
}

.card-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    padding-bottom:15px;
    border-bottom:1px solid #e2e8f0;
}

.card-header h2{
    font-size:20px;
    font-weight:700;
}

.btn{
    padding:10px 22px;
    border-radius:10px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
}

.btn-primary{
    background:#2563eb;
    color:#fff;
    border:none;
}

.btn-primary:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

.btn-outline{
    background:#fff;
    border:1.5px solid #cbd5e1;
    color:#475569;
}

.btn-outline:hover{
    border-color:#2563eb;
    color:#2563eb;
}

hr{
    border:none;
    border-top:1px solid #e2e8f0;
}

@media(max-width:768px){

    .form-grid{
        grid-template-columns:1fr;
    }

    .card-header{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    .form-actions{
        flex-direction:column;
    }

    .btn{
        width:100%;
    }

}

</style>

@endsection