@extends('layout')
@section('title','Categories')
@section('content')
    <x-categok-box :title="'Categories'" :categories="$categories" :pigrate="true" :text="'category'"  />

@endsection