@extends('layouts.app')

@section('title', __('messages.nav_about'))

@section('content')
<div class="container-x py-12">
    <div class="max-w-4xl mx-auto">
        <h1 class="font-display text-4xl font-bold text-honey-800 mb-6">{{ __('messages.nav_about') }}</h1>

        <div class="card p-8 mb-8">
            <p class="text-gray-700 leading-relaxed text-lg">
                {{ app()->getLocale() === 'bn' ? $siteSettings->site_name_bn : $siteSettings->site_name }} —
                {{ __('messages.tagline') }}
            </p>
            <p class="text-gray-600 mt-4">
                We collect honey directly from Sundarban, mustard fields and litchi gardens across Bangladesh.
                Every batch is lab-tested and bottled without any additives. Our mission is to bring pure,
                natural honey to every household at fair prices.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="card p-6 text-center">
                <div class="text-3xl font-bold text-honey-600">100%</div>
                <div class="text-sm text-gray-500 mt-1">Pure Honey</div>
            </div>
            <div class="card p-6 text-center">
                <div class="text-3xl font-bold text-honey-600">5+</div>
                <div class="text-sm text-gray-500 mt-1">Honey Varieties</div>
            </div>
            <div class="card p-6 text-center">
                <div class="text-3xl font-bold text-honey-600">1000+</div>
                <div class="text-sm text-gray-500 mt-1">Happy Customers</div>
            </div>
        </div>
    </div>
</div>
@endsection
