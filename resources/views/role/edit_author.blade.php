@extends('layout')
<link rel="stylesheet" href="{{asset('css/formpage.css')}}">
<style>
    .container{
        display: flex;
        flex-direction: column;
        align-items: center;
    }
</style>
@section("title", "Add Author")
@section('content')
    <h1>Add Author Page</h1>
    <form action="{{ url('/update-author', $author->id) }}"  method="POST">
        @csrf
        <div class="inputdiv">
            <input type="text" id="naem" name="name" value="{{ old('name', $author->name) }}" placeholder=" " required>
            <label for="name">Name</label>
            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="inputdiv">
        <input type="text" name="bio" id="bio" value="{{old('bio',$author->bio)}}"   placeholder="" required>
            <label for="bio">Bio</label>
            @error('bio')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        
        <button class="btn btn-primary" type="submit">Save Author</button>
        <button class="btn btn-warning" type="reset" onclick="window.location.reload()">Reset</button>
        <a class="btn btn-danger" href="/control-authors">Cancel</a>
    </form>

        @if ($errors->any())
        <div style="background: #fdd; padding:10px; margin-top:20px;">
            <strong>Validation Errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
@endif

    </form> 
    
@endsection
