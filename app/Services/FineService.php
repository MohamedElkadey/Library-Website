<?php

namespace App\Services;

use App\Jobs\fine_detector;
use App\Jobs\notifyUser;
use App\Models\Borrow;
use App\Models\Fine;
use App\Models\User;

class FineService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public static function create_fine(Borrow $borrow , string $reason ,float $price){
        $user = $borrow->reservation_item->user;
        $book = $borrow->reservation_item->cart_item->book;
        $fine =  Fine::create([
            'user_id'   =>$user->id,
            'borrow_id' =>$borrow->id,
            'amount'    => $price * ($book->price),
            'reason'    =>$reason,
            'paid'      =>false,
        ]);
        notifyUser::dispatch($user , 'you have fine becouse {$reason}' , 'fine_pending' , null);
        return $fine;
    }

    public static function paid(Fine $fine){
        return $fine->update(['paid' => true]);
    }
}
