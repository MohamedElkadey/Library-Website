<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_recommended extends Model
{
    protected $fillable = [
        'user_id',
        'weight',
        'type',
        'category_id',
        'author_id',
        
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function category(){

        return $this->belongsTo(Categories::class);
    }
    public function author(){
        return $this->belongsTo(Author::class);
    }
}
