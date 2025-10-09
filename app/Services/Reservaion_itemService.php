<?php

namespace App\Services;

use App\Models\Cart_item;
use App\Models\Reservation;
use App\Models\Reservation_item;
use App\Models\Cart;
use App\Models\User;
use App\Models\Book;
class Reservaion_itemService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public static function getByReservation(Reservation $reservation){
        return Reservation_item::where('reservation_id','=',$reservation->id)->get();
    }
    public static function addItem(Reservation $reservation , Cart_item $cart_item , User $user){
        BookService::increase_decrease_book($cart_item->book ,false);
        return Reservation_item::create([
            'user_id' => $user->id,
            'cart_item_id' => $cart_item->id,
            'borrowed' =>false,
            'reservation_id' => $reservation->id
        ]);
    }
    public static function addItemsInCart(Reservation $reservation ,Cart $cart){
        if($cart->status === 'open'){
            $cart_items = Cart_itemService::getbyCart($cart);
            foreach($cart_items as $item){
                self::addItem($reservation, $item, $cart->user);
            }
        }
    }
    public static function borrow_item(Reservation_item $item){
        $item->update([
            'borrowed' => true
        ]);
        $item->save();
    }
    public static function delete(Reservation_item $item){
        return $item->delete();
    }

}
