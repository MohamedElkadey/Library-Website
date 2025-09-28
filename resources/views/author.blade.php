@extends('layout')
<style>
    .maindiv{
        padding: 15px;
    }
</style>
@section('title','Author')
@section('content')

<div class="maindiv">
    <h2>{{$author->name}}</h2>
    <p>{{$author->bio}}</p>
</div>
@php /** @var \Illuminate\Support\Collection|\App\Models\Book[] $books */ @endphp
    @include('books_card',[$books,$title ='Related',$pigrate =true])

@endsection