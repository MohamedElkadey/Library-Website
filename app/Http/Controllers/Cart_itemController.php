<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Cart;
use App\Models\Cart_item;
use App\Services\Cart_itemService;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class Cart_itemController extends Controller
{
    public function delete( $cart_item){
        // dd($cart_item);
        $item = Cart_itemService::get_item_by_id($cart_item)->first();
        if($item )
            Cart_itemService::delete($item);
        return back();
    }
    public function add_item(Request $request , Cart $cart , Book $book){
        if ($cart->status !== 'open') {
            return redirect()->back()->withErrors(['cart' => 'This cart is not open for new items.']);
        } 
        if($book->available_copies < 1){
            return redirect()->back()->withErrors(['book' => 'This book not avilable.']);
        }
        $data = $request->validate([
            'due_at' => [
            'required',
            'date',
            'after:today',
            'before_or_equal:' . now()->addWeekdays(2)->toDateString(),
        ],
    ]);
        Cart_itemService::add_item($cart,$book,$data);
    }

    public function update_item(Request $request , Cart_item $cart_item){
        $new_date = $request->validate([
            'due_at' => [
                'required',
                'date',
                'after:today',
                'before_or_equal:' . now()->addWeekdays(2)->toDateString(),
            ]
        ]);
        Cart_itemService::update($new_date , $cart_item);
    }
}
