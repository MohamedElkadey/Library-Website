<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    /** @use HasFactory<\Database\Factories\ReservationFactory> */
    use HasFactory;
    protected $casts = [
        'expire_at' => 'datetime',
    ];

    protected $fillable = [
        'user_id',
        'reservation_code',
        'status',
        'expires_at',
        'created_at',
        'updated_at',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function reservation_item(){
        return $this->hasMany(Reservation_item::class);
    }
    public function reservation_penatly(){
        return $this->hasOne(Reservation_penalty::class);
    }
}
