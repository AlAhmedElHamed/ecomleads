<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;

class MobileDetect
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $agent = new Agent();
        
        // Share the device type with all views
        view()->share('isMobile', $agent->isMobile());
        view()->share('isTablet', $agent->isTablet());
        view()->share('isDesktop', $agent->isDesktop());
        
        // Add device type to request for use in controllers
        $request->merge([
            'isMobile' => $agent->isMobile(),
            'isTablet' => $agent->isTablet(),
            'isDesktop' => $agent->isDesktop(),
        ]);
        
        return $next($request);
    }
}
