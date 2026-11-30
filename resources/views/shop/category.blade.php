@extends('layouts.app')

@section('title', $category->name())

@section('content')
<div class="container-x py-8">

    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-4">
        <a href="{{ route('home') }}" class="hover:text-honey-600">{{ __('messages.nav_home') }}</a> /
        <a href="{{ route('shop.index') }}" class="hover:text-honey-600">{{ __('messages.nav_shop') }}</a> /
        <span class="text-honey-700 font-medium">{{ $category->name() }}</span>
    </nav>

    <div class="bg-white rounded-2xl p-6 mb-6 border border-cream-200">
        <h1 class="font-display text-3xl font-bold text-honey-800">{{ $category->name() }}</h1>
        @if($category->description())
            <p class="text-gray-600 mt-2 max-w-2xl">{{ $category->description() }}</p>
        @endif
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
        @forelse($products as $product)
            @include('partials.product-card')
        @empty
            <div class="col-span-full text-center py-16 text-gray-500">{{ __('messages.no_products') }}</div>
        @endforelse
    </div>

    <div class="mt-8">{{ $products->links() }}</div>
</div>
@endsection
