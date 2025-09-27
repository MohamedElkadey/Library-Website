<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    /** @use HasFactory<\Database\Factories\CategoriesFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
    ];
    protected $hidden =[
        'created_at',
        'updated_at'
    ];
    public function books(){
        return $this->belongsToMany(Book::class, 'book_category','category_id','book_id');
    }
    public function user_recommended(){
        return $this->hasMany(User_recommended::class);
    }
}
