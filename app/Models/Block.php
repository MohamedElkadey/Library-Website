<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    private $fillable = [
        'user_id',
        'reason',
        'blocked',
        'start_at',
        'end_at',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
