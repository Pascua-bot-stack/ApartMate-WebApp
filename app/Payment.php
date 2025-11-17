<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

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

    public function getQrCodeUrlAttribute()
    {
        if (! $this->qr_code_image) {
            return null;
        }

        if (Storage::disk('public')->exists($this->qr_code_image)) {
            return Storage::url($this->qr_code_image);
        }

        return null;
    }

    public function getReceiptUrlAttribute()
    {
        if (! $this->receipt_path) {
            return null;
        }

        if (Storage::disk('public')->exists($this->receipt_path)) {
            return Storage::url($this->receipt_path);
        }

        return null;
    }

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
