<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HelpRequest extends Model
{
    protected $fillable = [
        'user_id',
        'message',
        'status',
        'reply',
        'replied_by',
        'replied_at',
        'read_at',
        'read_by'
    ];

    protected $casts = [
        'replied_at' => 'datetime',
        'read_at' => 'datetime',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function repliedBy(){
        return $this->belongsTo(User::class, 'replied_by');
    }

    public function readBy(){
        return $this->belongsTo(User::class, 'read_by');
    }
}
