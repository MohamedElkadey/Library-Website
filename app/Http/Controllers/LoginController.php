<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User_recommended;
use App\Services\user_recommendService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()  {
        return view('account.login');
    }

    public function getin(LoginRequest $request){
        $input = [
            'email' => $request->input('user.email'),
            'password' => hash('sha256', $request->input('user.password')),
        ];
        if(Auth::attempt($input)){
            
            $request->session()->regenerate();
            return redirect()->intended('/home');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('user.email');
    }
}
