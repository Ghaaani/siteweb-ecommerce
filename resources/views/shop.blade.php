@extends('client.layouts.app')

@section('title', 'Shop')
@section('meta', 'Browse the collection by category, name or price.')

@section('content')
<div id="page-content" class="page-wrapper section">
    <div class="shop-section mb-80">
        <div class="container">
            <div class="section-title text-start mb-30">
                <h1>All phones</h1>
                <p class="section-sub">Search by name, filter by category or sort by price. Every filter keeps its link, so you can share the result.</p>
            </div>
            <form action="{{ url('/shop') }}" method="GET" role="search" id="catalog-form">
                <label>Search products
                    <input type="search" id="shop-search" name="q" maxlength="150"
                           value="{{ request('q') }}" placeholder="Try “silver” or “pen”" autocomplete="off">
                </label>
                <label>Category
                    <select name="category" id="shop-category">
                        <option value="">All products</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Sort by
                    <select name="sort" id="shop-sort">
                        <option value="">Collection order</option>
                        <option value="price-asc" @selected(request('sort') === 'price-asc')>Price · low to high</option>
                        <option value="price-desc" @selected(request('sort') === 'price-desc')>Price · high to low</option>
                        <option value="name" @selected(request('sort') === 'name')>Name · A to Z</option>
                    </select>
                </label>
                <button type="submit" id="shop-search-btn">Apply</button>
                <a href="{{ url('/shop') }}">Clear filters</a>
            </form>
            <div id="catalog-results">
                @include('client.partials.catalog-grid')
            </div>
        </div>
    </div>
</div>
<script defer src="{{ asset('client/js/catalog.js') }}"></script>
@endsection
