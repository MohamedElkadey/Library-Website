<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\Cart_itemService;
use App\Services\CartService;
use App\Services\ReservaionService;
use App\Services\Reservaion_itemService;
use Exception;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cart;
use function Laravel\Prompts\alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReservationController extends Controller
{
    public function start_reservation(Cart $cart){
        // $cart = CartService::get_cart_by_id($cart);
        // if($cart == null ){
        //     return back()->withErrors(['reservation' =>'Cart is Empty']);

        // }

        $items = Cart_itemService::getbyCart($cart);
        if($items->isEmpty())
            return back()->withErrors(['reservation' =>'Cart is Empty']);

        $reservation = ReservaionService::create_reservation(Auth::user());

        foreach($items as $item){
            if(now()->between($item->updated_at , $item->due_at )){
                
                try{
                    Reservaion_itemService::addItem($reservation , $item , Auth::user());
                }
                catch(Exception $e) {
                    Log::error($e->getMessage());
                    ReservaionService::destroy($reservation);
                    return back()->withErrors(['cart_item' =>'Book ' . $item->book->title . ' return date expire']);    
                }
            }
            else{                
                ReservaionService::destroy($reservation);
                return back()->withErrors(['cart_item' =>'Book ' . $item->book->title . ' return date expire']);
            }
        }
        CartService::closecart($cart);
        return redirect('/home')->with(['success' => 'reservation applayed check reservation to ge code ' ]);
        
    }

    public function index(){
        return Reservation::with(['user', 'book'])->latest()->paginate(20);
    }
    public function get_reservations_of_user(){
        $user = Auth::user();
        if($user){
            $reservations =  ReservaionService::getReservations($user)->paginate(20);
        }
        else{
            $reservations = null;
        }
        return view('reservations',compact('reservations'));
    }
    public static function geitems_in_reservaion(Reservation $reservation){
        if($reservation == null)
            return back()->with(['massage'=> 'invalive reservaion' ]);
        $items = Reservaion_itemService::getByReservation($reservation)->pluck('cart_item_id');
        $items = Cart_itemService::get_items_by_id($items);
        return view('reservation_books',compact('items'));
    }
    public function store(Request $request){
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'reserved_at' => 'required|date',
            'status' => 'required|string',
        ]);

        if(Reservation::create($data))
            return back()->with('success','Reservation created');
        
        else
            return back()->with('error','Failed to create reservation');
    }
    public function show(Reservation $reservation){
        return $reservation->load(['user', 'book']);
    }
    public function cancel(Reservation $reservation){
        $reservation->status = 'canceled';
        if($reservation->save())
            return back()->with('success','Reservation canceled');
        
        else
            return back()->with('error','Failed to cancel reservation');
    }
    
}
