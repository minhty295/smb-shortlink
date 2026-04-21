<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('links.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $link->title ?: 'Chi tiết link' }}
                </h2>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('links.edit', $link) }}" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Chỉnh sửa
                </a>
                @if(auth()->user()->canToggleLinks())
                <form method="POST" action="{{ route('links.toggle', $link) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg transition
                        {{ $link->is_active ? 'text-yellow-700 bg-yellow-50 hover:bg-yellow-100' : 'text-green-700 bg-green-50 hover:bg-green-100' }}">
                        @if($link->is_active)
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        Vô hiệu hóa
                        @else
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Kích hoạt
                        @endif
                    </button>
                </form>
                @endif
                @if(auth()->user()->canDeleteLinks())
                <form method="POST" action="{{ route('links.destroy', $link) }}" onsubmit="return confirm('Xóa link này?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Xóa
                    </button>
                </form>
                @endif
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

                <!-- Left: Link Info + QR -->
                <div class="space-y-5">
                    <!-- Link Card -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-semibold text-gray-700">Link rút gọn</span>
                            @if($link->isAccessible())
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Hoạt động</span>
                            @elseif(!$link->is_active)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Đã tắt</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Hết hạn</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 bg-indigo-50 rounded-lg p-3 mb-4">
                            <span class="flex-1 text-indigo-700 font-mono text-sm truncate">{{ $link->short_url }}</span>
                            <button onclick="copyToClipboard('{{ $link->short_url }}')"
                                class="flex-shrink-0 text-indigo-500 hover:text-indigo-700 transition" title="Sao chép">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                            <a href="{{ $link->short_url }}" target="_blank" class="flex-shrink-0 text-indigo-500 hover:text-indigo-700 transition" title="Mở">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>

                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">URL gốc</span>
                                <a href="{{ $link->original_url }}" target="_blank" class="text-indigo-600 hover:underline max-w-[180px] truncate text-right" title="{{ $link->original_url }}">
                                    {{ parse_url($link->original_url, PHP_URL_HOST) }}
                                </a>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Tổng clicks</span>
                                <span class="font-semibold text-gray-900">{{ number_format($link->clicks_count) }}</span>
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

                    <!-- QR Code Card -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Mã QR</h3>
                        <div class="inline-block p-3 bg-white border-2 border-gray-200 rounded-xl">
                            <img src="{{ route('links.qr', $link) }}" alt="QR Code" class="w-48 h-48" />
                        </div>
                        <p class="text-xs text-gray-400 mt-3 mb-3">Quét để truy cập link gốc</p>
                        <a href="{{ route('links.qr', $link) }}" download="qr-{{ $link->short_code }}.svg"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Tải xuống QR
                        </a>
                    </div>
                </div>

                <!-- Right: Chart + Recent Clicks -->
                <div class="lg:col-span-2 space-y-5">
                    <!-- Chart -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Lượt click 7 ngày qua</h3>
                        <canvas id="clicksChart" height="80"></canvas>
                    </div>

                    <!-- Recent Clicks -->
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
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Thời gian</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach($recentClicks as $click)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-3 text-sm font-mono text-gray-600">{{ $click->ip_address ?? '-' }}</td>
                                        <td class="px-6 py-3 text-sm text-gray-500 truncate max-w-xs">{{ $click->referer ? parse_url($click->referer, PHP_URL_HOST) : 'Direct' }}</td>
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
        const ctx = document.getElementById('clicksChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! $clicksData->pluck('date')->toJson() !!},
                datasets: [{
                    label: 'Lượt click',
                    data: {!! $clicksData->pluck('count')->toJson() !!},
                    backgroundColor: 'rgba(99, 102, 241, 0.8)',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Đã sao chép: ' + text);
            });
        }
    </script>
</x-app-layout>
