@extends('layouts.main')
@section('title', 'Transactions')

@section('content')

You have {{ Auth::user()->money }} ₸

@if($transactions->isEmpty())
    Nothing here
@else
<div class="cart orders" id="transactions">
    @foreach($transactions as $t)
        <div class="cart-item order-item">
            <div class="cart-info">
                <h2 class="cart-name">
                    {{ $t->type->value }}
                </h2>
                <p class="cart-description">
                    from {{ $t->sender->name }}
                    to {{ $t->recepient->name }}
                </p>
            </div>

            <div class="cart-price order-meta">
                {{ $t->created_at }}
                @if($t->order_id)
                    <br/>
                    order #{{ $t->order->item->name }}
                @endif
            </div>

            <div class="cart-total">
                @if($t->recepient_id === auth()->id())
                    +{{ $t->amount }} ₸
                @else
                    −{{ $t->amount }} ₸
                @endif
            </div>
        </div>
    @endforeach
</div>
@endif

@endsection