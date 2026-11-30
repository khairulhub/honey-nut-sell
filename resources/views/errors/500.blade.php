@extends('layouts.app')
@section('title', '500 - Server Error')
@section('content')
<div class="container-x py-20 text-center">
    <div class="text-9xl font-bold text-honey-300">500</div>
    <h1 class="text-2xl font-semibold mt-4">Server Error</h1>
    <p class="text-gray-500 mt-2">Something went wrong on our end. Please try again later.</p>
    <a href="{{ route('home') }}" class="btn-primary mt-6 inline-flex">Go Home</a>
</div>
@endsection
