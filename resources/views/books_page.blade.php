@extends('layout')
@section('title','Books')
<style>
    .radio-group{
        margin: 10px 0;
    }
    .radio-group input[type="radio"] {
        margin-right: 5px;
    }
    .radio-group label {
        margin-right: 15px;
    }
</style>
@section('content')
<h5>Filter</h5>
<form action="/books" method="GET" >
    <div class="radio-group">
            <input type="radio" id="asc" name="sort" value="asc"  {{ request('sort') === 'asc' ? 'checked' : '' }}>
            <label for="asc">Ascending</label>
            <input type="radio" id="desc" name="sort" value="desc" {{ request('sort') === 'desc' ? 'checked' : '' }} >
            <label for="desc">Descending</label>
            @error('sort')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        <div class="radio-group" >
            <input type="radio" id="title" name="by" value="title" {{ request('by') === 'title' ? 'checked' : '' }}  >
            <label for="title">By Title</label>
            <input type="radio" id="year" name="by" value="year" {{ request('by') === 'year' ? 'checked' : '' }} >
            <label for="year">By Publish Year</label>
            @error('by')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="btn btn-success">Filter</button>
        <a class="btn btn-secondary" href="/books">Clear</a>
</form>
@php /** @var \Illuminate\Support\Collection|\App\Models\Book[] $books */ @endphp
@include('books_card',[$books , $title = 'Books',$pigrate = true])

@endsection