<?php

namespace App\Http\Controllers;
use App\Http\Requests\RegisterRequest;
use App\Services\CartService;
use Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

use Illuminate\Http\Request;
use Log;
use function Laravel\Prompts\alert;

class RegisterController extends Controller
{
    public function store(RegisterRequest $request){
        $data = $request->input('user');
        
        // dd($data);
        $user = User::create([
            'fname'   => $data['fname'] ,
            'lname'   =>  $data['lname'],
            'email'    => $data['email'],
            'national_id' =>hash('sha256',$data['national_id']),
            'role' => 'member',
            'phone'    => $data['phone'],
            'gender'   => $data['gender'],
            'password' => hash('sha256',$data['password']),
            
        ]);
        try{
            if(CartService::createCart($user) != null){
                Log::error('cant create cart for user '.$user->id);
            }
            auth()->login($user);
            return redirect('/home');
        }
        catch(\Exception $e){
            return redirect('/register')->withErrors(['error' => 'Registration failed. Please try again.']);
        }
        
        
    }
    public function show(){
        return view('account.registration');
    }
}
