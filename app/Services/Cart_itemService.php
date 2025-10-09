<?php

namespace App\Services;
use App\Models\Cart;
use App\Models\Cart_item;
use App\Models\Book;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Log;

class Cart_itemService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }
    public static function getbyCart(Cart $cart ){
        return $cart->cart_items;
    }
    public static function get_item_by_id($item ){
        return Cart_item::where('id' , '=' , $item);
    }
    public static function get_items_by_id( $item ){
        return Cart_item::with('book')->whereIn('id',$item)->get();
    }
    public static function add_item(Cart $cart, Book $book, array $data){
        $item = [
            'cart_id' => $cart->id,
            'book_id' => $book->id,
            'due_at'  => $data['due_at'],
        ];

        try {
            $cartItem = Cart_item::create($item);
            return $cartItem;
        } catch (\Exception $e) {
            // الأفضل تعمل log هنا مش ترجع exception نفسه
            \Log::error('Add cart item failed: ' . $e->getMessage());
            return null;
        }
    }
    public static function incart(User $user,Book $book , Cart $cart = null ){
        if($cart == null)
            $cart = CartService::getopencart($user);
        if ($cart == null) {
                return false;
            }
        return $cart->cart_items()
                ->where('book_id','=', $book->id)->first();
    }

    public static function canadd(User $user,Book $book ){
        $item =self::incart($user,$book ) ;
        if($item)
            return ['status'=> false ,'massage' => 'in your cart' , 'cart' => $item] ;
        if(BorrowService::isborrow($user,$book) )
            return ['status'=> false ,'massage' => 'you borrow this book and doesnt return it'] ;
        if(ReservaionService::isreserve($user,$book) != null)
            return ['status'=> false ,'massage' => 'you have a reservation with this book'] ;
        return ['status' => true] ; 
    }

    public static function update(array $data, Cart_item $item){
        $item->update($data);
        return $item;
    }

    public static function delete(Cart_item $item){
        $item->delete();
    }
}
