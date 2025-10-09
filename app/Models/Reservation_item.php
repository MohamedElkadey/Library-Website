<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation_item extends Model
{
    protected $fillable = [
        'user_id',
        'cart_item_id',
        'reservation_id',
        'borrowed',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function cart_item(){
        return $this->belongsTo(Cart_item::class);
    }
    public function reservation(){
        return $this->belongsTo(Reservation::class);
    }
    public function borrow(){
        return $this->hasOne(Borrow::class);
    }
    
}
