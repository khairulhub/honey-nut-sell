@extends('layouts.app')

@section('title', __('messages.all_products'))

@section('content')
<div class="container-x py-8">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-display text-3xl font-bold text-honey-800">{{ __('messages.all_products') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $products->total() }} {{ __('messages.all_products') }}</p>
        </div>

        <form method="GET" class="flex flex-wrap gap-2 items-center">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('messages.search_placeholder') }}"
                   class="input-field !py-2 w-48">
            <select name="category" class="input-field !py-2 w-44">
                <option value="">{{ __('messages.filter_category') }}</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name() }}</option>
                @endforeach
            </select>
            <select name="sort" class="input-field !py-2 w-44">
                <option value="latest"    @selected(request('sort', 'latest') === 'latest')>{{ __('messages.sort_latest') }}</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>{{ __('messages.sort_price_asc') }}</option>
                <option value="price_desc"@selected(request('sort') === 'price_desc')>{{ __('messages.sort_price_desc') }}</option>
                <option value="name"      @selected(request('sort') === 'name')>{{ __('messages.sort_name') }}</option>
            </select>
            <button type="submit" class="btn-primary !py-2">Filter</button>
        </form>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
        @forelse($products as $product)
            @include('partials.product-card')
        @empty
            <div class="col-span-full text-center py-16 text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto mb-3 text-cream-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                <p>{{ __('messages.no_products') }}</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>
@endsection
