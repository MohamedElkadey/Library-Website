@extends('layout')
@section('title','Categories')
@section('content')

@include('categories_card',['categories'=>$categories,'title'=>'Categories','pigrate'=>true,'text'=>'category'])
@endsection