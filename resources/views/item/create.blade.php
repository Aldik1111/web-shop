@extends('layouts.main')

@section('title', 'Items')


@section('content')
    
    @section('button')
    Create
    @endsection

    @section('route')
        {{route('item.store')}}
    @endsection

@include('layouts.item_form')

@endsection