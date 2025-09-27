<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_interest extends Model
{
    protected $fillable = [
        'user_id',
        'cancel',
        'notified',
        'book_id',
        'created_at',
        'updated_at',
    ];


    public function user(){
        return $this->belongsTo(User::class);
    }
    public function book(){
        return $this->belongsTo(Book::class);
    }
}
