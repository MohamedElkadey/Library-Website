@extends('layout')
<link rel="stylesheet" href="{{asset('css/formpage.css')}}">

@section('title' , 'Login')

@section('content')
    <div class="pic">
        <img src="https://colorlib.com/etc/regform/colorlib-regform-7/images/signin-image.jpg" alt="pic">
    </div>

    <div class="form">
        <h3>Login</h3>
        <form action="/login" method="POST">
            @csrf

            <div class="inputdiv">
                <input type="email" id="email" name="user[email]" value="{{ old('user.email') }}" placeholder=" " required>
                <label for="email">Email</label>
                @error('user.email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="inputdiv">
                <input type="password" id="password" name="user[password]" placeholder=" " required>
                <label for="password">Password</label>
                @error('user.password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="submit-btn">Login</button>


@endsection
