<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // Priority: explicit session locale -> user pref -> app default
        $locale = session('locale')
            ?: (auth()->check() ? (auth()->user()->locale ?? null) : null)
            ?: config('app.locale', 'en');

        if (!in_array($locale, ['en', 'bn'])) {
            $locale = 'en';
        }

        app()->setLocale($locale);
        return $next($request);
    }
}
