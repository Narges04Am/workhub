<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Space extends Model
{
    protected $fillable = [
        'name', 'type', 'capacity',
        'price_per_hour', 'price_per_day', 'price_per_month',
        'image', 'is_active'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function bookingTypes()
    {
        return match($this->type) {
            'meeting_room' => ['hourly' => 'ساعتی'],
            'desk'         => [
                'daily'   => 'روزانه',
                'monthly' => 'ماهانه'
            ],
            'private_office' => 
            [ 
                'monthly' => 'ماهانه',
            ],
            default        => [
                'hourly'   => 'ساعتی',
                'daily'    => 'روزانه',
                'monthly'  => 'ماهانه'
            ],
        };
    }

    public function getPricesAttribute()
    {
        return [
            'hourly'  => $this->price_per_hour ?? 0,
            'daily'   => $this->price_per_day ?? 0,
            'monthly' => $this->price_per_month ?? 0,
        ];
    }

    public function getBookedDatesAttribute()
    {
        return $this->bookings()
            ->where('status', 'approved')
            ->where('start_datetime', '>=', now())
            ->pluck('start_datetime')
            ->map(fn($d) => $d->format('Y/m/d'))
            ->unique()
            ->toArray();
    }

    public function getBookedHoursAttribute()
    {
        return $this->bookings()
            ->where('status', 'approved')
            ->where('start_datetime', '>=', now())
            ->where('booking_type', 'hourly')
            ->get()
            ->groupBy(fn($b) => $b->start_datetime->format('Y/m/d'))
            ->map(fn($items) => $items->pluck('start_datetime')->map(fn($d) => $d->format('H:i'))->toArray())
            ->toArray();
    }


    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('images/no-image.png');
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return Storage::url($this->image);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}