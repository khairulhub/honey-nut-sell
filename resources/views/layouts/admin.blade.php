<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', __('messages.admin_dashboard'))</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
        <script>
            tailwind.config = {
                theme: { extend: {
                    colors: {
                        honey: {50:'#FFF9EB',100:'#FFEFC8',200:'#FFE08F',300:'#FFCB47',400:'#FFB31F',500:'#F59E0B',600:'#D97706',700:'#B45309',800:'#92400E',900:'#78350F'},
                        cream: {50:'#FDFCFA',100:'#FAF6EE',200:'#F4ECD8',300:'#EBDDB6',400:'#D9BE82',500:'#C9A455'}
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        bangla: ['Noto Sans Bengali', 'sans-serif'],
                    },
                }}
            };
        </script>
    @endif

    <style>
        body { font-family: 'Inter', 'Noto Sans Bengali', system-ui, sans-serif; }
        html[lang="bn"] body { font-family: 'Noto Sans Bengali', 'Inter', sans-serif; }

        .btn-primary { display:inline-flex; align-items:center; justify-content:center; padding:0.625rem 1.25rem; background:#F59E0B; color:white; font-weight:600; border-radius:0.5rem; transition:all 0.2s; box-shadow:0 4px 20px -2px rgba(245,158,11,0.15); }
        .btn-primary:hover { background:#D97706; }
        .btn-secondary { display:inline-flex; align-items:center; justify-content:center; padding:0.625rem 1.25rem; background:white; color:#B45309; font-weight:600; border-radius:0.5rem; border:1px solid #FFCB47; transition:all 0.2s; }
        .btn-secondary:hover { background:#FAF6EE; }
        .btn-danger { display:inline-flex; align-items:center; justify-content:center; padding:0.625rem 1.25rem; background:#EF4444; color:white; font-weight:600; border-radius:0.5rem; transition:all 0.2s; }
        .btn-danger:hover { background:#DC2626; }
        .btn-ghost { display:inline-flex; align-items:center; justify-content:center; padding:0.5rem 1rem; color:#B45309; font-weight:500; border-radius:0.5rem; transition:all 0.2s; }
        .btn-ghost:hover { background:#FFF9EB; }

        .input-field { width:100%; padding:0.625rem 1rem; background:white; border:1px solid #E5E7EB; border-radius:0.5rem; transition:all 0.2s; outline:none; font-size:1rem; }
        .input-field:focus { border-color:#FFB31F; box-shadow:0 0 0 2px rgba(255,179,31,0.3); }

        .badge { display:inline-flex; align-items:center; padding:0.25rem 0.625rem; font-size:0.75rem; font-weight:600; border-radius:9999px; }
        .badge-honey { background:#FFEFC8; color:#B45309; }
        .badge-success { background:#D1FAE5; color:#065F46; }
        .badge-warning { background:#FEF3C7; color:#92400E; }
        .badge-danger { background:#FEE2E2; color:#991B1B; }
        .badge-info { background:#DBEAFE; color:#1E40AF; }

        .gradient-honey { background: linear-gradient(135deg, #FFB31F 0%, #F59E0B 50%, #D97706 100%); }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 flex-shrink-0 hidden md:flex flex-col">
        <div class="p-6 border-b border-gray-100">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-xl gradient-honey flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 9l1.5 1.3L12 4l8.5 6.3L22 9 12 2zm0 4.5L5 12l1.5 1.3L12 8.5l5.5 4.8L19 12l-7-5.5zM12 11l-7 5 1.5 1.3L12 13l5.5 4.3L19 16l-7-5z"/></svg>
                </div>
                <div>
                    <div class="font-bold text-honey-700 text-sm">{{ __('messages.site_name') }}</div>
                    <div class="text-[10px] text-gray-400 uppercase tracking-wider">Admin</div>
                </div>
            </a>
        </div>

        <nav class="flex-1 p-4 space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                {{ __('messages.admin_dashboard') }}
            </a>
            <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                {{ __('messages.orders') }}
                @php $pending = \App\Models\Order::pendingPayment()->count(); @endphp
                @if($pending > 0)
                    <span class="ml-auto badge badge-danger">{{ $pending }}</span>
                @endif
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                {{ __('messages.products') }}
            </a>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                {{ __('messages.categories') }}
            </a>
            <a href="{{ route('admin.payment-settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.payment-settings.*') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                {{ __('messages.payment_settings') }}
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100">
            <a href="{{ route('home') }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">→ {{ __('messages.nav_home') }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">→ {{ __('messages.nav_logout') }}</button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-4 md:px-6 py-4 flex items-center justify-between">
            <h1 class="text-lg md:text-xl font-semibold">@yield('page_title')</h1>
            <div class="flex items-center gap-3 md:gap-4">
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-medium">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-gray-500">{{ auth()->user()->phone }}</div>
                </div>
                <div class="w-9 h-9 rounded-full gradient-honey text-white flex items-center justify-center font-semibold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="p-4 md:p-6 flex-1">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4 text-sm">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

@stack('scripts')
</body>
</html>
