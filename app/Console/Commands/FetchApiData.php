<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class FetchApiData extends Command
{
    protected $signature = 'api:fetch';
    protected $description = 'Fetch jokes from API and save to database';

public function handle()
{
    try {
        // 🔹 1. Очищаем таблицу перед получением новых данных
        //    (для демо — удаляем всё, чтобы видеть только свежие шутки)
        \Illuminate\Support\Facades\DB::table('api_data')->truncate();
        
        $this->info("🗑️ Таблица api_data очищена");
        
        // 🔹 2. Получаем шутку из API
        $response = \Illuminate\Support\Facades\Http::timeout(10)
            ->get('https://official-joke-api.appspot.com/random_joke');
        
        if ($response->successful()) {
            $data = $response->json();
            
            // 🔹 3. Сохраняем как НОВУЮ запись (без проверки на дубликаты)
            \Illuminate\Support\Facades\DB::table('api_data')->insert([
                'external_id' => $data['id'],
                'type' => $data['type'] ?? 'general',
                'setup' => $data['setup'],
                'punchline' => $data['punchline'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $this->info("✨ Новая шутка сохранена: #{$data['id']}");
            $this->info("💬 {$data['setup']}");
            $this->info("😄 {$data['punchline']}");
            return 0;
        }
        
        $this->error("✗ API error: {$response->status()}");
        return 1;
        
    } catch (\Exception $e) {
        $this->error("✗ Error: {$e->getMessage()}");
        Log::error('FetchApiData failed', ['error' => $e->getMessage()]);
        return 1;
    }
}
}