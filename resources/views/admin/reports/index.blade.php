@extends('admin.layouts.admin')

@section('title', 'Laporan Rekap Penjualan')

@section('content')
<div class="mb-8 flex justify-between items-center print:hidden">
    <div>
        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Laporan Rekap Penjualan</h2>
        <p class="text-slate-500">Menganalisis performa bisnis, penjualan produk, dan pembayaran digital.</p>
    </div>
    <button onclick="window.print()" class="flex items-center gap-2 px-6 py-3 bg-slate-900 dark:bg-blue-600 text-white font-bold rounded-2xl hover:bg-slate-800 dark:hover:bg-blue-700 transition-all shadow-md">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-3a2 2 0 00-2-2H9a2 2 0 00-2 2v3a2 2 0 002 2zm5-17h2a2 2 0 002-2H9a2 2 0 002 2z"></path></svg>
        Cetak Laporan
    </button>
</div>

<!-- Header for Printing -->
<div class="hidden print:block mb-8 border-b-2 border-slate-300 pb-6">
    <div class="text-center">
        <h1 class="text-3xl font-black text-slate-900 uppercase">LAPORAN REKAPITULASI PENJUALAN</h1>
        <p class="text-slate-600 mt-1 font-bold">POS KASIR PRO SYSTEM</p>
        <p class="text-sm text-slate-500 mt-2">
            Periode: 
            @if($range === 'today') Hari Ini ({{ date('d F Y') }})
            @elseif($range === 'yesterday') Kemarin ({{ \Carbon\Carbon::yesterday()->format('d F Y') }})
            @elseif($range === 'last_7_days') 7 Hari Terakhir
            @elseif($range === 'this_month') Bulan Ini ({{ date('F Y') }})
            @elseif($range === 'custom') {{ date('d M Y', strtotime($startDateStr)) }} s.d {{ date('d M Y', strtotime($endDateStr)) }}
            @endif
        </p>
    </div>
</div>

<!-- Filters Panel (Hidden on Print) -->
<div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm p-6 mb-8 print:hidden">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Periode Waktu</label>
            <select name="range" onchange="this.form.submit()" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-blue-500">
                <option value="today" {{ $range == 'today' ? 'selected' : '' }}>Hari Ini</option>
                <option value="yesterday" {{ $range == 'yesterday' ? 'selected' : '' }}>Kemarin</option>
                <option value="last_7_days" {{ $range == 'last_7_days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                <option value="this_month" {{ $range == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="custom" {{ $range == 'custom' ? 'selected' : '' }}>Tanggal Custom</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Kasir</label>
            <select name="cashier_id" onchange="this.form.submit()" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Kasir</option>
                @foreach($cashiers as $c)
                <option value="{{ $c->id }}" {{ $cashierId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Metode Pembayaran</label>
            <select name="payment_method" onchange="this.form.submit()" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Metode</option>
                <option value="cash" {{ $paymentMethod == 'cash' ? 'selected' : '' }}>Tunai (Cash)</option>
                <option value="qris" {{ $paymentMethod == 'qris' ? 'selected' : '' }}>QRIS</option>
                <option value="card" {{ $paymentMethod == 'card' ? 'selected' : '' }}>Kartu (Debit/Credit)</option>
            </select>
        </div>

        <div class="lg:col-span-2 flex gap-4 {{ $range !== 'custom' ? 'opacity-40 pointer-events-none' : '' }}">
            <div class="w-1/2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Mulai</label>
                <input type="date" name="start_date" value="{{ $startDateStr }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="w-1/2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Selesai</label>
                <input type="date" name="end_date" value="{{ $endDateStr }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        @if($range === 'custom')
        <div class="lg:col-span-5 flex justify-end">
            <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl text-sm shadow-md hover:bg-blue-700 transition-colors">
                Terapkan Tanggal
            </button>
        </div>
        @endif
    </form>
</div>

<!-- KPI Dashboard Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="p-6 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <span class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Total Pendapatan</span>
        <h3 class="text-2xl font-black text-slate-800 dark:text-slate-100">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        <div class="text-xs text-slate-500 mt-2">Penjualan bersih yang berhasil</div>
    </div>

    <div class="p-6 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <span class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Total Transaksi</span>
        <h3 class="text-2xl font-black text-slate-800 dark:text-slate-100">{{ $totalOrders }}</h3>
        <div class="text-xs text-slate-500 mt-2">Jumlah nota struk tercetak</div>
    </div>

    <div class="p-6 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <span class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Aliran Kas Drawer (Tunai)</span>
        <h3 class="text-2xl font-black text-emerald-600 dark:text-emerald-400">Rp {{ number_format($cashSales, 0, ',', '.') }}</h3>
        <div class="text-xs text-slate-500 mt-2">Hanya penjualan fisik tunai</div>
    </div>

    <div class="p-6 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <span class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Pembayaran QRIS / Card</span>
        <h3 class="text-2xl font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($qrisSales + $cardSales, 0, ',', '.') }}</h3>
        <div class="text-xs text-slate-500 mt-2">QRIS: Rp {{ number_format($qrisSales, 0, ',', '.') }} | Card: Rp {{ number_format($cardSales, 0, ',', '.') }}</div>
    </div>
</div>

<!-- Graphs and Charts -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8 print:hidden">
    <!-- Trend Graph -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6">
        <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100 mb-4 uppercase tracking-wider">Tren Penjualan Harian</h4>
        <div class="h-64">
            <canvas id="salesTrendChart"></canvas>
        </div>
    </div>

    <!-- Category Distribution -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6">
        <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100 mb-4 uppercase tracking-wider">Breakdown Per Kategori</h4>
        <div class="h-64 flex items-center justify-center">
            @if($categoryBreakdown->isEmpty())
                <span class="text-slate-400 text-sm">Tidak ada data untuk diagram</span>
            @else
                <canvas id="categoryChart"></canvas>
            @endif
        </div>
    </div>
</div>

<!-- Detailed Data Breakdown -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <!-- Top Products Table -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-8 shadow-sm">
        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-6">Peringkat Produk Terlaris</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-center w-12">#</th>
                        <th class="px-6 py-4">Nama Produk</th>
                        <th class="px-6 py-4 text-center">SKU</th>
                        <th class="px-6 py-4 text-center">Jumlah Terjual</th>
                        <th class="px-6 py-4 text-right">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($topProducts as $index => $p)
                    <tr class="hover:bg-slate-50/20">
                        <td class="px-6 py-4 text-center font-bold text-slate-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 font-bold text-slate-800 dark:text-slate-100">{{ $p->name }}</td>
                        <td class="px-6 py-4 text-center font-mono text-xs text-slate-500">{{ $p->sku }}</td>
                        <td class="px-6 py-4 text-center font-bold text-slate-700 dark:text-slate-300">{{ $p->qty_sold }} unit</td>
                        <td class="px-6 py-4 text-right font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format($p->total_sales, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-400">Tidak ada data penjualan dalam periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Category Breakdown Table -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-8 shadow-sm">
        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-6">Kinerja Kategori</h3>
        <div class="space-y-4">
            @forelse($categoryBreakdown as $c)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ $c->name }}</span>
                    <span class="font-bold text-slate-900 dark:text-slate-100">Rp {{ number_format($c->sales_amount, 0, ',', '.') }}</span>
                </div>
                @php
                    $percentage = $totalRevenue > 0 ? ($c->sales_amount / $totalRevenue) * 100 : 0;
                @endphp
                <div class="w-full bg-slate-100 dark:bg-slate-800 h-2.5 rounded-full overflow-hidden">
                    <div class="bg-blue-600 h-full rounded-full" style="width: {{ $percentage }}%"></div>
                </div>
                <span class="text-[10px] text-slate-400 font-bold block mt-1">{{ number_format($percentage, 1) }}% dari total omset</span>
            </div>
            @empty
            <div class="text-center py-8 text-slate-400">Belum ada data.</div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Trend chart
        const trendCtx = document.getElementById('salesTrendChart')?.getContext('2d');
        if (trendCtx) {
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [{
                        label: 'Penjualan',
                        data: {!! json_encode($chartData) !!},
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.05)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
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
                            grid: { color: 'rgba(148, 163, 184, 0.1)' },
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
        }

        // Category breakdown chart
        const catCtx = document.getElementById('categoryChart')?.getContext('2d');
        if (catCtx) {
            const categories = {!! json_encode($categoryBreakdown->pluck('name')) !!};
            const sales = {!! json_encode($categoryBreakdown->pluck('sales_amount')) !!};
            
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: categories,
                    datasets: [{
                        data: sales,
                        backgroundColor: [
                            '#2563eb', // Blue
                            '#10b981', // Emerald
                            '#f59e0b', // Amber
                            '#ec4899', // Pink
                            '#8b5cf6', // Violet
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                padding: 15,
                                font: { size: 11 }
                            }
                        }
                    }
                }
            });
        }
    });
</script>

<style>
@media print {
    body {
        background: white !important;
        color: black !important;
    }
    .print\:hidden {
        display: none !important;
    }
    .bg-white, .dark\:bg-slate-900 {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }
    table {
        border-collapse: collapse !important;
        width: 100% !important;
    }
    th, td {
        border: 1px solid #cbd5e1 !important;
        padding: 8px !important;
    }
}
</style>
@endsection
