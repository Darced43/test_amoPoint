<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;

class StatsController extends Controller
{

    public function index()
    {
        $hours = Visit::selectRaw(
            "DATE_FORMAT(visited_at, '%H:00') as hour, COUNT(DISTINCT ip) as cnt"
        )
        ->where('visited_at', '>=', now()->subHours(24))
        ->groupBy('hour')
        ->orderBy('hour')
        ->get();

        // Посещения по городам
        $cities = Visit::selectRaw('city, COUNT(*) as cnt')
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->groupBy('city')
            ->orderByDesc('cnt')
            ->limit(8)
            ->get();

        // 🔑 Передаём в view с правильными именами переменных
        return view('admin.stats', [
            'hLabels' => $hours->pluck('hour')->values()->toArray(),
            'hCounts' => $hours->pluck('cnt')->values()->map(fn($v) => (int)$v)->toArray(),
            'cLabels' => $cities->pluck('city')->values()->toArray(),
            'cCounts' => $cities->pluck('cnt')->values()->map(fn($v) => (int)$v)->toArray(),
        ]);
    }
}