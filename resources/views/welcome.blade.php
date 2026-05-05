<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Test Task</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 900px; margin: 0 auto; }
        nav { margin: 20px 0; padding: 10px; background: #f5f5f5; border-radius: 5px; }
        nav a { margin-right: 15px; text-decoration: none; color: #007bff; }
        nav a:hover { text-decoration: underline; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>Приветствие</h1>
    
    <nav>
        <a href="/test-form">📝 Тест формы (динамические поля)</a>
        <a href="/api/jokes">📦 API JSON</a>
        <a href="/stats">📊 Статистика</a>
    </nav>

    <hr>
    
    <h2>📋 Что уже работает:</h2>
    <ul>
        <li>Консольная команда: <code>php artisan api:fetch</code></li>
        <li>API endpoint: <code>GET /api/jokes</code></li>
        <li>Динамическая форма: <code>/test-form</code></li>
        <li>Трекер посещений: <code>/stats</code></li>
    </ul>

    <h2>🚀 Быстрая проверка:</h2>
    <ol>
        <li>Открой <a href="/api/jokes" target="_blank">/api/jokes</a> — должен быть JSON</li>
        <li>Открой <a href="/test-form" target="_blank">/test-form</a> — выбери тип в селекте</li>
        <li>В терминале выполни: <code>php artisan api:fetch</code></li>
        <li>Обнови /api/jokes — появится новая запись</li>
    </ol>

    <p><small>💡 Подсказка: чтобы команда выполнялась каждые 5 мин на сервере, добавь в cron:<br>
    <code>* * * * * cd /path && php artisan schedule:run</code></small></p>
</body>
</html>