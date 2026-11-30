<footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="container-x py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

            <!-- Brand -->
            <div class="md:col-span-1">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-9 h-9 rounded-xl gradient-honey flex items-center justify-center text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 9l1.5 1.3L12 4l8.5 6.3L22 9 12 2zm0 4.5L5 12l1.5 1.3L12 8.5l5.5 4.8L19 12l-7-5.5zM12 11l-7 5 1.5 1.3L12 13l5.5 4.3L19 16l-7-5z"/></svg>
                    </div>
                    <div class="font-bold text-white">{{ app()->getLocale() === 'bn' ? $siteSettings->site_name_bn : $siteSettings->site_name }}</div>
                </div>
                <p class="text-sm text-gray-400">{{ __('messages.tagline') }}</p>
            </div>

            <!-- About -->
            <div>
                <h4 class="font-semibold text-white mb-4">{{ __('messages.footer_about') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-honey-400 transition">{{ __('messages.nav_about') }}</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-honey-400 transition">{{ __('messages.nav_contact') }}</a></li>
                    <li><a href="{{ route('shop.index') }}" class="hover:text-honey-400 transition">{{ __('messages.nav_shop') }}</a></li>
                </ul>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-semibold text-white mb-4">{{ __('messages.footer_quick_links') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-honey-400 transition">{{ __('messages.nav_home') }}</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-honey-400 transition">{{ __('messages.nav_cart') }}</a></li>
                    @auth
                        <li><a href="{{ route('checkout.index') }}" class="hover:text-honey-400 transition">{{ __('messages.checkout_title') }}</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-honey-400 transition">{{ __('messages.nav_login') }}</a></li>
                    @endauth
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="font-semibold text-white mb-4">{{ __('messages.footer_contact') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5 text-honey-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>{{ $siteSettings->company_phone }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5 text-honey-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>{{ $siteSettings->company_email }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5 text-honey-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ app()->getLocale() === 'bn' ? $siteSettings->company_address_bn : $siteSettings->company_address }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 mt-8 pt-6 text-sm text-gray-500 text-center">
            © {{ date('Y') }} {{ app()->getLocale() === 'bn' ? $siteSettings->site_name_bn : $siteSettings->site_name }}. {{ __('messages.footer_rights') }}
        </div>
    </div>
</footer>
