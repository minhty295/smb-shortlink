<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 bg-purple-600 rounded flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Báo cáo & Thống kê</h2>
            </div>
            <!-- Period Selector -->
            <div class="flex items-center gap-1 bg-gray-100 rounded-lg p-1">
                @foreach([7 => '7 ngày', 30 => '30 ngày', 90 => '90 ngày'] as $d => $label)
                <a href="{{ route('admin.reports.index', ['days' => $d]) }}"
                    class="px-3 py-1.5 text-sm font-medium rounded-md transition {{ $days == $d ? 'bg-white text-gray-800 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    {{ $label }}
                </a>
                @endforeach
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Summary Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Tổng người dùng</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($summary['total_users']) }}</p>
                    <p class="text-xs text-green-600 mt-1">+{{ $summary['new_users_today'] }} hôm nay</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Tổng links</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-1">{{ number_format($summary['total_links']) }}</p>
                    <p class="text-xs text-green-600 mt-1">+{{ $summary['links_today'] }} hôm nay</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Links hoạt động</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">{{ number_format($summary['active_links']) }}</p>
                    <p class="text-xs text-gray-400 mt-1">/ {{ number_format($summary['total_links']) }} tổng</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Tổng lượt click</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1">{{ number_format($summary['total_clicks']) }}</p>
                    <p class="text-xs text-green-600 mt-1">+{{ $summary['clicks_today'] }} hôm nay</p>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Lượt click theo ngày ({{ $days }} ngày)</h3>
                    <canvas id="clicksChart" height="120"></canvas>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Links mới theo ngày ({{ $days }} ngày)</h3>
                    <canvas id="linksChart" height="120"></canvas>
                </div>
            </div>

            <!-- Top Lists Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Top Links -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-700">Top 10 Links nhiều click nhất</h3>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @forelse($topLinks as $index => $link)
                        <div class="px-6 py-3 flex items-center gap-4 hover:bg-gray-50">
                            <span class="w-6 text-center text-xs font-bold {{ $index < 3 ? 'text-yellow-500' : 'text-gray-400' }}">{{ $index + 1 }}</span>
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('admin.links.show', $link) }}" class="text-sm font-semibold text-indigo-600 hover:underline font-mono">{{ $link->short_code }}</a>
                                <p class="text-xs text-gray-400 truncate">{{ $link->title ?: $link->original_url }}</p>
                                <p class="text-xs text-gray-400">by {{ $link->user->name }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-16 bg-gray-100 rounded-full h-1.5">
                                    <div class="bg-indigo-500 h-1.5 rounded-full"
                                        style="width: {{ $topLinks->first()->clicks_count > 0 ? ($link->clicks_count / $topLinks->first()->clicks_count * 100) : 0 }}%">
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-gray-700 w-8 text-right">{{ $link->clicks_count }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="px-6 py-8 text-center text-sm text-gray-400">Chưa có dữ liệu</div>
                        @endforelse
                    </div>
                </div>

                <!-- Top Users -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-700">Top 10 Người dùng hoạt động nhất</h3>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @forelse($topUsers as $index => $user)
                        <div class="px-6 py-3 flex items-center gap-4 hover:bg-gray-50">
                            <span class="w-6 text-center text-xs font-bold {{ $index < 3 ? 'text-yellow-500' : 'text-gray-400' }}">{{ $index + 1 }}</span>
                            <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0
                                {{ $user->isAdmin() ? 'bg-purple-100' : 'bg-indigo-100' }}">
                                <span class="text-xs font-bold {{ $user->isAdmin() ? 'text-purple-700' : 'text-indigo-700' }}">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-800">{{ $user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $user->email }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-blue-600">{{ number_format($user->total_clicks) }} <span class="text-xs font-normal text-gray-400">clicks</span></p>
                                <p class="text-xs text-gray-400">{{ $user->short_links_count }} links</p>
                            </div>
                        </div>
                        @empty
                        <div class="px-6 py-8 text-center text-sm text-gray-400">Chưa có dữ liệu</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const chartOptions = {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        };

        new Chart(document.getElementById('clicksChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: {!! $clicksData->pluck('date')->toJson() !!},
                datasets: [{
                    label: 'Lượt click',
                    data: {!! $clicksData->pluck('count')->toJson() !!},
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: {{ $days > 30 ? 2 : 4 }},
                }]
            },
            options: chartOptions
        });

        new Chart(document.getElementById('linksChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: {!! $linksData->pluck('date')->toJson() !!},
                datasets: [{
                    label: 'Links mới',
                    data: {!! $linksData->pluck('count')->toJson() !!},
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderRadius: 4,
                }]
            },
            options: chartOptions
        });
    </script>
</x-app-layout>
