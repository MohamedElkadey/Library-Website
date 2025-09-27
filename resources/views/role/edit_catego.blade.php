@extends('layout')
<link rel="stylesheet" href="{{asset('css/formpage.css')}}">
<style>
    .container{
        display: flex;
        flex-direction: column;
        align-items: center;
    }
</style>
@section("title", "Add Category")
@section('content')
    <h1>Add Category Page</h1>
    <form action="{{ url('/update-category', $category->id) }}"  method="POST">
        @csrf
        <div class="inputdiv">
            <input type="text" id="naem" name="name" value="{{ old('name', $category->name) }}" placeholder=" " required>
            <label for="name">Name</label>
            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        
        
        <button class="btn btn-primary" type="submit">Save Category</button>
        <button class="btn btn-warning" type="reset" onclick="window.location.reload()">Reset</button>
        <a class="btn btn-danger" href="/control-category">Cancel</a>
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
