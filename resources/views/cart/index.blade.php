@extends('layouts.main')
@section('title', 'Cart')

@section('content')

<div class = "cart">
    @foreach($cart as $i)

    <a href="{{route('item.show', $i->item->id)}}">
        <div class="cart-item">

    <div class="cart-image">
        <img src="{{ asset('storage/' . $i->item->image) }}"
             alt="{{ $i->item->name }}">
    </div>
    </a>
    <a href="{{route('item.show', $i->item->id)}}">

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

        <form method="POST" action="{{ route('cart.decrease', $i->id) }}"
            x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
            @csrf
            @method('PATCH')

            <button type="submit" class="cart-button">−</button>
        </form>

        <h2>{{ $i->quantity }}</h2>

        <form method="POST" action="{{ route('cart.increase', $i->id) }}"
            x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
            @csrf
            @method('PATCH')

            <button type="submit" class="cart-button">+</button>
        </form>

    </div>

    <div class="cart-total">
        {{ $i->item->price * $i->quantity }} ₸<br/>
        <form action={{route('order.addCart', $i->id)}} method="POST"
            x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting = true">
            @csrf
            <button type="submit">Buy</button></form>
    </div>


</div>
    @endforeach
    {{$sum}}
    Buy all
</div>
@endsection