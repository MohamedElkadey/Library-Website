@extends('layout')
@section('title','search')
@section('content')
@php /** @var \Illuminate\Support\Collection|\App\Models\Book[] $books */ 
$searched = false;
@endphp
    {{-- {{dd( $categories->count())}} --}}
    @if ( $categories->count())
        <x-categok-box :title="'Categories'" :categories="$categories" :pigrate="true" :text="'category'"  />

    @endif
    @if ( $authors->count())
        <x-categok-box :title="'Authors'" :categories="$authors" :pigrate="true" :text="'author'"  />
    
    @endif
    @if ($books->count())
        <x-book-box :title="'Books'" :books="$books" :pigrate="true"   />

    @endif
    @if ((!$books->count())&&(! $authors->count())&&(!$categories->count()))
        <div style="background-color: rgb(142 132 132 / 47%);margin:10px;padding: 8px;">
            <h4>No Reasults</h4>
        </div>
    @endif
    
@endsection