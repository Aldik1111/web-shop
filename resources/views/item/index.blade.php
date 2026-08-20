@extends('layouts.main')
@section('title', 'Items')

@section('content')

<h1>search</h1>

<div>
@if(session('success'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-transition
        class="mb-4 rounded-md bg-green-100 border border-green-300 p-4 text-green-800 flex justify-between items-center"
        role="alert"
    >
        <span>{{ session('success') }}</span>
        <button type="button" @click="show = false" class="text-green-800 font-bold ml-4">
            ×
        </button>
    </div>
@endif
</div>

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