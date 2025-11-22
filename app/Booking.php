<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'address',
        'rent',
        'leave',
        'landlord_id',
        'renter_id',
        'booking_status',
        'read_at',
        'read_by'
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function landlord(){
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function renter(){
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function payments(){
        return $this->hasMany(Payment::class);
    }

    public function readBy(){
        return $this->belongsTo(User::class, 'read_by');
    }
}
