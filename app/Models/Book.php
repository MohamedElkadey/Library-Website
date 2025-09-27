<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'author_id',
        'total_copies',
        'available_copies',
        'cover_url',
        'description',
        'published_year',
        'price',
        'created_at',
        'updated_at'
    ];

    public function author(){
        return $this->belongsTo(Author::class);
    }
    public function categories(){
        return $this->belongsToMany(Categories::class, 'book_category', 'book_id', 'category_id');
    }
    public function borrow(){
        return $this->hasMany(Borrow::class);
    }

    public function reservation(){
        return $this->hasMany(Reservation::class);
    }
    public function user_interest(){
        return $this->hasMany(User_interest::class);
    }
    public function cart_items(){
        return $this->hasMany(Cart_item::class);
    }
    public function unavilable_books(){
        return $this->hasMany(Unavilable_book::class);
    }

}
