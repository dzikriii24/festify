<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Booking extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi ke Event
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id'); // Pastikan Model Event ada
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}