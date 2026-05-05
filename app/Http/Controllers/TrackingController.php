<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visit;
use Illuminate\Support\Facades\Cache;

class TrackingController extends Controller
{
    public function track(Request $request)
    {
        $ip = $request->header('CF-Connecting-IP') 
            ?? $request->header('X-Forwarded-For') 
            ?? $request->ip();
        
        $cacheKey = "visit_rate_limit:{$ip}";
        if (Cache::get($cacheKey)) {
            return response()->json(['skipped' => true], 202);
        }
        Cache::put($cacheKey, true, 60);

        $data = $request->validate([
            'ip' => 'nullable|ip',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'device_type' => 'nullable|in:mobile,tablet,desktop',
            'user_agent' => 'nullable|string|max:255',
            'url' => 'nullable|url|max:500',
            'referrer' => 'nullable|url|max:500',
            'screen' => 'nullable|string|max:20',
            'timezone' => 'nullable|string|max:50',
            'timestamp' => 'nullable|date',
        ]);

        Visit::create([
            'ip' => $data['ip'] ?? $ip,             
            'city' => $data['city'] ?? null,         
            'country' => $data['country'] ?? null,   
            'device_type' => $data['device_type'] ?? null, 
            'user_agent' => $data['user_agent'] ?? null,   
            'url' => $data['url'] ?? null,           
            'visited_at' => $data['timestamp'] ?? now(),   
        ]);

        return response()->json(['recorded' => true], 201);
    }
}