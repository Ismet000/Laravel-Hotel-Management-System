<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'number','type','capacity','price_per_night','description','image_path','is_active'
    ];

    public function reservations()
    {
        return $this->hasMany(\App\Models\Reservation::class);
    }

    public function scopeSearch($query, array $filters)
    {
        return $query
            ->where('is_active', true)

            ->when(!empty($filters['guests']), function ($q) use ($filters) {
                $q->where('capacity', '>=', (int) $filters['guests']);
            })

            ->when(!empty($filters['type']), function ($q) use ($filters) {
                $q->where('type', $filters['type']);
            })

            ->when($filters['max_price'] !== '' && $filters['max_price'] !== null, function ($q) use ($filters) {
                $q->where('price_per_night', '<=', $filters['max_price']);
            });
    }

    public function scopeAvailable($query, ?string $checkIn, ?string $checkOut)
    {
        if (empty($checkIn) || empty($checkOut)) {
            return $query;
        }

        return $query->whereDoesntHave('reservations', function ($q) use ($checkIn, $checkOut) {
            $q->whereIn('status', ['pending', 'confirmed'])
                ->where('check_in', '<', $checkOut)
                ->where('check_out', '>', $checkIn);
        });
    }
}
