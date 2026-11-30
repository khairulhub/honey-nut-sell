@extends('layouts.app')

@section('title', $product->name())

@section('content')
<div class="container-x py-8">

    <nav class="text-sm text-gray-500 mb-4">
        <a href="{{ route('home') }}" class="hover:text-honey-600">{{ __('messages.nav_home') }}</a> /
        <a href="{{ route('shop.index') }}" class="hover:text-honey-600">{{ __('messages.nav_shop') }}</a> /
        @if($product->category)
            <a href="{{ route('shop.category', $product->category->slug) }}" class="hover:text-honey-600">{{ $product->category->name() }}</a> /
        @endif
        <span class="text-honey-700 font-medium">{{ $product->name() }}</span>
    </nav>

    <div class="grid md:grid-cols-2 gap-8">

        <!-- Image -->
        <div class="card overflow-hidden">
            <div class="aspect-square bg-cream-100 flex items-center justify-center">
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name() }}" class="w-full h-full object-cover">
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-32 h-32 text-honey-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 9l1.5 1.3L12 4l8.5 6.3L22 9 12 2zm0 4.5L5 12l1.5 1.3L12 8.5l5.5 4.8L19 12l-7-5.5zM12 11l-7 5 1.5 1.3L12 13l5.5 4.3L19 16l-7-5z"/></svg>
                @endif
            </div>
        </div>

        <!-- Info -->
        <div>
            @if($product->category)
                <div class="text-sm text-honey-600 font-semibold uppercase tracking-wide mb-2">{{ $product->category->name() }}</div>
            @endif
            <h1 class="font-display text-3xl font-bold text-gray-900">{{ $product->name() }}</h1>

            @if($product->shortDescription())
                <p class="text-gray-600 mt-3">{{ $product->shortDescription() }}</p>
            @endif

            <div class="mt-5 flex items-baseline gap-3">
                <span class="text-3xl font-bold text-honey-700">৳{{ number_format($product->effectivePrice(), 0) }}</span>
                @if($product->hasDiscount())
                    <span class="text-xl text-gray-400 line-through">৳{{ number_format($product->price, 0) }}</span>
                    <span class="badge bg-red-100 text-red-700">-{{ $product->discountPercent() }}%</span>
                @endif
            </div>

            <div class="mt-2 text-sm text-gray-500">{{ $product->unit() }} • {{ $product->weight_grams }}g</div>

            <div class="mt-3">
                @if($product->stock > 0)
                    <span class="badge-success">{{ __('messages.in_stock') }} ({{ $product->stock }})</span>
                @else
                    <span class="badge-danger">{{ __('messages.out_of_stock') }}</span>
                @endif
            </div>

            <form method="POST" action="{{ route('cart.add', $product->id) }}" class="mt-6">
                @csrf
                <div class="flex items-center gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.quantity') }}</label>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                               class="input-field !w-24 !py-2">
                    </div>
                    <button type="submit" {{ $product->stock <= 0 ? 'disabled' : '' }}
                            class="btn-primary !py-3 !px-6 text-base {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}">
                        {{ $product->stock > 0 ? __('messages.add_to_cart') : __('messages.out_of_stock') }}
                    </button>
                </div>
            </form>

            @if($product->description())
                <div class="mt-8 prose prose-sm max-w-none">
                    <h3 class="font-semibold text-gray-800">{{ __('messages.description') }}</h3>
                    <p>{{ $product->description() }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Related -->
    @if($related->count() > 0)
    <section class="mt-12">
        <h2 class="font-display text-2xl font-bold text-honey-800 mb-6">{{ __('messages.related_products') }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @foreach($related as $rel)
                @include('partials.product-card')
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
