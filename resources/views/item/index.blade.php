@extends('layouts.main')
@section('title', 'Items')

@section('content')

<h1>search</h1>


<div class = "items">
    @foreach($items as $i)
    <a href="{{route('item.show', $i->id)}}">
        <div class = "item">
                <img src="{{ asset('storage/' . $i->image) }}" alt="{{ $i->name }}">
                <h2>{{ $i -> name }}</h2>
                <h2>{{ $i -> description }}</h2>
        </div>
    </a>
    @endforeach
</div>

<div>
     {{ $items->links() }}
</div>
@endsection