@extends('admin.layouts.admin')

@section('title', 'Ringkasan Bisnis')

@section('content')
<!-- KPI Stat Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Today's Revenue -->
    <div class="p-6 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:shadow-md">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 text-emerald-600 bg-emerald-50 dark:bg-emerald-900/10 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Penjualan Hari Ini</p>
        <h3 class="text-2xl font-black mt-1 text-slate-800 dark:text-slate-100">Rp {{ number_format($totalSalesToday, 0, ',', '.') }}</h3>
    </div>

    <!-- Today's Orders -->
    <div class="p-6 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:shadow-md">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 text-blue-600 bg-blue-50 dark:bg-blue-900/10 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
        </div>
        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Pesanan Hari Ini</p>
        <h3 class="text-2xl font-black mt-1 text-slate-800 dark:text-slate-100">{{ $totalOrdersToday }} Transaksi</h3>
    </div>

    <!-- Active Shifts -->
    <div class="p-6 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:shadow-md">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 text-purple-600 bg-purple-50 dark:bg-purple-900/10 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
        </div>
        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Kasir Bertugas (Shift Aktif)</p>
        <h3 class="text-2xl font-black mt-1 text-slate-800 dark:text-slate-100">{{ $activeShifts->count() }} Orang</h3>
    </div>

    <!-- Low Stock warning -->
    <div class="p-6 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:shadow-md">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 text-orange-600 bg-orange-50 dark:bg-orange-900/10 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
        </div>
        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Peringatan Menipis</p>
        <h3 class="text-2xl font-black mt-1 text-red-600 dark:text-red-400">{{ $lowStockProducts->count() }} Produk</h3>
    </div>
</div>

<!-- Sales Trend & Payment Method Split -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Chart -->
    <div class="lg:col-span-2 p-8 bg-white dark:bg-slate-900 rounded-[40px] border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">Tren Pendapatan</h3>
                <p class="text-xs text-slate-500">Omset harian 7 hari terakhir.</p>
            </div>
        </div>
        <div class="h-64">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <!-- Payments split card -->
    <div class="p-8 bg-white dark:bg-slate-900 rounded-[40px] border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
        <div>
            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">Pembayaran Hari Ini</h3>
            <p class="text-xs text-slate-500 mb-6">Breakdown per-tipe transaksi masuk.</p>
            
            <div class="space-y-6">
                <!-- Cash -->
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-bold text-slate-700 dark:text-slate-300">Tunai (Cash Drawer)</span>
                        <span class="font-bold text-slate-900 dark:text-slate-100">Rp {{ number_format($cashSalesToday, 0, ',', '.') }}</span>
                    </div>
                    @php
                        $totalSales = $cashSalesToday + $qrisSalesToday + $cardSalesToday;
                        $pctCash = $totalSales > 0 ? ($cashSalesToday / $totalSales) * 100 : 0;
                        $pctQris = $totalSales > 0 ? ($qrisSalesToday / $totalSales) * 100 : 0;
                        $pctCard = $totalSales > 0 ? ($cardSalesToday / $totalSales) * 100 : 0;
                    @endphp
                    <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                        <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $pctCash }}%"></div>
                    </div>
                </div>

                <!-- QRIS -->
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-bold text-slate-700 dark:text-slate-300">QRIS Digital</span>
                        <span class="font-bold text-slate-900 dark:text-slate-100">Rp {{ number_format($qrisSalesToday, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                        <div class="bg-blue-500 h-full rounded-full" style="width: {{ $pctQris }}%"></div>
                    </div>
                </div>

                <!-- Card -->
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-bold text-slate-700 dark:text-slate-300">Debit / Kredit</span>
                        <span class="font-bold text-slate-900 dark:text-slate-100">Rp {{ number_format($cardSalesToday, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                        <div class="bg-purple-500 h-full rounded-full" style="width: {{ $pctCard }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <a href="{{ route('admin.reports.index') }}" class="mt-6 block text-center py-3 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-bold text-blue-600 dark:text-blue-400 rounded-xl transition-all">
            Lihat Analitik Lengkap &rarr;
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Orders -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-[30px] border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center">
            <h3 class="text-base font-bold text-slate-800 dark:text-slate-100">Transaksi Terbaru</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">No. Struk</th>
                        <th class="px-6 py-4">Meja</th>
                        <th class="px-6 py-4">Metode</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($recentOrders as $order)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-800 dark:text-slate-100">
                            <a href="{{ route('admin.orders.show', $order) }}" class="hover:text-blue-600">
                                #{{ $order->receipt_number }}
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-0.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 rounded text-xs font-bold">
                                {{ $order->table->name ?? 'Retail' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">{{ $order->payment_method ?? 'Cash' }}</td>
                        <td class="px-6 py-4 font-bold text-slate-800 dark:text-slate-100">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black {{ $order->status == 'completed' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400' : 'bg-orange-100 text-orange-700 dark:bg-orange-900/20 dark:text-orange-400' }}">
                                {{ strtoupper($order->status == 'completed' ? 'Lunas' : 'Pending') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada transaksi hari ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Side widgets: Top Products & Low stock -->
    <div class="space-y-8">
        <!-- Top Products Widget -->
        <div class="p-6 bg-white dark:bg-slate-900 rounded-[30px] border border-slate-200 dark:border-slate-800 shadow-sm">
            <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4">Terlaris Hari Ini</h3>
            <div class="space-y-4">
                @forelse($topProducts as $p)
                <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-800/30 rounded-2xl">
                    <div>
                        <p class="font-bold text-sm text-slate-800 dark:text-slate-100">{{ $p->name }}</p>
                        <p class="text-xs text-slate-400">{{ $p->qty_sold }} unit terjual</p>
                    </div>
                    <span class="font-bold text-sm text-blue-600 dark:text-blue-400">Rp {{ number_format($p->revenue, 0, ',', '.') }}</span>
                </div>
                @empty
                <div class="text-center py-4 text-slate-400 text-sm">Belum ada produk terjual.</div>
                @endforelse
            </div>
        </div>

        <!-- Low Stock warning widget -->
        <div class="p-6 bg-white dark:bg-slate-900 rounded-[30px] border border-slate-200 dark:border-slate-800 shadow-sm">
            <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 mb-4">Peringatan Sisa Stok</h3>
            <div class="space-y-3">
                @forelse($lowStockProducts->take(4) as $product)
                <div class="flex items-center justify-between p-3 bg-red-50/50 dark:bg-red-900/5 rounded-2xl">
                    <div>
                        <p class="font-bold text-sm text-slate-800 dark:text-slate-100">{{ $product->name }}</p>
                        <p class="text-xs text-slate-400">Sisa stok: <span class="text-red-500 font-bold">{{ $product->stock }}</span></p>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-slate-400 text-sm">Semua stok aman.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Omset Harian',
                    data: {!! json_encode($chartData) !!},
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.04)',
                    borderWidth: 3.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#2563eb',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 1.5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(148, 163, 184, 0.08)' },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush
