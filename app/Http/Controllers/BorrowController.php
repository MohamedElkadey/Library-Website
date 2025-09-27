<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use Illuminate\Http\Request;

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