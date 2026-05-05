<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class AutoFetchApi
{
    public function handle(Request $request, Closure $next): Response
    {
        $cacheKey = 'api_fetch_last_run';
        
        $lastRunTimestamp = Cache::get($cacheKey);
        
        if (!$lastRunTimestamp || (time() - $lastRunTimestamp) >= 300) {
            Artisan::call('api:fetch');

            Cache::put($cacheKey, time(), 300);
        }

        return $next($request);
    }
}