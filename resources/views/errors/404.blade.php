@extends('layouts.app')
@section('title', '404 - Page Not Found')
@section('content')
<div class="container-x py-20 text-center">
    <div class="text-9xl font-bold text-honey-300">404</div>
    <h1 class="text-2xl font-semibold mt-4">Page Not Found</h1>
    <p class="text-gray-500 mt-2">The page you are looking for doesn't exist.</p>
    <a href="{{ route('home') }}" class="btn-primary mt-6 inline-flex">Go Home</a>
</div>
@endsection
