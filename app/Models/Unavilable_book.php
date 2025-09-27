<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unavilable_book extends Model
{
    protected $fillable = [
        'book_id',
        'status',
        'reason',
    ];
    public function book(){
        return $this->belongsTo(Book::class);
    }
}
