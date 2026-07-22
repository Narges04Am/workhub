document.addEventListener('DOMContentLoaded', function () {

    const days = document.querySelectorAll('.calendar-day.available');
    const hiddenDate = document.getElementById('start_date');
    const selectedDate = document.getElementById('selectedDate');
    const selectedPrice = document.getElementById('selectedPrice');
    const bookingType = document.getElementById('booking_type');
    const bookingForm = document.querySelector('form');

    if (!days.length) {
        return;
    }

    days.forEach(function (day) {

        day.addEventListener('click', function () {

            days.forEach(function (item) {
                item.classList.remove('selected');
            });

            this.classList.add('selected');

            hiddenDate.value = this.dataset.date;

            selectedDate.innerText = this.dataset.jalali;

            const price = this.dataset.price;

            if (price && Number(price) > 0) {

                selectedPrice.innerText =
                    Number(price).toLocaleString('fa-IR') + ' تومان';

            } else {

                selectedPrice.innerText = '-';

            }

        });

    });

    // اعتبارسنجی فرم
    bookingForm.addEventListener('submit', function (e) {

        if (!hiddenDate.value) {

            e.preventDefault();

            alert('لطفاً ابتدا یک تاریخ را انتخاب کنید.');

            return;
        }

        if (!bookingType.value) {

            e.preventDefault();

            alert('لطفاً نوع رزرو را انتخاب کنید.');

            return;
        }

        if (bookingType.value === 'hourly') {

            const startTime = document.getElementById('start_time');
            const endTime = document.getElementById('end_time');

            if (!startTime.value || !endTime.value) {

                e.preventDefault();

                alert('لطفاً ساعت شروع و پایان را وارد کنید.');

                return;
            }

            if (startTime.value >= endTime.value) {

                e.preventDefault();

                alert('ساعت پایان باید بعد از ساعت شروع باشد.');

                return;
            }

        }

    });

});