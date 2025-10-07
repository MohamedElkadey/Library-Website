@extends('layout')
<style>
.hero {
    align-items: center;
    justify-content: center;
    display: flex;
    flex-direction: column;
    width: 100%;    
    height: 400px;
    background: linear-gradient(rgba(69, 69, 69, 0.7), rgba(0, 0, 0, 0.7)), url('/storage/hero background.png');
    background-size: cover;
    background-position: center;
    color: white;
    padding-bottom: 50px; 
    margin: 60px 0px 0px 0px ;
}



</style>
@section("title", "Home")

<div class="hero">
    <h1>Welcome to Our Library</h1>
    <p>Discover a world of knowledge and adventure.</p>
</div>

@section('content')
{{-- {{dd(now()  , ' ' , time() , ' ' , now()->isF)}} --}}
@php /** @var \Illuminate\Support\Collection|\App\Models\Book[] $books */ @endphp

@if($recommended != null && $recommended->count())
{{-- string $title , $books , bool $pigrate --}}
{{-- [$books = $recommended , $title = 'Recommended Books',$pigrate = true] --}}
    <x-book-box :title="'Recommended Books'" :books="$recommended" :pigrate="true"   />
@endif

<x-book-box :title="'Recently Books'" :books="$books" :pigrate="false"   />

@endsection

@section('left-section')
@endsection





{{-- 
logo    home    about     books     search    (register login , account logout) 
                                    # -> (register login , account logout) search books categories Borrow list history settings   --}}



