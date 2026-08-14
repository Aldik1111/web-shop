@extends('layouts.main')
@section('title', 'Items')

@section('content')
    
    @section('button')
    Edit
    @endsection

    @section('route')
        {{route('item.edit', $item->id)}}
    @endsection

@include('layouts.item_form')

@endsection