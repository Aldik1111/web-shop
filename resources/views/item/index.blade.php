@extends('layouts.main')
@section('title', 'Items')

@section('content')


<form class="search-form" id="catalog-search-form" action="{{route("item.search")}}" method="GET">
    <input class="search-input" type="search" name="search" id="catalog-search" value="{{$search ?? ''}}"
    onsearch="if (this.value === '') window.location='{{route('item.index')}}'">
    <input class="search-submit" type="submit" value="Search">
</form>

<form action="{{route("item.sort")}}" method="GET">
    <select name="sort" id="sort">
        <option value="price_asc">Price asc</option>
        <option value="price_desc">Price desc</option>
    </select>
    <button type="submit">Sort</button>
</form>

@if($items->isEmpty())
    Nothing found
    @if(!empty($search))
        by query {{$search}}
    @endif
@else

<div class="items" id="catalog">
    @foreach($items as $i)
    <a class="item-link" href="{{route('item.show', $i->id)}}">
        <div class="item">  
                <img class="item-thumb" src="{{ asset('storage/' . $i->image) }}" alt="{{ $i->name }}">
                <h2 class="item-name">{{ $i -> name }}</h2>
                <h2 class="item-description">{{ $i -> description }}</h2>
        </div>
    </a>
    @endforeach
</div>
@endif

<div class="pagination-wrap">
     {{ $items->links() }}
</div>
@endsection