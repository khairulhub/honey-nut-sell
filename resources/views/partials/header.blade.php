<!-- Top bar with hotline -->
<div class="bg-honey-800 text-white text-xs md:text-sm py-1.5 hidden md:block">
    <div class="container-x flex justify-between items-center">
        <div class="flex items-center gap-4">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings->company_phone) }}" class="flex items-center gap-1 hover:text-honey-200">
                📞 {{ $siteSettings->company_phone }}
            </a>
            <span class="opacity-50">|</span>
            <a href="mailto:{{ $siteSettings->company_email }}" class="hover:text-honey-200">{{ $siteSettings->company_email }}</a>
        </div>
        <div class="flex items-center gap-3">
            <span>🚚 Free delivery over ৳2000</span>
        </div>
    </div>
</div>

<!-- Main header -->
<header class="bg-white border-b border-cream-200 sticky top-0 z-40 shadow-sm">
    <div class="container-x">
        <div class="flex items-center justify-between h-14 md:h-16 gap-2 md:gap-4">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 flex-shrink-0">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-xl gradient-honey flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 md:w-6 md:h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L2 9l1.5 1.3L12 4l8.5 6.3L22 9 12 2zm0 4.5L5 12l1.5 1.3L12 8.5l5.5 4.8L19 12l-7-5.5zM12 11l-7 5 1.5 1.3L12 13l5.5 4.3L19 16l-7-5z"/>
                    </svg>
                </div>
                <div class="font-bold text-honey-700 text-sm md:text-lg leading-none">
                    {{ app()->getLocale() === 'bn' ? $siteSettings->site_name_bn : $siteSettings->site_name }}
                </div>
            </a>

            <!-- Nav (desktop) -->
            <nav class="hidden lg:flex items-center gap-1">
                <a href="{{ route('home') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-honey-600 hover:bg-honey-50 rounded-lg transition">{{ __('messages.nav_home') }}</a>
                <a href="{{ route('shop.index') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-honey-600 hover:bg-honey-50 rounded-lg transition">{{ __('messages.nav_shop') }}</a>
                <a href="{{ route('track.index') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-honey-600 hover:bg-honey-50 rounded-lg transition">{{ __('messages.track_order') }}</a>
                <a href="{{ route('about') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-honey-600 hover:bg-honey-50 rounded-lg transition">{{ __('messages.nav_about') }}</a>
                <a href="{{ route('contact') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-honey-600 hover:bg-honey-50 rounded-lg transition">{{ __('messages.nav_contact') }}</a>
            </nav>

            <!-- Right side -->
            <div class="flex items-center gap-1.5 md:gap-2">
                <!-- Language switcher -->
                <div class="flex items-center bg-cream-100 rounded-lg p-0.5 text-[10px] md:text-xs font-semibold">
                    <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-1 rounded-md {{ app()->getLocale() === 'en' ? 'bg-white text-honey-700 shadow-sm' : 'text-gray-500' }}">EN</a>
                    <a href="{{ route('lang.switch', 'bn') }}" class="px-2 py-1 rounded-md {{ app()->getLocale() === 'bn' ? 'bg-white text-honey-700 shadow-sm' : 'text-gray-500' }}">বাংলা</a>
                </div>

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative p-2 md:p-2.5 rounded-lg hover:bg-cream-100 transition" title="{{ __('messages.nav_cart') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    @php $cartCount = collect(session('cart', []))->sum('quantity'); @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-honey-500 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hidden md:inline-flex btn-secondary text-xs md:text-sm" style="padding: 0.4rem 0.75rem;">{{ __('messages.nav_admin_panel') }}</a>
                    @else
                        <a href="{{ route('account.orders') }}" class="hidden md:inline-flex btn-ghost text-xs md:text-sm" style="padding: 0.4rem 0.75rem;" title="{{ __('messages.my_orders') }}">
                            📦 <span class="hidden lg:inline ml-1">{{ __('messages.my_orders') }}</span>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="hidden" id="logout-form">
                        @csrf
                    </form>
                    <button onclick="document.getElementById('logout-form').submit();" class="btn-ghost text-xs md:text-sm" style="padding: 0.4rem 0.75rem;">{{ __('messages.nav_logout') }}</button>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost text-xs md:text-sm" style="padding: 0.4rem 0.75rem;">{{ __('messages.nav_login') }}</a>
                    <a href="{{ route('register') }}" class="btn-primary text-xs md:text-sm hidden sm:inline-flex" style="padding: 0.4rem 0.75rem;">{{ __('messages.nav_register') }}</a>
                @endauth

                <!-- Mobile hotline (visible on mobile only) -->
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings->company_phone) }}" class="md:hidden flex items-center justify-center w-8 h-8 bg-green-500 text-white rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </a>
            </div>
        </div>

        <!-- Mobile nav (below header, visible on mobile only) -->
        <nav class="lg:hidden flex items-center gap-1 overflow-x-auto pb-2 -mx-4 px-4 scrollbar-hide">
            <a href="{{ route('home') }}" class="flex-shrink-0 px-3 py-1.5 text-xs font-medium text-gray-700 hover:text-honey-600 bg-cream-100 rounded-lg">{{ __('messages.nav_home') }}</a>
            <a href="{{ route('shop.index') }}" class="flex-shrink-0 px-3 py-1.5 text-xs font-medium text-gray-700 hover:text-honey-600 bg-cream-100 rounded-lg">{{ __('messages.nav_shop') }}</a>
            <a href="{{ route('track.index') }}" class="flex-shrink-0 px-3 py-1.5 text-xs font-medium text-gray-700 hover:text-honey-600 bg-cream-100 rounded-lg">{{ __('messages.track_order') }}</a>
            <a href="{{ route('about') }}" class="flex-shrink-0 px-3 py-1.5 text-xs font-medium text-gray-700 hover:text-honey-600 bg-cream-100 rounded-lg">{{ __('messages.nav_about') }}</a>
            <a href="{{ route('contact') }}" class="flex-shrink-0 px-3 py-1.5 text-xs font-medium text-gray-700 hover:text-honey-600 bg-cream-100 rounded-lg">{{ __('messages.nav_contact') }}</a>
        </nav>
    </div>
</header>
