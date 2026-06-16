@extends('admin.layouts.admin')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Daftar Transaksi</h2>
    <p class="text-slate-500">Pantau semua pesanan dan status pembayarannya.</p>
</div>

<div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
            <tr>
                <th class="px-8 py-5">No. Struk</th>
                <th class="px-8 py-5">Meja</th>
                <th class="px-8 py-5">Kasir</th>
                <th class="px-8 py-5">Metode</th>
                <th class="px-8 py-5">Total</th>
                <th class="px-8 py-5 text-center">Status</th>
                <th class="px-8 py-5 text-center">Waktu</th>
                <th class="px-8 py-5 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @foreach($orders as $order)
            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                <td class="px-8 py-5 font-bold text-slate-800 dark:text-slate-100">#{{ $order->receipt_number }}</td>
                <td class="px-8 py-5">
                    <span class="px-3 py-1 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 rounded-lg text-sm font-bold">
                        {{ $order->table->name ?? 'Retail' }}
                    </span>
                </td>
                <td class="px-8 py-5 font-medium text-slate-600 dark:text-slate-400">
                    {{ $order->user->name ?? '-' }}
                </td>
                <td class="px-8 py-5 font-medium text-slate-600 dark:text-slate-400 uppercase">
                    {{ $order->payment_method ?? '-' }}
                </td>
                <td class="px-8 py-5 font-bold text-blue-600 dark:text-blue-400">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </td>
                <td class="px-8 py-5 text-center">
                    <span class="px-4 py-1 rounded-full text-xs font-bold {{ $order->status == 'completed' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400' : 'bg-orange-100 text-orange-700 dark:bg-orange-900/20 dark:text-orange-400' }}">
                        {{ strtoupper($order->status == 'completed' ? 'SUDAH BAYAR' : 'PENDING') }}
                    </span>
                </td>
                <td class="px-8 py-5 text-center text-sm text-slate-500">
                    {{ $order->created_at->format('d M, H:i') }}
                </td>
                <td class="px-8 py-5 text-right">
                    <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center gap-1 text-sm font-bold text-blue-600 hover:text-blue-700 transition-colors">
                        Lihat Rincian
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
