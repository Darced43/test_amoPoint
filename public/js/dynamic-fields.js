// Ждём загрузки страницы
document.addEventListener('DOMContentLoaded', function() {
    
    // Находим селект и все поля
    const typeSelect = document.querySelector('select[name="type_val"]');
    const allFields = document.querySelectorAll('.dynamic-field');
    
    // Если селекта нет на странице - выходим
    if (!typeSelect) return;
    
    // Функция показа/скрытия полей
    function updateFields() {
        const selectedValue = typeSelect.value;
        
        allFields.forEach(function(field) {
            const fieldName = field.name || '';
            // Показываем поле, если его name содержит "_{выбранное_значение}"
            // Например: input_1 покажется при выборе "1"
            const shouldShow = fieldName.includes('_' + selectedValue);
            
            if (shouldShow) {
                field.style.display = '';
                // Скрываем/показываем также родительский <p>
                const parent = field.closest('p');
                if (parent) parent.style.display = '';
            } else {
                field.style.display = 'none';
                const parent = field.closest('p');
                if (parent) parent.style.display = 'none';
            }
        });
    }
    
    // Слушаем изменение селекта
    typeSelect.addEventListener('change', updateFields);
    
    // Применяем сразу при загрузке
    updateFields();
});