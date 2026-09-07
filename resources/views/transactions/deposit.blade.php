@extends('layouts.main')
@section('title', 'Transactions')

@section('content')

You have {{ $money }} ₸

Add money

<form action="{{ route('transactions.addDeposit') }}" method="POST">
    @csrf
        <label class="form-label" for="money">Add money</label>
        <input class="form-input" type="number" placeholder="Input sum" name ="money" id="money" value="1000">
        <button class="btn btn-primary" type="submit">Add</button>

</form>

@endsection