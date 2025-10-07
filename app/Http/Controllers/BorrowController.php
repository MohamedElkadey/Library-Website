<?php

namespace App\Http\Controllers;

use App\Jobs\borrow_expire;
use App\Models\Borrow;
use App\Models\Fine;
use App\Models\User;
use App\Models\Book;
use App\Services\BookService;
use App\Services\BorrowService;
use App\Services\FineService;
use App\Services\Reservaion_itemService;
use App\Services\ReservaionService;
use Exception;
use Faker\Calculator\Isbn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Log;

class BorrowController extends Controller
{
    public function index(){
        return Borrow::with(['user', 'book'])->latest()->paginate(20);
    }
    public function store(Request $request){
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'status' => 'required|string',
            'return_date' => 'nullable|date|after_or_equal:borrow_date',
        ]);

        if(Borrow::create($data))
            return back()->with('success','Borrow record created');
        
        else
            return back()->with('error','Failed to create borrow record');
    }
    public function start_borrow_by_code(Request $request){
        $data = $request->validate([
            'national_id'   => [
                'required',
                'digits:14',
                'unique:users,national_id',
                function ($attribute, $value, $fail) {
                    $c = substr($value, 0, 1);
                    if ($c == '2') {
                        $year = '19' . substr($value, 1, 2);
                    } elseif ($c == '3') {
                        $year = '20' . substr($value, 1, 2);
                    } else {
                        $fail('Invalid National ID.');
                        return;
                    }
                    $month = substr($value, 3, 2);
                    $day = substr($value, 5, 2);
                    $birthddate = Carbon::createFromDate($year, $month, $day);
                    if($birthddate->isFuture() || $birthddate->year <= now()->year - 100 ){ 
                        $fail('Invalid National ID.');
                    }
                },
            ],
            'code'  => 'required|string|size:10'
        ]);
        
        $reservation =  ReservaionService::getbycode($data['code']);
        // dd($reservation);
        if($reservation == null || $reservation->count() == 0){
            return back()->withErrors(['code'=>'invalid code or expire']);
        }else if($reservation->user->national_id != hash('sha256',$data['national_id']) ){
            return back()->withErrors(['national_id'=> 'invalid user']);
        }
        
        $items = Reservaion_itemService::getByReservation($reservation);
        
        return view('librarian.borrow_items',compact('items'));
        
        
        // return view('')
    }
    public function borrow_item($items){
        try{
        foreach($items as $item){
                $br = BorrowService::create($item ,$item->cart_item->due_at );
                borrow_expire::dispatch($br)->delay($item->cart_item->due_at);
                Reservaion_itemService::borrow_item($item);
            }
        }catch(Exception $e){
            Log::error($e->getMessage());
            return back()->withErrors(['error' => 'something wrong']);
        }
        ReservaionService::updatestatus($items->first->reservation,'completed');
    }
    public function get_borrowed_books(Request $request){
        $data = $request->validate([
            'national_id'   => [
                'nullable',
                'digits:14',
                'unique:users,national_id',
                function ($attribute, $value, $fail) {
                    $c = substr($value, 0, 1);
                    if ($c == '2') {
                        $year = '19' . substr($value, 1, 2);
                    } elseif ($c == '3') {
                        $year = '20' . substr($value, 1, 2);
                    } else {
                        $fail('Invalid National ID.');
                        return;
                    }
                    $month = substr($value, 3, 2);
                    $day = substr($value, 5, 2);
                    $birthddate = Carbon::createFromDate($year, $month, $day);
                    if($birthddate->isFuture() || $birthddate->year <= now()->year - 100 ){ 
                        $fail('Invalid National ID.');
                    }
                },
            ]
        ]);
        $user = User::where('national_id' , '=',hash('sha256',$data['national_id']))->first();
        if($user == null || $user->count() == 0){
            return back()->withErrors(['error' => 'unvalid national id']);
        }
        $brs =  BorrowService::getbystatus($user);
    }
    public function return_book(Borrow $borrow , Request $request){
        $data = $request->validate([
            'status'    =>'string|in:return,lost,damaged'
        ]);
        
        if($data['status'] == 'lost'){
            BorrowService::update($borrow , $data);
            FineService::create_fine($borrow ,'You lost the book: {$borrow->reservation_item->cart_item->book->title}',1.2);

        }
        else if($data['status'] == 'damaged'){
            BorrowService::update($borrow , $data);
            FineService::create_fine($borrow ,'You lost the book: {$borrow->reservation_item->cart_item->book->title}',1);
        }
        else{
            BookService::increase_decrease_book($borrow->reservation_item->cart_item->book , true);
        }
        return back()->with(['success' => 'returned']);
    }
}

/*
if it from 

check if it avilable  function return true or false 
add borrow in table with ( user_id , book_id , borrow_date -> now() ,
 return_date -> gtn this day , due_at -> null , status -> borrowed) )
function to reduce avillable by num



user borrow in library 
                        -> without reservation

                        -> with reservation

*/