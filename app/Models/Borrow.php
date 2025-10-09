<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    /** @use HasFactory<\Database\Factories\BorrowFactory> */
    use HasFactory;
    protected $table = 'borrowings';
    protected $fillable = [
        'emp_id',
        'reservation_item_id',
        'borrow_date',
        'returned_date',
        'status',
        'due_at',
        'status',
        'created_at',
        'updated_at',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function fines(){
        return $this->hasMany(Fine::class);
    }
    public function reservation_item(){
        return $this->belongsTo(Reservation_item::class);
    }
}
