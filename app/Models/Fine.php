<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    protected $fillable = [
        'user_id',
        'borrow_id',
        'amount',
        'paid',
        'reason',
        'updated_at',
        'created_at',
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function borrow(){
        return $this->belongsTo(Borrow::class);
    }
    public function payments(){
        return $this->hasMany(Payment::class, 'related_fine_id');
    }
    
}
