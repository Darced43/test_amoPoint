<?php

use App\Models\ApiData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/jokes', function (Request $request) {
    $limit = min($request->get('limit', 10), 100);
    
    return response()->json([
        'success' => true,
        'data' => ApiData::latest()
            ->limit($limit)
            ->get(['type', 'setup', 'punchline', 'external_id as id'])
    ]);
});
Route::post('/track', [App\Http\Controllers\TrackingController::class, 'track']);