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
        <form action="{{route('cart.add', $items->id)}}" method = "POST"
            x-data="{submitting:false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
            @csrf
            <button>Add to cart</button>
        </form>
        <form action="{{route('order.add', $items->id)}}" method = "POST"
            x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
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
                <small>
                    <form action="{{route('item.edit', $items->id)}}" method="GET">
                    @csrf
                        <button type="submit">edit</button>
                    </form><br>


                    <form action="{{route('item.delete', $items->id)}}" method="POST"
                    x-data="{submitting:false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
                        @csrf
                        @method('DELETE')
                        <button type="submit">delete</button>
                    </form></small>
            </div>
        @endcan

    @endauth
</div>
@endsection