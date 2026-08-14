@extends('layouts.main')
@section('title', 'Items')

@section('content')
<div class="show_item">
    @if(session('error'))
        <div>
            {{session('error')}}
            
        </div>
    @endif
    <div class="item_image">
        <img src="{{ asset('storage/' . $items->image) }}" alt="{{ $items->name }}">
    </div>
    <div class="item_info">
        <h1> {{ $items -> name }}</h1>
        <p> {{ $items -> description }}</p>
        <h3> {{ $items -> price }}</h3>
        <strong><p> {{ $items -> stock }}</p></strong>
    </div>

    @if(auth()->user()?->isUser())
    <div>
        @if($items->stock>0)
        <form action="{{route('cart.add', $items->id)}}" method = "POST">
            @csrf
            <button>Add to cart</button>
        </form>
        <form action="{{route('order.add', $items->id)}}" method = "POST">
            @csrf
            <button>Order now</button>
        </form>
        @endif
    </div>
    @endif


    @auth
        @can('update', $items)
            <div class="actions">
                <H2> Its your item! </H2><br>
                <small><a href = "{{ route('item.edit', $items->id) }}">update</a><br>
                <a href = "{{ route('item.delete', $items->id) }}">delete</a></small>
            </div>
        @endcan

    @endauth
</div>
@endsection