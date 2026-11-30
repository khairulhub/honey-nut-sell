@extends('layouts.app')
@section('title', '403 - Forbidden')
@section('content')
<div class="container-x py-20 text-center">
    <div class="text-9xl font-bold text-honey-300">403</div>
    <h1 class="text-2xl font-semibold mt-4">Access Denied</h1>
    <p class="text-gray-500 mt-2">You don't have permission to access this page.</p>
    <a href="{{ route('home') }}" class="btn-primary mt-6 inline-flex">Go Home</a>
</div>
@endsection
