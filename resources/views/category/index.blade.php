@extends('layouts.main')
@section('title', 'Categories')

@section('content')
<div class="categories">
    @foreach ($categories as $category)
    <a href={{route('categories.show', $category->id)}}>
    <div class="category">
        <h1> {{$category->name}} </h1>
        <h3> {{$category->description }} </h3>
    </div>
    </a>
    @endforeach
</div>
@endsection