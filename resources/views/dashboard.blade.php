<x-app-layout>
    <x-slot name="header">لوحة التحكم</x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="الجهات المضافة" :value="$stats['organizations']">
                <x-slot name="icon"><x-heroicon-o-building-office-2 class="h-5.5 w-5.5" /></x-slot>
            </x-stat-card>

            <x-stat-card label="إجمالي التقديمات" :value="$stats['applications']">
                <x-slot name="icon"><x-heroicon-o-document-text class="h-5.5 w-5.5" /></x-slot>
            </x-stat-card>

            <x-stat-card label="مقابلات قادمة" :value="$stats['upcoming_interviews']" color="indigo">
                <x-slot name="icon"><x-heroicon-o-user-group class="h-5.5 w-5.5" /></x-slot>
            </x-stat-card>

            <x-stat-card label="اختبارات قادمة" :value="$stats['upcoming_tests']" color="amber">
                <x-slot name="icon"><x-heroicon-o-pencil-square class="h-5.5 w-5.5" /></x-slot>
            </x-stat-card>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="وظائف" :value="$stats['jobs']">
                <x-slot name="icon"><x-heroicon-o-briefcase class="h-5.5 w-5.5" /></x-slot>
            </x-stat-card>

            <x-stat-card label="تدريب" :value="$stats['internships']">
                <x-slot name="icon"><x-heroicon-o-academic-cap class="h-5.5 w-5.5" /></x-slot>
            </x-stat-card>

            <x-stat-card label="تمهير" :value="$stats['tamheer']">
                <x-slot name="icon"><x-heroicon-o-sparkles class="h-5.5 w-5.5" /></x-slot>
            </x-stat-card>

            <x-stat-card label="تدريب تعاوني" :value="$stats['coop']">
                <x-slot name="icon"><x-heroicon-o-user-group class="h-5.5 w-5.5" /></x-slot>
            </x-stat-card>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-stat-card label="مقبول" :value="$stats['accepted']" color="emerald">
                <x-slot name="icon"><x-heroicon-o-check-circle class="h-5.5 w-5.5" /></x-slot>
            </x-stat-card>

            <x-stat-card label="مرفوض" :value="$stats['rejected']" color="rose">
                <x-slot name="icon"><x-heroicon-o-x-circle class="h-5.5 w-5.5" /></x-slot>
            </x-stat-card>

            <x-stat-card label="تحت المراجعة" :value="$stats['under_review']" color="amber">
                <x-slot name="icon"><x-heroicon-o-clock class="h-5.5 w-5.5" /></x-slot>
            </x-stat-card>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <x-chart-card title="توزيع الطلبات حسب الحالة" chart-id="statusChart" :empty="$statusChart->isEmpty()" />
            <x-chart-card title="توزيع الطلبات حسب نوع الفرصة" chart-id="typeChart" :empty="$typeChart->isEmpty()" />
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <x-chart-card title="عدد التقديمات لكل شهر" chart-id="monthlyChart" />
            <x-chart-card title="أكثر الجهات التي تم التقديم عليها" chart-id="topOrgsChart" :empty="$topOrganizations->isEmpty()" />
        </div>
    </div>

    <script>
        function chartReady(chartId) {
    const card = document.getElementById(`${chartId}-card`);

    if (card && card._x_dataStack) {
        card._x_dataStack[0].loading = false;
    }
}
        window.addEventListener('load', function () {
            var palette = {
                blue: '#3b82f6', violet: '#8b5cf6', amber: '#f59e0b',
                emerald: '#10b981', rose: '#f43f5e', indigo: '#6366f1',
                slate: '#94a3b8', zinc: '#71717a',
            };

            var isDark = document.documentElement.classList.contains('dark');
            var gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)';
            var textColor = isDark ? '#a1a1aa' : '#71717a';

            Chart.defaults.font.family = "Tajawal, Figtree, sans-serif";
            Chart.defaults.color = textColor;

            var statusData = @json($statusChart);
            if (statusData.length && document.getElementById('statusChart')) {
                new Chart(document.getElementById('statusChart'), {
                    type: 'doughnut',
                    data: {
                        labels: statusData.map(s => s.label),
                        datasets: [{
                            data: statusData.map(s => s.value),
                            backgroundColor: statusData.map(s => palette[s.color] || palette.slate),
                            borderWidth: 0,
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        cutout: '65%',
                        plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, usePointStyle: true, padding: 14 } } },
                    },
                });

            }


            chartReady('statusChart');

            var typeData = @json($typeChart);
            if (typeData.length && document.getElementById('typeChart')) {
                new Chart(document.getElementById('typeChart'), {
                    type: 'doughnut',
                    data: {
                        labels: typeData.map(t => t.label),
                        datasets: [{
                            data: typeData.map(t => t.value),
                            backgroundColor: typeData.map(t => palette[t.color] || palette.slate),
                            borderWidth: 0,
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        cutout: '65%',
                        plugins: { legend: { position: 'bottom', labels: { boxWidth: 8, usePointStyle: true, padding: 14 } } },
                    },
                });
            }
            chartReady('typeChart');

            var monthlyData = @json($monthlyChart);
            new Chart(document.getElementById('monthlyChart'), {
                type: 'bar',
                data: {
                    labels: monthlyData.map(m => m.label),
                    datasets: [{
                        label: 'التقديمات',
                        data: monthlyData.map(m => m.value),
                        backgroundColor: palette.indigo,
                        borderRadius: 6,
                        maxBarThickness: 36,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } },
                    },
                },
            });
            chartReady('monthlyChart');

            var topOrgs = @json($topOrganizations->map(fn ($o) => ['name' => $o->name, 'count' => $o->applications_count]));
            if (topOrgs.length && document.getElementById('topOrgsChart')) {
                new Chart(document.getElementById('topOrgsChart'), {
                    type: 'bar',
                    data: {
                        labels: topOrgs.map(o => o.name),
                        datasets: [{
                            label: 'عدد التقديمات',
                            data: topOrgs.map(o => o.count),
                            backgroundColor: palette.blue,
                            borderRadius: 6,
                            maxBarThickness: 28,
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } },
                            y: { grid: { display: false } },
                        },
                    },
                });
            }
            chartReady('topOrgsChart');
        });
    </script>
</x-app-layout>
