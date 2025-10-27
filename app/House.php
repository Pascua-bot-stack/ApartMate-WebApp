<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class House extends Model
{
    protected $fillable = [
        'address', 'area_id', 'user_id', 'contact', 'number_of_room', 
        'number_of_toilet', 'number_of_belcony', 'rent', 'featured_image', 
        'images', 'status'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function area(){
        return $this->belongsTo(Area::class);
    }

    public function reviews(){
        return $this->hasMany(Review::class);
    }

    public function payments(){
        return $this->hasMany(Payment::class);
    }
}
