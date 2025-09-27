<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Author extends Model
{
    /** @use HasFactory<\Database\Factories\AuthorFactory> */
    use HasFactory;
    protected $fillable = [
        'name',
        'bio'
    ];

    public function book(){
        return $this->hasMany(Book::class);
    }
    public function user_recommended(){
        return $this->hasMany(User_recommended::class);
    }
}
