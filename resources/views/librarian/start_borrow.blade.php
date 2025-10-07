@extends('layout')
@section('title' , 'Borrow')
<link rel="stylesheet" href="{{ asset('css/control.css') }}">
@section('content')

<h3>Start Borrow</h3>
<form action="" method="POST">
    @csrf
    <div class="filterdiv" >
        <input type="text" name="national_id" value="{{ old('national_id') }}" placeholder="National ID" >
        @error('national_id')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
    <div class="filterdiv" >
        <input type="text" name="code" value="{{ old('code') }}" placeholder="code" >
        @error('code')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">Get</button>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

</form>


@endsection