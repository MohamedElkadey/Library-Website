<?php

namespace App\Services;
use App\Models\Cart;
use App\Models\Cart_item;
use App\Models\User;
use Log;
class CartService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public static function get_cart_by_id($cart){
        return Cart::where('id' , $cart);
    }
    public static function createCart(User $user){
        Log::info('start create cart');
        $cart = Cart::create([
            'user_id' => $user->id,
            'status' => 'open',
        ]);
        Log::info('create cart' . $cart->id . 'for user '. $user->id);

        return $cart;
    }
    public static function getopencart(User $user){
        /* return all carts what open for user or return false*/
        Log::info('get carts open '.$user->id);

        $opencart = Cart::where('user_id', $user->id)
                        ->where('status', 'open')->first();
        
        return $opencart;
    }
    public static function closecart(Cart $cart){
        $cart->status = 'comfirmed';
        return $cart->save();
        
    }
    public static function closeall(User $user){
        $carts = Cart::where('user_id','=' , $user->id)
            ->where('status','=','open')->get();
        foreach($carts as $cart){
            CartService::closecart($cart);
        }
        return;
    }
    
}
