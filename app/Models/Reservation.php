<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'customer_name',
        'phone',
        'email',
        'reservation_date',
        'reservation_time',
        'guests_count',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'status' => ReservationStatus::class,
        ];
    }

    public function scopeForDate(Builder $query, string $date): Builder
    {
        return $query->whereDate('reservation_date', $date);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', '!=', ReservationStatus::Cancelled);
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->forDate(now()->toDateString());
    }
}
