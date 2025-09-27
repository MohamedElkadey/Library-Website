<?php

namespace App\Services;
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
        return Reservation_penalty::where('user_id','=',$user->id);
    }
    public static function lastreservation(User $user){
        return optional($user->reservation_penalty()->value('last_reservation') );
    }
    public static function create(User $user){
        return Reservation_penalty::create([
            'user_id'           => $user->id,
            'last_reservation'  => now(),
            'reason'            =>null,
            'start_at'          =>null,
            'end_at'            =>null,
            'count'             => 0,
        ]);
    }
    public static function addcount(Reservation_penalty $reservation_penalty){
        $reservation_penalty->update([
            'last_reservation' => now()
        ]);
        $reservation_penalty->increment('count');
    }
    public static function largcount(Reservation_penalty $reservation_penalty){
        if($reservation_penalty->value('count') >= 3){
            return true;
        }
        return false;
    }
    public static function reset(Reservation_penalty $reservation_penalty){
        $reservation_penalty->update([
            'last_reservation'  => now(),
            'reason'            =>null,
            'start_at'          =>null,
            'end_at'            =>null,
            'count'             => 0,
        ]);
    }
    public static function update(Reservation_penalty $reservation_penalty ,array $data){
        $reservation_penalty->update([$data]);
    }

}
