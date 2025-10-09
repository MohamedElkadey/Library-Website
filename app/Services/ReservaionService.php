<?php

namespace App\Services;
use App\Jobs\reservation_expire;
use Illuminate\Support\Str;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Book;
use Log;
class ReservaionService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public static function isreserve(User $user , Book $book){
        return Reservation::where('status', 'active')
        ->whereHas('reservation_item', function ($query) use ($user, $book) {
            $query->where('user_id', $user->id)
                ->whereHas('cart_item', function ($query) use ($book) {
                    $query->where('book_id', $book->id);
                });
        })
        ->exists();
    }
    public static function isexpire(Reservation $reservation){
        Log::info($reservation->expire_at);
        Log::info( $reservation->expire_at->isFuture());
        if($reservation->status == 'active' && !($reservation->expire_at->isFuture())){
            Log::info('should expire');
            self::updatestatus($reservation , 'cancelled');
            return true;
        }
        return false;
    }
    public static function getReservations(User $user){
        return $user->reservations()->orderBy('status')->orderBy('updated_At');
    }
    public static function getReservations_bystatus(User $user , string $status){
        if($status == 'active'){
            foreach($user->reservations->where('status','=','active') as $r){
                self::isexpire($r);
            }
        }
        return $user->reservations()->where('status' ,'=',$status)->orderBy('created_at', 'desc')->get();
    }
   private static function generateUniqueCode(){
        do {
            $code = strtoupper(Str::random(10));

            $exists = Reservation::whereIn('status', ['active'])
                ->where('reservation_code','=', $code)
                ->exists();
        } while ($exists);

        return $code;
    }

    public static function create_reservation(User $user){
        $re = Reservation::create([
            'user_id' => $user->id,
            'reservation_code' => self::generateUniqueCode(),
            'status' => 'active',
            'expired_at'=> now()->addHours(2)
        ]);
        reservation_expire::dispatch($re)->delay(now()->addHours(2));
        return $re;
    } 
    public static function getbycode(string $code){
        $r = Reservation::where('status','=','active')->where('reservation_code','=',$code)->first();
        if($r == null)
            return null;
        if(!self::isexpire($r))
            return $r;
        return null;
    }
    public static function updatestatus(Reservation $reservation , string $value): bool{
        return $reservation->update(['status'=> $value]);
    }
    
    public static function destroy(Reservation $reservation){
        return $reservation->delete();
    }

}
