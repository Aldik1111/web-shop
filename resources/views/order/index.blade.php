@extends('layouts.main')
@section('title', 'Order')

@section('content')

@if($orderItems->isEmpty())
    Nothing here
@endif

<div class="cart orders" id="orders">

    @foreach($orderItems as $i)

    <a class="cart-item-link" href="{{route('item.show', $i->item->id)}}">
        <div class="cart-item order-item">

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

    <div class="cart-price order-meta">
        {{ $i->per_price }} ₸
        <br/>
        {{ $i->quantity }} quantity
        <br/>
        {{ $i->status }}
    </div>

    <div class="cart-quantity order-actions">

        @if(auth()->user()->isUser())
            @if($i->isCancelable())
            <form class="inline-form order-action-form" method="POST" action="{{ route('order.delete', $i->id) }}"
                x-data="{submitting:false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete_order_button order-btn order-btn-delete">Delete</button>
            </form>
            @endif
        @endif
        
        @if(auth()->user()->isStore())
            @if($i->isPending())
                <form class="inline-form order-action-form" method="POST" action="{{ route('order.processing', $i->id) }}"
                    x-data="{submitting:false}" @submit="if (submitting) $event.preventDefault();submitting = true">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="delete_order_button order-btn order-btn-process">process</button>
                </form>
            @endif

            @if($i->isProcessing())
            <form class="inline-form order-action-form" method="POST" action="{{ route('order.complete', $i->id) }}"
                x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting = true">
                @csrf
                @method('PATCH')
                <button type="submit" class="delete_order_button order-btn order-btn-complete">complete</button>
            </form>
            @endif

            @if($i->isCancelable())
            <form class="inline-form order-action-form" method="POST" action="{{ route('order.cancel', $i->id) }}"
                x-data="{submitting: false}" @submit="if (submitting) $event.preventDefault(); submitting=true">
                @csrf
                @method('PATCH')
                <button type="submit" class="delete_order_button order-btn order-btn-cancel">cancel</button>
            </form>
            @endif
        @endif
        


    </div>
 
    <div class="cart-total">
        {{ $i->per_price * $i->quantity }} ₸
    </div>




</div>
    @endforeach
</div>
@endsection