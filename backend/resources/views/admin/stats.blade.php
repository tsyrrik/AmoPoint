<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Статистика посещений
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="bg-white p-6 shadow rounded">
                <h3 class="font-semibold mb-4">Уникальные посещения по часам (последние 24 ч)</h3>
                <canvas id="chartByHour"></canvas>
            </div>

            <div class="bg-white p-6 shadow rounded">
                <h3 class="font-semibold mb-4">Топ городов</h3>
                <canvas id="chartByCity"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const byHour = @json($byHour);
        const byCity = @json($byCity);

        // Горизонтальный bar: по ТЗ X = uniq, Y = час
        new Chart(document.getElementById('chartByHour'), {
            type: 'bar',
            data: {
                labels:   byHour.map(b => b.label),
                datasets: [{
                    label: 'Уникальных посещений',
                    data:  byHour.map(b => b.count),
                    backgroundColor: 'rgba(59, 130, 246, 0.6)',
                }],
            },
            options: {
                // The task requires X = unique visits and Y = hour, so this is intentionally horizontal.
                indexAxis: 'y',
                responsive: true,
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 } },
                },
            },
        });

        new Chart(document.getElementById('chartByCity'), {
            type: 'pie',
            data: {
                labels:   byCity.map(b => b.city),
                datasets: [{
                    data: byCity.map(b => b.count),
                }],
            },
            options: { responsive: true },
        });
    </script>
</x-app-layout>
