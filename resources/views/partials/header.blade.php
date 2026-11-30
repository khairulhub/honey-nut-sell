<header class="bg-white border-b border-cream-200 sticky top-0 z-40">
    <div class="container-x">
        <div class="flex items-center justify-between h-16 gap-4">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 flex-shrink-0">
                <div class="w-10 h-10 rounded-xl gradient-honey flex items-center justify-center text-white shadow-soft">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L2 9l1.5 1.3L12 4l8.5 6.3L22 9 12 2zm0 4.5L5 12l1.5 1.3L12 8.5l5.5 4.8L19 12l-7-5.5zM12 11l-7 5 1.5 1.3L12 13l5.5 4.3L19 16l-7-5z"/>
                    </svg>
                </div>
                <div class="font-display font-bold text-honey-700 text-lg leading-none">
                    {{ app()->getLocale() === 'bn' ? $siteSettings->site_name_bn : $siteSettings->site_name }}
                </div>
            </a>

            <!-- Nav -->
            <nav class="hidden md:flex items-center gap-1">
                <a href="{{ route('home') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-honey-600 hover:bg-honey-50 rounded-lg transition">{{ __('messages.nav_home') }}</a>
                <a href="{{ route('shop.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-honey-600 hover:bg-honey-50 rounded-lg transition">{{ __('messages.nav_shop') }}</a>
                <a href="{{ route('track.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-honey-600 hover:bg-honey-50 rounded-lg transition">{{ __('messages.track_order') }}</a>
                <a href="{{ route('about') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-honey-600 hover:bg-honey-50 rounded-lg transition">{{ __('messages.nav_about') }}</a>
                <a href="{{ route('contact') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-honey-600 hover:bg-honey-50 rounded-lg transition">{{ __('messages.nav_contact') }}</a>
            </nav>

            <!-- Right side -->
            <div class="flex items-center gap-2">
                <!-- Language switcher -->
                <div class="flex items-center bg-cream-100 rounded-lg p-0.5 text-xs font-semibold">
                    <a href="{{ route('lang.switch', 'en') }}" class="px-2.5 py-1 rounded-md {{ app()->getLocale() === 'en' ? 'bg-white text-honey-700 shadow-sm' : 'text-gray-500' }}">EN</a>
                    <a href="{{ route('lang.switch', 'bn') }}" class="px-2.5 py-1 rounded-md {{ app()->getLocale() === 'bn' ? 'bg-white text-honey-700 shadow-sm' : 'text-gray-500' }}">বাংলা</a>
                </div>

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative p-2.5 rounded-lg hover:bg-cream-100 transition" title="{{ __('messages.nav_cart') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    @php $cartCount = collect(session('cart', []))->sum('quantity'); @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-honey-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hidden md:inline-flex btn-secondary !py-2 !px-3 text-sm">{{ __('messages.nav_admin_panel') }}</a>
                    @else
                        <a href="{{ route('account.orders') }}" class="hidden md:inline-flex btn-ghost !py-2 !px-3 text-sm" title="{{ __('messages.my_orders') }}">
                            📦 <span class="hidden lg:inline ml-1">{{ __('messages.my_orders') }}</span>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="hidden" id="logout-form">
                        @csrf
                    </form>
                    <button onclick="document.getElementById('logout-form').submit();" class="btn-ghost !py-2 !px-3 text-sm">{{ __('messages.nav_logout') }}</button>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost !py-2 !px-3 text-sm">{{ __('messages.nav_login') }}</a>
                    <a href="{{ route('register') }}" class="btn-primary !py-2 !px-3 text-sm hidden sm:inline-flex">{{ __('messages.nav_register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</header>
