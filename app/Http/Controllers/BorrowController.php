<?php

namespace App\Http\Controllers;

use App\Jobs\borrow_expire;
use App\Models\Borrow;
use App\Models\Fine;
use App\Models\Reservation;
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
        if($reservation == null || $reservation->count() == 0){
            return back()->withErrors(['code'=>'invalid code or expire']);
        }else if($reservation->user->national_id != hash('sha256',$data['national_id']) ){
            return back()->withErrors(['national_id'=> 'invalid user']);
        }
        
        $items = Reservaion_itemService::getByReservation($reservation);

        $items = $items->filter(function ($item){
            return $item->borrowed == false;
        });

        return view('librarian.borrow_items',compact('items'));
    }
    public function borrow(Reservation $reservation){
        $items = Reservaion_itemService::getByReservation($reservation);
        try{
            foreach($items as $item){
                $br = BorrowService::create($item, $item->cart_item->due_at);
                $end = Carbon::parse($br->due_at)->endOfDay();
                borrow_expire::dispatch($br)->delay($end);
                Reservaion_itemService::borrow_item($item);
            }
        ReservaionService::updatestatus($items->first()->reservation, 'completed');
        return back()->with(['success'=>'items borrowed']);
        }catch (Exception $e) {
        Log::error('Borrowing Error: ' . $e->getMessage());
        return back()->with(['error' => 'Something went wrong']);
        }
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
        $borrows =  BorrowService::getnot_resieved($user);
        return view('librarian.borrow_return',compact('borrows'));
    }
    public function return_book($id, Request $request){
        $data = $request->validate([
            'status' => 'required|string|in:return,lost,damaged'
        ]);

        Log::info('status: ' . $data['status']);

        $borrow = BorrowService::get_by_id($id);
        if ($borrow === null) {
            return response()->json(['message' => 'Borrow not found'], 404);
        }

        Log::info('borrow: ' . $borrow->id);

        try {
            // Normalize status
            if ($data['status'] === 'return') {
                $data['status'] = $borrow->status === 'late' ? 'late' : 'returned';
            }

            // Handle fines
            if ($data['status'] === 'lost') {
                FineService::create_fine(
                    $borrow,
                    "You lost the book: {$borrow->reservation_item->cart_item->book->title}",
                    1.2
                );
            } elseif ($data['status'] === 'damaged') {
                FineService::create_fine(
                    $borrow,
                    "You damaged the book: {$borrow->reservation_item->cart_item->book->title}",
                    1
                );
            } elseif ($data['status'] === 'returned') {
                // Only increase stock if the book is actually returned
                BookService::increase_decrease_book($borrow->reservation_item->cart_item->book, true);
            }

            // Set returned date
            $data['returned_date'] = now();

            // Save changes once
            BorrowService::update($borrow, $data);

            return response()->json(['message' => 'Book returned successfully']);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return response()->json(['message' => 'Something went wrong'], 500);
        }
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