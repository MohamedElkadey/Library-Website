@extends('layout')
@section('title','search')
@section('content')
@php /** @var \Illuminate\Support\Collection|\App\Models\Book[] $books */ 
$searched = false;
@endphp
    {{-- {{dd( $categories->count())}} --}}
    @if ( $categories->count())
        @include('categories_card',['categories'=>$categories,'title'=>'Categories','pigrate'=>true,'text'=>'category'])
    @endif
    @if ( $authors->count())
        @include('categories_card',['categories'=>$categories,'title'=>'Authors','pigrate'=>true,'text'=>'author'])
    
    @endif
    @if ($books->count())
        @include('books_card',[$books , $title = 'Books',$pigrate = true])
    @endif
    @if ((!$books->count())||(! $authors->count())||(!$categories->count()))
        <div style="background-color: rgb(142 132 132 / 47%);margin:10px;padding: 8px;">
            <h4>No Reasults</h4>
        </div>
    @endif
    
@endsection