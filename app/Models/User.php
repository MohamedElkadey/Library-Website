<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'fname',
        'lname',
        'national_id',
        'role',
        'email',
        'phone',
        'gender',
        'password',
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
    public function borrow()
    {
        return $this->hasMany(Borrow::class);
    }
    public function fines()
    {
        return $this->hasMany(Fine::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    
    public function notifications(){
        return $this->hasMany(Notification::class);
    }
    public function reservation_penalty(){
        return $this->hasOne(Reservation_penalty::class);
    }
    public function reservation_items(){
        return $this->hasMany(Reservation_item::class);
    }
    public function carts(){
        return $this->hasMany(Cart::class);
    }
    public function user_recommeded(){
        return $this->hasMany(User_recommend::class);
    }
    public function block(){
        return $this->hasMany(Block::class);
    }
    public function user_interest(){
        return $this->hasMany(User_interest::class);
    }    



}
