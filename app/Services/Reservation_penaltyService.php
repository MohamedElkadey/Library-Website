<?php

namespace App\Services;
use App\Models\Reservation;
use App\Models\Reservation_penalty;
use App\Models\User;
class Reservation_penaltyService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    /*
        when user try try to do reservation operation 
        check if if reservation expire 
        for each expire -> status = canceled and last reservation date less than 2 day add 1 to count
        if count equal 3 block
        
        
        if borrow count = 0 
    */
    public static function getforuser(User $user){
        return Reservation_penalty::where('user_id','=',$user->id)->latest()->get();
    }

    public static function create(User $user , Reservation $reservation){
        return Reservation_penalty::create([
            'user_id'        => $user->id,
            'reservation_id' =>$reservation->id,
            'count'          =>0,
        ]);
    }
    public static function addcount(Reservation_penalty $reservation_penalty){
        $reservation_penalty->increment('count');
    }
    public static function largcount(Reservation_penalty $reservation_penalty){
        if($reservation_penalty->value('count') >= 2){
            return true;
        }
        return false;
    }
   public static function update(Reservation_penalty $reservation_penalty ,array $data){
        $reservation_penalty->update([$data]);
    }

}
