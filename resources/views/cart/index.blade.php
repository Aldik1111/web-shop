@extends('layouts.main')
@section('title', 'Cart')

@section('content')

@if($cart->isEmpty())
Nothing here
@else
<div class="cart" id="cart">
    @foreach($cart as $i)

    <a class="cart-item-link" href="{{route('item.show', $i->item->id)}}">
        <div class="cart-item">

    <div class="cart-image">
        <img src="{{ asset('storage/' . $i->item->image) }}"
             alt="{{ $i->item->name }}">
    </div>
    </a>
    <a class="cart-item-link" href="{{route('item.show', $i->item->id)}}">

    <div class="cart-info">
        <h2 class="cart-name">
            {{ $i->item->name }}
        </h2>

        <p class="cart-description">
            {{ $i->item->description }}
        </p>
        
    </div>
    </a>

    <div class="cart-price">
        {{ $i->item->price }} ₸
    </div>

    <div class="cart-quantity">

        <form class="inline-form qty-form" method="POST" action="{{ route('cart.decrease', $i->id) }}"
            x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
            @csrf
            @method('PATCH')

            <button type="submit" class="qty-btn">−</button>
        </form>

        <h2 class="qty-value">{{ $i->quantity }}</h2>

        <form class="inline-form qty-form" method="POST" action="{{ route('cart.increase', $i->id) }}"
            x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
            @csrf
            @method('PATCH')

            <button type="submit" class="qty-btn">+</button>
        </form>

    </div>

    <div class="cart-total">
        {{ $i->item->price * $i->quantity }} ₸<br/>
        <form class="inline-form cart-buy-form" action={{route('order.addCart', $i->id)}} method="POST"
            x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting = true">
            @csrf
            <button class="btn btn-buy" type="submit">Buy</button></form>
    </div>


</div>
    @endforeach
    {{$sum}}
    <form action="{{ route('order.cartAll') }}" method="POST">
        @csrf
        <button type='submit'>Buy All</button>
    </form>
</div>
@endif
@endsection