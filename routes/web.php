<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\Admin\StatsController;

Route::get('/', function () {
    return '<h1>Приветствие</h1><p><a href="/test-form">Тест формы</a> | <a href="/api/jokes">API JSON</a> | <a href="/stats">Статистика</a></p>';
});

Route::get('/test-form', function () {
    return view('test-form');
});

// API: отдаём данные из БД в формате JSON
Route::get('/api/jokes', function () {
    $limit = min(request('limit', 10), 100);
    
    $data = DB::table('api_data')
        ->latest()
        ->limit($limit)
        ->get(['type', 'setup', 'punchline', 'external_id as id']);
    
    return response()->json([
        'success' => true,
        'data' => $data
    ]);
});

Route::post('/api/track', [TrackingController::class, 'track']);

Route::get('/stats', [StatsController::class, 'index']);

