<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>📊 Статистика посещений</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        body { font-family: system-ui, sans-serif; background: #f1f5f9; padding: 20px; margin: 0; }
        .wrap { max-width: 1000px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .card { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        h3 { margin: 0 0 15px 0; color: #0f172a; font-size: 1.1rem; }
        canvas { max-height: 320px; width: 100%; }
        .empty { color: #64748b; text-align: center; padding: 40px 0; font-size: 0.9rem; }
        .footer { text-align: center; padding: 20px; color: #64748b; font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <h3>🕐 Уникальные посещения по часам</h3>
        <canvas id="hChart"></canvas>
    </div>
    <div class="card">
        <h3>🌍 Топ городов</h3>
        <canvas id="cChart"></canvas>
    </div>
</div>
<div class="footer">
    Данные за последние 24 часа | Обновлено: {{ now()->format('H:i') }}
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const hL = @json($hLabels ?? []);
    const hC = @json($hCounts ?? []).map(Number);
    const cL = @json($cLabels ?? []);
    const cC = @json($cCounts ?? []).map(Number);

    console.log('📦 Chart data:', { hL, hC, cL, cC });

    const initChart = (canvasId, type, labels, counts, extraOpts = {}) => {
        const canvas = document.getElementById(canvasId);
        if (!canvas) {
            console.warn(`❌ Canvas #${canvasId} not found`);
            return;
        }
        if (!labels.length || !counts.length) {
            canvas.parentElement.innerHTML = '<p class="empty">📭 Нет данных за период</p>';
            return;
        }
        try {
            new Chart(canvas, {
                type: type,  // ✅ Исправлено: убрана лишняя запятая
                data: {      // ✅ Добавлено: обертка data
                    labels: labels,  // ✅ Исправлено: правильное имя переменной
                    datasets: [{
                        label: type === 'doughnut' ? 'Визиты' : 'Уникальные IP',
                        data: counts,  // ✅ Исправлено: правильное имя переменной
                        backgroundColor: type === 'doughnut' 
                            ? ['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6','#ec4899','#06b6d4','#84cc16']
                            : 'rgba(59,130,246,0.6)',
                        borderWidth: 1,
                        borderColor: type === 'doughnut' ? '#fff' : '#3b82f6'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    ...extraOpts
                }
            });
        } catch (e) {
            console.error(`❌ Chart ${canvasId} error:`, e.message);
        }
    };

    // 📊 Горизонтальный бар: Y=время, X=количество
    initChart('hChart', 'bar', hL, hC, {
        indexAxis: 'y',
        scales: {
            x: { 
                beginAtZero: true, 
                ticks: { 
                    stepSize: 1,
                    precision: 0  // ✅ Только целые числа
                }, 
                title: { 
                    display: true, 
                    text: 'Уникальные визиты' 
                },
                max: Math.max(...hC, 3) + 1  // ✅ Динамический максимум
            },
            y: { 
                grid: { display: false }, 
                title: { 
                    display: true, 
                    text: 'Время' 
                },
                ticks: {
                    font: {
                        size: 12  // ✅ Размер шрифта для меток
                    }
                }
            }
        },
        // ✅ Контроль размера столбцов
        barPercentage: 0.5,  // Ширина столбца относительно доступного пространства (0-1)
        categoryPercentage: 0.8  // Пространство между группами столбцов
    });
    
    // 🥧 Круговая диаграмма по городам
    initChart('cChart', 'doughnut', cL, cC, {
        cutout: '65%',
        plugins: {
            legend: { position: 'bottom', labels: { padding: 12 } },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        const total = ctx.dataset.data.reduce((a,b) => a+b, 0);
                        const pct = total ? Math.round(ctx.parsed/total*100) : 0;
                        return `${ctx.label}: ${ctx.parsed} (${pct}%)`;
                    }
                }
            }
        }
    });
});
</script>
</body>
</html>