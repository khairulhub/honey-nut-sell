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

        .btn-primary { display:inline-flex; align-items:center; justify-content:center; padding:0.5rem 1rem; background:#F59E0B; color:white; font-weight:600; border-radius:0.375rem; transition:all 0.2s; font-size:0.875rem; }
        .btn-primary:hover { background:#D97706; }
        .btn-secondary { display:inline-flex; align-items:center; justify-content:center; padding:0.5rem 1rem; background:white; color:#B45309; font-weight:600; border-radius:0.375rem; border:1px solid #FFCB47; transition:all 0.2s; font-size:0.875rem; }
        .btn-secondary:hover { background:#FAF6EE; }
        .btn-danger { display:inline-flex; align-items:center; justify-content:center; padding:0.5rem 1rem; background:#EF4444; color:white; font-weight:600; border-radius:0.375rem; transition:all 0.2s; font-size:0.875rem; }
        .btn-danger:hover { background:#DC2626; }
        .btn-ghost { display:inline-flex; align-items:center; justify-content:center; padding:0.4rem 0.6rem; color:#B45309; font-weight:500; border-radius:0.375rem; transition:all 0.2s; font-size:0.75rem; }
        .btn-ghost:hover { background:#FFF9EB; }

        /* Mini icon buttons */
        .btn-icon { display:inline-flex; align-items:center; justify-content:center; width:28px; height:28px; border-radius:0.375rem; transition:all 0.2s; cursor:pointer; }
        .btn-icon-edit { background:#FEF3C7; color:#92400E; }
        .btn-icon-edit:hover { background:#FDE68A; }
        .btn-icon-delete { background:#FEE2E2; color:#991B1B; }
        .btn-icon-delete:hover { background:#FECACA; }
        .btn-icon-view { background:#DBEAFE; color:#1E40AF; }
        .btn-icon-view:hover { background:#BFDBFE; }

        .input-field { width:100%; padding:0.5rem 0.75rem; background:white; border:1px solid #E5E7EB; border-radius:0.375rem; transition:all 0.2s; outline:none; font-size:0.875rem; }
        .input-field:focus { border-color:#FFB31F; box-shadow:0 0 0 2px rgba(255,179,31,0.3); }

        .badge { display:inline-flex; align-items:center; padding:0.2rem 0.5rem; font-size:0.7rem; font-weight:600; border-radius:9999px; }
        .badge-honey { background:#FFEFC8; color:#B45309; }
        .badge-success { background:#D1FAE5; color:#065F46; }
        .badge-warning { background:#FEF3C7; color:#92400E; }
        .badge-danger { background:#FEE2E2; color:#991B1B; }
        .badge-info { background:#DBEAFE; color:#1E40AF; }

        .gradient-honey { background: linear-gradient(135deg, #FFB31F 0%, #F59E0B 50%, #D97706 100%); }

        /* Table styles */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead { background: #F9FAFB; }
        .data-table th { padding: 0.625rem 0.75rem; text-align: left; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #6B7280; }
        .data-table td { padding: 0.625rem 0.75rem; font-size: 0.8rem; border-bottom: 1px solid #F3F4F6; }
        .data-table tbody tr:hover { background: #FFF9EB; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 flex-shrink-0 hidden md:flex flex-col">
        <div class="p-5 border-b border-gray-100">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-xl gradient-honey flex items-center justify-center text-white text-lg">🍯</div>
                <div>
                    <div class="font-bold text-honey-700 text-sm">{{ __('messages.site_name') }}</div>
                    <div class="text-[10px] text-gray-400 uppercase tracking-wider">Admin Panel</div>
                </div>
            </a>
        </div>

        <nav class="flex-1 p-3 space-y-0.5 text-sm overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                📊 <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                📦 <span>Orders</span>
                @php $pending = \App\Models\Order::pendingPayment()->count(); @endphp
                @if($pending > 0)
                    <span class="ml-auto badge badge-danger">{{ $pending }}</span>
                @endif
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                🛍️ <span>Products</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                📁 <span>Categories</span>
            </a>
            <a href="{{ route('admin.payment-settings.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.payment-settings.*') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                💳 <span>Payment Settings</span>
            </a>
            <a href="{{ route('admin.site-settings.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.site-settings.*') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                ⚙️ <span>Site Settings</span>
            </a>
            <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('admin.profile.*') ? 'bg-honey-100 text-honey-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                👤 <span>My Profile</span>
            </a>
        </nav>

        <div class="p-3 border-t border-gray-100 space-y-0.5">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 text-sm">
                🌐 <span>View Site</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-red-600 hover:bg-red-50 text-sm">
                    🚪 <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-4 md:px-6 py-3 flex items-center justify-between sticky top-0 z-30">
            <h1 class="text-base md:text-lg font-semibold">@yield('page_title')</h1>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-medium">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] text-gray-500">{{ auth()->user()->phone }}</div>
                    </div>
                    <div class="w-8 h-8 rounded-full gradient-honey text-white flex items-center justify-center font-semibold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </a>
            </div>
        </header>

        <div class="p-4 md:p-6 flex-1">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-2.5 rounded-lg mb-3 text-sm">✓ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-2.5 rounded-lg mb-3 text-sm">✗ {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

@stack('scripts')
</body>
</html>
