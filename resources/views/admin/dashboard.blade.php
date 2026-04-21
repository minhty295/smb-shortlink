<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <div class="w-6 h-6 bg-purple-600 rounded flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm font-medium text-gray-500">Tổng người dùng</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalUsers) }}</p>
                    <a href="{{ route('admin.users.index') }}" class="text-xs text-indigo-600 hover:underline mt-1 block">Xem tất cả →</a>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm font-medium text-gray-500">Tổng links</p>
                    <p class="text-3xl font-bold text-indigo-600 mt-1">{{ number_format($totalLinks) }}</p>
                    <a href="{{ route('admin.links.index') }}" class="text-xs text-indigo-600 hover:underline mt-1 block">Xem tất cả →</a>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm font-medium text-gray-500">Links hoạt động</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ number_format($activeLinks) }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm font-medium text-gray-500">Tổng lượt click</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1">{{ number_format($totalClicks) }}</p>
                    <a href="{{ route('admin.reports.index') }}" class="text-xs text-indigo-600 hover:underline mt-1 block">Xem báo cáo →</a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Chart -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Lượt click toàn hệ thống (7 ngày)</h3>
                    <canvas id="clicksChart" height="90"></canvas>
                </div>

                <!-- Quick Links -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Truy cập nhanh</h3>
                    <div class="space-y-2">
                        <a href="{{ route('admin.links.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-purple-50 transition group">
                            <div class="w-9 h-9 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">Quản lý Links</p>
                                <p class="text-xs text-gray-400">{{ $totalLinks }} links</p>
                            </div>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-purple-50 transition group">
                            <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">Người dùng</p>
                                <p class="text-xs text-gray-400">{{ $totalUsers }} người dùng</p>
                            </div>
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-purple-50 transition group">
                            <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">Báo cáo</p>
                                <p class="text-xs text-gray-400">Xem phân tích</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Links Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-gray-700">Links mới nhất</h3>
                    <a href="{{ route('admin.links.index') }}" class="text-xs text-indigo-600 hover:underline">Xem tất cả →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-50">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Link</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Người tạo</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Clicks</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Trạng thái</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ngày tạo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($recentLinks as $link)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3">
                                    <a href="{{ route('admin.links.show', $link) }}" class="text-sm font-medium text-indigo-600 hover:underline">{{ $link->short_code }}</a>
                                    <p class="text-xs text-gray-400 truncate max-w-xs">{{ $link->title ?: $link->original_url }}</p>
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $link->user->name }}</td>
                                <td class="px-6 py-3 text-center text-sm font-semibold text-gray-700">{{ $link->clicks_count }}</td>
                                <td class="px-6 py-3 text-center">
                                    @if($link->isAccessible())
                                        <span class="px-2 py-0.5 rounded-full text-xs bg-green-100 text-green-800">Hoạt động</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">Tắt</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-500">{{ $link->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('clicksChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: {!! $clicksData->pluck('date')->toJson() !!},
                datasets: [{
                    label: 'Lượt click',
                    data: {!! $clicksData->pluck('count')->toJson() !!},
                    borderColor: '#7c3aed',
                    backgroundColor: 'rgba(124, 58, 237, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#7c3aed',
                    pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    </script>
</x-app-layout>
