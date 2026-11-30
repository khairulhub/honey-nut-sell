<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share site settings globally with all views
        view()->share('siteSettings', (object) [
            'site_name'        => env('SITE_NAME', 'Honey Nut Sell'),
            'site_name_bn'     => env('SITE_NAME_BN', 'হানি নাট সেল'),
            'company_name'     => env('COMPANY_NAME', 'Honey Nut Sell'),
            'company_name_bn'  => env('COMPANY_NAME_BN', 'হানি নাট সেল'),
            'company_phone'    => env('COMPANY_PHONE', '+880 1700-000000'),
            'company_email'    => env('COMPANY_EMAIL', 'info@honeynutsell.com'),
            'company_address'  => env('COMPANY_ADDRESS', '123 Main Road, Dhaka, Bangladesh'),
            'company_address_bn' => env('COMPANY_ADDRESS_BN', '১২৩ মেইন রোড, ঢাকা, বাংলাদেশ'),
        ]);
    }
}
