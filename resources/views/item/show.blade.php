@extends('layouts.main')
@section('title', 'Items')

@section('content')
<div class="show_item" id="item-detail">
    @if(session('error'))
        <div class="show-alert">
            {{session('error')}}
            
        </div>
    @endif
    <div class="item_image">
        <img class="item-detail-photo" src="{{ asset('storage/' . $items->image) }}" alt="{{ $items->name }}">
    </div>
    <div class="item_info">
        <h1 class="item-title"> {{ $items -> name }}</h1>
        <p class="item-desc"> {{ $items -> description }}</p>
        <h3 class="item-price"> {{ $items -> price }}</h3>
        <strong><p class="item-stock"> {{ $items -> stock }}</p></strong>
    </div>

    @if(auth()->user()?->isUser())
    <div class="item-buy-actions">
        @if($items->stock>0)
        <form class="inline-form item-action-form" action="{{route('cart.add', $items->id)}}" method = "POST"
            x-data="{submitting:false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
            @csrf
            <button class="btn btn-cart">Add to cart</button>
        </form>
        <form class="inline-form item-action-form" action="{{route('order.add', $items->id)}}" method = "POST"
            x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
            @csrf
            <button class="btn btn-order">Order now</button>
        </form>
        @endif
    </div>
    @endif


    @auth
        @can('update', $items)
            <div class="actions">
                <H2 class="item-owner-title"> Its your item! </H2><br>
                <small>
                    <form class="inline-form item-action-form" action="{{route('item.edit', $items->id)}}" method="GET">
                    @csrf
                        <button class="btn btn-edit" type="submit">edit</button>
                    </form><br>


                    <form class="inline-form item-action-form" action="{{route('item.delete', $items->id)}}" method="POST"
                    x-data="{submitting:false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-delete" type="submit">delete</button>
                    </form></small>
            </div>
        @endcan

    @endauth
</div>
@endsection