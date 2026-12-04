@extends('layouts.app')

@section('content')

<!-- Hero with beautiful honey image -->
<section class="relative overflow-hidden" style="background: linear-gradient(135deg, #FDFCFA 0%, #FAF6EE 50%, #FFF9EB 100%);">
    <div class="container-x relative py-12 md:py-20 lg:py-24">
        <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center">
            <div class="text-center md:text-left">
                <span class="badge-honey mb-4 inline-flex" style="padding: 0.3rem 0.8rem; font-size: 0.75rem;">100% Natural • Pure Honey</span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-honey-800 leading-tight mb-4" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                    {{ __('messages.hero_title') }}
                </h1>
                <p class="text-base md:text-lg text-gray-700 max-w-md mx-auto md:mx-0 mb-6 md:mb-8">{{ __('messages.hero_subtitle') }}</p>
                <div class="flex flex-wrap gap-3 justify-center md:justify-start">
                    <a href="{{ route('shop.index') }}" class="btn-primary text-base" style="padding: 0.75rem 1.5rem;">
                        {{ __('messages.hero_shop_now') }} →
                    </a>
                    <a href="{{ route('about') }}" class="btn-secondary text-base" style="padding: 0.75rem 1.5rem;">{{ __('messages.hero_learn_more') }}</a>
                </div>

                <!-- Trust badges -->
                <div class="mt-8 flex flex-wrap gap-4 justify-center md:justify-start text-xs md:text-sm text-gray-600">
                    <div class="flex items-center gap-1">
                        <span class="text-honey-500 text-lg">✓</span> 100% Pure
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="text-honey-500 text-lg">✓</span> Lab Tested
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="text-honey-500 text-lg">✓</span> All Bangladesh Delivery
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-square rounded-2xl md:rounded-3xl overflow-hidden shadow-soft" style="box-shadow: 0 4px 30px -2px rgba(245, 158, 11, 0.25);">
                    <img src="https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=600&h=600&fit=crop" 
                         alt="Pure Natural Honey" 
                         class="w-full h-full object-cover"
                         loading="eager">
                </div>
                <!-- Floating badge -->
                <div class="absolute top-4 right-4 bg-white rounded-xl shadow-lg px-3 py-2 md:px-4 md:py-3">
                    <div class="text-xs text-gray-500">Starting from</div>
                    <div class="text-lg md:text-xl font-bold text-honey-700">৳420</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-12 md:py-16">
    <div class="container-x">
        <div class="text-center mb-8 md:mb-10">
            <h2 class="text-2xl md:text-3xl font-bold text-honey-800 mb-2" style="font-family: 'Plus Jakarta Sans', sans-serif;">{{ __('messages.why_choose_us') }}</h2>
            <p class="text-sm text-gray-500 max-w-2xl mx-auto">Trusted by 1000+ customers across Bangladesh</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
            <div class="card p-5 md:p-6 text-center">
                <div class="w-12 h-12 md:w-14 md:h-14 rounded-2xl bg-honey-100 flex items-center justify-center text-honey-600 mx-auto mb-3 md:mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 md:w-7 md:h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-semibold text-base md:text-lg mb-2">{{ __('messages.feature_pure_title') }}</h3>
                <p class="text-xs md:text-sm text-gray-600">{{ __('messages.feature_pure_desc') }}</p>
            </div>
            <div class="card p-5 md:p-6 text-center">
                <div class="w-12 h-12 md:w-14 md:h-14 rounded-2xl bg-honey-100 flex items-center justify-center text-honey-600 mx-auto mb-3 md:mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 md:w-7 md:h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="font-semibold text-base md:text-lg mb-2">{{ __('messages.feature_delivery_title') }}</h3>
                <p class="text-xs md:text-sm text-gray-600">{{ __('messages.feature_delivery_desc') }}</p>
            </div>
            <div class="card p-5 md:p-6 text-center">
                <div class="w-12 h-12 md:w-14 md:h-14 rounded-2xl bg-honey-100 flex items-center justify-center text-honey-600 mx-auto mb-3 md:mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 md:w-7 md:h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="font-semibold text-base md:text-lg mb-2">{{ __('messages.feature_quality_title') }}</h3>
                <p class="text-xs md:text-sm text-gray-600">{{ __('messages.feature_quality_desc') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Shop by Category -->
@if($categories->count() > 0)
<section class="py-12 md:py-16" style="background: #FAF6EE;">
    <div class="container-x">
        <div class="flex items-end justify-between mb-6 md:mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-honey-800" style="font-family: 'Plus Jakarta Sans', sans-serif;">{{ __('messages.shop_by_category') }}</h2>
            <a href="{{ route('shop.index') }}" class="text-honey-600 hover:text-honey-700 font-medium text-xs md:text-sm">{{ __('messages.view_all') }} →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
            @foreach($categories->take(4) as $category)
                <a href="{{ route('shop.category', $category->slug) }}" class="card card-hover p-4 md:p-5 text-center group">
                    <div class="w-14 h-14 md:w-16 md:h-16 rounded-full gradient-honey flex items-center justify-center text-white mx-auto mb-2 md:mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 md:w-8 md:h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    </div>
                    <div class="font-semibold text-xs md:text-sm group-hover:text-honey-600 transition">{{ $category->name() }}</div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="py-12 md:py-16">
    <div class="container-x">
        <div class="flex items-end justify-between mb-6 md:mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-honey-800" style="font-family: 'Plus Jakarta Sans', sans-serif;">{{ __('messages.featured_products') }}</h2>
            <a href="{{ route('shop.index') }}" class="text-honey-600 hover:text-honey-700 font-medium text-xs md:text-sm">{{ __('messages.view_all') }} →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-6">
            @foreach($featuredProducts as $product)
                @include('partials.product-card')
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
