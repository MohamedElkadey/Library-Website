<?php

namespace App\Services;
use App\Models\Borrow;
use App\Models\Reservation_item;
use App\Models\User;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

use GuzzleHttp\Psr7\Query;

class BorrowService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public static function get_by_id($id){
        return Borrow::where('id' , '=' , $id)->first();
    }
    public static function getnot_resieved(User $user){
        return Borrow::where(function ($q) {
                  $q->where('status', '=','borrowed')
                  ->orWhere('status', '=','late');
            })
            ->whereHas('reservation_item',function($query) use($user){
                $query->where('user_id' , '=', $user->id);
            })
            ->orderBy('updated_at')->get();
    }

    public static function getbystatus(string $status){
        return Borrow::where('status' , '=' , $status)->latest()->get();
    }
    public static function create(Reservation_item $reservation_item , string $due_at){
        $data = [
            'emp_id' => Auth::id(),
            'reservation_item_id' => $reservation_item->value('id'),
            'borrow_date' =>now(),
            'due_at' => $due_at,
            'returned_date' =>null,
            'status' => 'borrowed',
        ];
        return Borrow::create($data);
    }
    public static function update(Borrow $borrow , array $data){
        return $borrow->update($data);
    }

    public static function isBorrow(User $user, Book $book){
        return Borrow::where(function ($q) {
                $q->where('status', 'borrowed')
                    ->orWhere('status', 'late');
                })
            ->whereNull('returned_date')
            ->whereHas('reservation_item', function ($query) use ($user, $book) {
                $query->where('user_id', $user->id)
                      ->whereHas('cart_item', function ($query) use ($book) {
                          $query->where('book_id', $book->id);
                      });
            })
            ->exists(); // returns true or false
    }


}
