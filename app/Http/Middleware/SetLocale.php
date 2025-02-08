<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Get locale from session or default to English
        $locale = Session::get('locale', 'en');
        App::setLocale($locale);

        // Set RTL/LTR direction
        if (!Session::has('direction')) {
            Session::put('direction', $locale === 'ar' ? 'rtl' : 'ltr');
        }

        return $next($request);
    }
}
