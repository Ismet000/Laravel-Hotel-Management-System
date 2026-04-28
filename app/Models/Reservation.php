<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'room_id',
        'guest_name',
        'guest_email',
        'phone',
        'reference_code',
        'check_in',
        'check_out',
        'status',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
