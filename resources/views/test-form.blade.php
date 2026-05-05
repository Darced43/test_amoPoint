<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Динамическая форма</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 800px; margin: 0 auto; }
        p { margin: 10px 0; }
        input[type="text"] { padding: 5px; width: 200px; }
        .hidden { display: none; }
    </style>
</head>
<body>
    <h1>Тест динамических полей</h1>
    
    <p>Тип &nbsp; &nbsp;
        <select name="type_val" id="typeSelect">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>
    </p>

    <p>Поле 1 &nbsp; <input name="input_1" type="text" class="dynamic-field"></p>
    <p>Поле 2 &nbsp; <input name="input_2" type="text" class="dynamic-field"></p>
    <p>Поле 3 &nbsp; <input name="input_3" type="text" class="dynamic-field"></p>
    <p>Поле 4 &nbsp; <input name="input_4" type="text" class="dynamic-field"></p>
    <p>Поле 5 &nbsp; <input name="input_5" type="text" class="dynamic-field"></p>
    <p>Поле 6 &nbsp; <input name="input_6" type="text" class="dynamic-field"></p>
    <p>Поле 7 &nbsp; <input name="input_7" type="text" class="dynamic-field"></p>

    <p><input name="button_12" type="button" value="Кнопка 1" class="dynamic-field"></p>
    <p><input name="button_28" type="button" value="Кнопка 2" class="dynamic-field"></p>
    <p><input name="button_88" type="button" value="Кнопка 4" class="dynamic-field"></p>
    <p><input name="button_33" type="button" value="Кнопка 3" class="dynamic-field"></p>
    <p><input name="button_1" type="button" value="Кнопка 8" class="dynamic-field"></p>

    <hr>
    <p><a href="/">← На главную</a> | <a href="/api/jokes">Посмотреть JSON</a></p>

    {{-- Подключаем наш JS скрипт --}}
    <script src="/js/dynamic-fields.js"></script>
    <script src="/js/tracker.js"></script>
</body>
</html>