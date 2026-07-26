<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'space_id',
        'booking_type',
        'start_datetime',
        'end_datetime',
        'total_price',
        'status',
        'order_group',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function space()
    {
        return $this->belongsTo(Space::class);
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'در انتظار',
            'paid' => 'پرداخت شده',
            'cancelled' => 'لغو شده',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getBookingTypeLabelAttribute()
    {
        $labels = [
            'hourly' => 'ساعتی',
            'daily' => 'روزانه',
            'monthly' => 'ماهانه',
        ];
        return $labels[$this->booking_type] ?? $this->booking_type;
    }

    public function getStatusDisplayAttribute()
    {
        $now = Carbon::now();

        if ($this->status == 'cancelled') {
            return 'cancelled';
        }

        if ($this->status == 'pending') {
            if ($this->start_datetime > $now) {
                return 'upcoming';
            }
            return 'pending';
        }

        if ($this->status == 'paid') {
            if ($this->end_datetime < $now) {
                return 'completed';
            }
            if ($this->start_datetime <= $now && $this->end_datetime >= $now) {
                return 'active';
            }
            if ($this->start_datetime > $now) {
                return 'upcoming';
            }
            return 'completed';
        }

        return 'completed';
    }

    public function isPaid()
    {
        return $this->status === 'paid';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    // ======== Scope ها ========
    public function scopeActive($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }
}