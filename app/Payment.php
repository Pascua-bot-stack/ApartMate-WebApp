<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'landlord_id',
        'renter_id',
        'house_id',
        'amount',
        'payment_date',
        'payment_method',
        'payment_status',
        'payment_reference',
        'qr_code_image',
        'notes',
        'receipt_path'
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'amount' => 'decimal:2'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function renter()
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function house()
    {
        return $this->belongsTo(House::class);
    }
}
