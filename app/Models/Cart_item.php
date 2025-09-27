<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart_item extends Model
{
    protected $fillable = [
        'cart_id',
        'book_id',
        'due_at',
        'created_at',
        'updated_at',
    ];

    public function cart(){
        return $this->belongsTo(Cart::class);
    }
    public function book(){
        return $this->belongsTo(Book::class);
    }
    public function reservation_item(){
        return $this->hasOne(Reservation_item::class);
    }
}
