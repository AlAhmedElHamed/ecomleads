<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocaleDirection
{
    /**
     * RTL languages
     */
    protected $rtlLanguages = ['ar', 'he', 'fa', 'ur'];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = App::getLocale();
        $direction = in_array($locale, $this->rtlLanguages) ? 'rtl' : 'ltr';
        
        // Set direction in config
        config(['app.direction' => $direction]);
        
        // Add direction to view data
        view()->share('direction', $direction);
        view()->share('textAlign', $direction === 'rtl' ? 'right' : 'left');
        view()->share('reverseDirection', $direction === 'rtl' ? 'ltr' : 'rtl');
        view()->share('isRtl', $direction === 'rtl');
        
        // Add direction class to body
        view()->share('bodyClass', $direction);
        
        return $next($request);
    }
}
