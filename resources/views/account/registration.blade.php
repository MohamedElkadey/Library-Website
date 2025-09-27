@extends('layout')
@section("title", "Registration")

<link rel="stylesheet" href="{{asset('css/formpage.css')}}">

@section('content')
    <div class="pic">
        <img src="https://colorlib.com/etc/regform/colorlib-regform-7/images/signin-image.jpg" alt="pic">
    </div>

    <div class="form">
        <h3>Registration</h3>
        <form action="/register" method="POST" >
            @csrf
            <div class="inputdiv">
                <input type="text" id="fname" name="user[fname]" value="{{ old('user.fname') }}" placeholder=" " required autocomplete="name">
                <label for="fname">First Name</label>
                @error('user.fname')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="inputdiv">
                <input type="text" id="lname" name="user[lname]" value="{{ old('user.lname') }}" placeholder=" " required>
                <label for="lname">Last Name</label>
                @error('user.lname')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="inputdiv">
                <input type="email" id="email" name="user[email]" value="{{ old('user.email') }}" placeholder=" " required>
                <label for="email">Email</label>
                @error('user.email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <div class="inputdiv">
                <input type="text" id="national_id" name="user[national_id]" value="{{ old('user.national_id') }}" placeholder=" " required>
                <label for="national_id">National ID</label>
                @error('user.national_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="inputdiv">
                <input type="text" id="phone" name="user[phone]" value="{{ old('user.phone') }}" placeholder=" " required>
                <label for="phone">Phone</label>
                @error('user.phone')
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

            <div class="inputdiv">
                <input type="password" id="cpassword" name="user[password_confirmation]" placeholder=" " required>
                <label for="cpassword">Confirm Password</label>
                @error('user.password_confirmation')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="radio">
                <input type="radio" id="male" name="user[gender]" value="male" @checked(old('user.gender') === 'male') required>
                <label for="male">Male</label>

                <input type="radio" id="female" name="user[gender]" value="female" @checked(old('user.gender') === 'female') required>
                <label for="female">Female</label>
            </div>
            @error('user.gender')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="submit-btn">Register</button>
        </form>
    </div>
@endsection
