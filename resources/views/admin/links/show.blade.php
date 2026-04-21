<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.links.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Chi tiết Link: <span class="font-mono text-indigo-600">{{ $link->short_code }}</span></h2>
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('admin.links.toggle', $link) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg transition
                        {{ $link->is_active ? 'text-yellow-700 bg-yellow-50 hover:bg-yellow-100' : 'text-green-700 bg-green-50 hover:bg-green-100' }}">
                        @if($link->is_active)
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            Tắt link
                        @else
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Bật link
                        @endif
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.links.destroy', $link) }}" onsubmit="return confirm('Xóa link này?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Xóa
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2">
                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Info Panel -->
                <div class="space-y-5">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-semibold text-gray-700">Thông tin link</h3>
                            @if($link->isAccessible())
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Hoạt động</span>
                            @elseif(!$link->is_active)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Đã tắt</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Hết hạn</span>
                            @endif
                        </div>
                        <div class="space-y-3 text-sm">
                            <div>
                                <p class="text-xs text-gray-400 mb-1">Link rút gọn</p>
                                <div class="flex items-center gap-2 bg-indigo-50 rounded-lg px-3 py-2">
                                    <span class="flex-1 font-mono text-indigo-700 text-sm">{{ $link->short_url }}</span>
                                    <a href="{{ $link->short_url }}" target="_blank" class="text-indigo-400 hover:text-indigo-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </div>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 mb-1">URL gốc</p>
                                <p class="text-gray-700 break-all">{{ $link->original_url }}</p>
                            </div>
                            @if($link->title)
                            <div>
                                <p class="text-xs text-gray-400 mb-1">Tên</p>
                                <p class="text-gray-700">{{ $link->title }}</p>
                            </div>
                            @endif
                            <div class="flex justify-between py-2 border-t border-gray-50">
                                <span class="text-gray-500">Người tạo</span>
                                <span class="font-medium text-gray-700">{{ $link->user->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Tổng clicks</span>
                                <span class="font-bold text-blue-600">{{ number_format($link->clicks_count) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Ngày tạo</span>
                                <span class="text-gray-700">{{ $link->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            @if($link->expires_at)
                            <div class="flex justify-between">
                                <span class="text-gray-500">Hết hạn</span>
                                <span class="text-gray-700">{{ $link->expires_at->format('d/m/Y H:i') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- QR Code -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Mã QR</h3>
                        <div class="inline-block p-3 bg-white border-2 border-gray-200 rounded-xl">
                            <img src="{{ route('links.qr', $link) }}" alt="QR Code" class="w-40 h-40" />
                        </div>
                    </div>
                </div>

                <!-- Right -->
                <div class="lg:col-span-2 space-y-5">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Lượt click 7 ngày qua</h3>
                        <canvas id="clicksChart" height="80"></canvas>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h3 class="text-sm font-semibold text-gray-700">Lượt click gần đây</h3>
                        </div>
                        @if($recentClicks->isEmpty())
                        <div class="text-center py-10">
                            <p class="text-sm text-gray-400">Chưa có lượt click nào</p>
                        </div>
                        @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-50">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">IP</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Referer</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">User Agent</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Thời gian</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach($recentClicks as $click)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-3 text-sm font-mono text-gray-600">{{ $click->ip_address ?? '-' }}</td>
                                        <td class="px-6 py-3 text-sm text-gray-500">{{ $click->referer ? parse_url($click->referer, PHP_URL_HOST) : 'Direct' }}</td>
                                        <td class="px-6 py-3 text-xs text-gray-400 truncate max-w-xs" title="{{ $click->user_agent }}">{{ Str::limit($click->user_agent, 40) }}</td>
                                        <td class="px-6 py-3 text-sm text-gray-500">{{ $click->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('clicksChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: {!! $clicksData->pluck('date')->toJson() !!},
                datasets: [{
                    label: 'Lượt click',
                    data: {!! $clicksData->pluck('count')->toJson() !!},
                    backgroundColor: 'rgba(124, 58, 237, 0.8)',
                    borderRadius: 6,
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
