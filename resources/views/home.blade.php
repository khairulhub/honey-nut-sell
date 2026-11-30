@extends('layouts.app')

@section('content')

<!-- Hero -->
<section class="relative overflow-hidden gradient-cream">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <svg class="w-full h-full" viewBox="0 0 800 400" preserveAspectRatio="xMidYMid slice">
            <circle cx="200" cy="100" r="80" fill="#FFB31F"/>
            <circle cx="650" cy="300" r="120" fill="#D97706"/>
            <circle cx="400" cy="200" r="40" fill="#FFCB47"/>
        </svg>
    </div>

    <div class="container-x relative py-16 md:py-24">
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <div>
                <span class="badge-honey mb-4 inline-flex">100% Natural • Pure Honey</span>
                <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-bold text-honey-800 leading-tight text-balance">
                    {{ __('messages.hero_title') }}
                </h1>
                <p class="mt-5 text-lg text-gray-700 max-w-md">{{ __('messages.hero_subtitle') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('shop.index') }}" class="btn-primary text-base px-6 py-3">
                        {{ __('messages.hero_shop_now') }}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('about') }}" class="btn-secondary text-base px-6 py-3">{{ __('messages.hero_learn_more') }}</a>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-square rounded-3xl bg-gradient-to-br from-honey-300 to-honey-500 shadow-soft flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-40 h-40 md:w-56 md:h-56 opacity-90" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L2 9l1.5 1.3L12 4l8.5 6.3L22 9 12 2zm0 4.5L5 12l1.5 1.3L12 8.5l5.5 4.8L19 12l-7-5.5zM12 11l-7 5 1.5 1.3L12 13l5.5 4.3L19 16l-7-5z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section">
    <div class="container-x">
        <div class="text-center mb-10">
            <h2 class="font-display text-3xl font-bold text-honey-800">{{ __('messages.why_choose_us') }}</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="card p-6 text-center">
                <div class="w-14 h-14 rounded-2xl bg-honey-100 flex items-center justify-center text-honey-600 mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-semibold text-lg mb-2">{{ __('messages.feature_pure_title') }}</h3>
                <p class="text-sm text-gray-600">{{ __('messages.feature_pure_desc') }}</p>
            </div>
            <div class="card p-6 text-center">
                <div class="w-14 h-14 rounded-2xl bg-honey-100 flex items-center justify-center text-honey-600 mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="font-semibold text-lg mb-2">{{ __('messages.feature_delivery_title') }}</h3>
                <p class="text-sm text-gray-600">{{ __('messages.feature_delivery_desc') }}</p>
            </div>
            <div class="card p-6 text-center">
                <div class="w-14 h-14 rounded-2xl bg-honey-100 flex items-center justify-center text-honey-600 mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="font-semibold text-lg mb-2">{{ __('messages.feature_quality_title') }}</h3>
                <p class="text-sm text-gray-600">{{ __('messages.feature_quality_desc') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Shop by Category -->
@if($categories->count() > 0)
<section class="section bg-cream-100">
    <div class="container-x">
        <div class="flex items-end justify-between mb-8">
            <h2 class="font-display text-3xl font-bold text-honey-800">{{ __('messages.shop_by_category') }}</h2>
            <a href="{{ route('shop.index') }}" class="text-honey-600 hover:text-honey-700 font-medium text-sm">{{ __('messages.view_all') }} →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($categories->take(4) as $category)
                <a href="{{ route('shop.category', $category->slug) }}" class="card card-hover p-5 text-center group">
                    @if($category->image)
                        <img src="{{ asset('storage/'.$category->image) }}" alt="{{ $category->name() }}" class="w-16 h-16 object-cover rounded-full mx-auto mb-3">
                    @else
                        <div class="w-16 h-16 rounded-full bg-honey-100 flex items-center justify-center text-honey-600 mx-auto mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        </div>
                    @endif
                    <div class="font-semibold text-sm group-hover:text-honey-600 transition">{{ $category->name() }}</div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="section">
    <div class="container-x">
        <div class="flex items-end justify-between mb-8">
            <h2 class="font-display text-3xl font-bold text-honey-800">{{ __('messages.featured_products') }}</h2>
            <a href="{{ route('shop.index') }}" class="text-honey-600 hover:text-honey-700 font-medium text-sm">{{ __('messages.view_all') }} →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @foreach($featuredProducts as $product)
                @include('partials.product-card')
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
