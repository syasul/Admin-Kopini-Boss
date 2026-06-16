@extends('admin.layouts.admin')

@section('title', 'Detail Transaksi #' . $order->receipt_number)

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-2 text-slate-500 hover:text-slate-800 dark:hover:text-slate-100 transition-colors mb-2 text-sm font-bold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Transaksi
        </a>
        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Struk #{{ $order->receipt_number }}</h2>
        <p class="text-slate-500">Rincian lengkap dari transaksi penjualan ini.</p>
    </div>
    <button onclick="window.print()" class="flex items-center gap-2 px-6 py-3 bg-slate-900 dark:bg-blue-600 text-white font-bold rounded-2xl hover:bg-slate-800 dark:hover:bg-blue-700 transition-all shadow-md">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-3a2 2 0 00-2-2H9a2 2 0 00-2 2v3a2 2 0 002 2zm5-17h2a2 2 0 002-2H9a2 2 0 002 2z"></path></svg>
        Cetak Struk
    </button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <!-- Items Detail Table -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden p-8">
        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-6">Daftar Item</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4 text-center">Harga Satuan</th>
                        <th class="px-6 py-4 text-center">Qty</th>
                        <th class="px-6 py-4 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td class="px-6 py-5">
                            <div class="font-bold text-slate-800 dark:text-slate-100">{{ $item->product->name }}</div>
                            <div class="text-xs text-slate-400">SKU: {{ $item->product->sku }}</div>
                            
                            @if($item->modifiers->isNotEmpty())
                            <div class="mt-2 pl-4 border-l-2 border-slate-200 dark:border-slate-700 space-y-1">
                                @foreach($item->modifiers as $mod)
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    + {{ $mod->name }} 
                                    @if($mod->price_adjustment > 0)
                                    (+Rp {{ number_format($mod->price_adjustment, 0, ',', '.') }})
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </td>
                        <td class="px-6 py-5 text-center font-medium text-slate-600 dark:text-slate-400">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-5 text-center font-bold text-slate-800 dark:text-slate-100">
                            {{ $item->quantity }}
                        </td>
                        <td class="px-6 py-5 text-right font-bold text-slate-800 dark:text-slate-100">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-800 flex justify-end">
            <div class="w-full sm:w-64 space-y-4">
                <div class="flex justify-between text-sm text-slate-500">
                    <span>Subtotal</span>
                    <span class="font-medium text-slate-800 dark:text-slate-100">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-lg font-black pt-2 border-t border-dashed border-slate-200 dark:border-slate-700">
                    <span class="text-slate-800 dark:text-slate-100">Total Akhir</span>
                    <span class="text-blue-600 dark:text-blue-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Metadata Details card -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm p-8 space-y-6">
        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 pb-4 border-b border-slate-100 dark:border-slate-800">Informasi Transaksi</h3>
        
        <div class="space-y-4 text-sm">
            <div>
                <span class="block text-xs text-slate-400 uppercase font-bold tracking-wider mb-1">Status Pembayaran</span>
                <span class="px-4 py-1.5 rounded-full text-xs font-black inline-block {{ $order->status == 'completed' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400' : 'bg-orange-100 text-orange-700 dark:bg-orange-900/20 dark:text-orange-400' }}">
                    {{ strtoupper($order->status == 'completed' ? 'Lunas / Berhasil' : 'Pending') }}
                </span>
            </div>

            <div>
                <span class="block text-xs text-slate-400 uppercase font-bold tracking-wider mb-1">Metode Pembayaran</span>
                <span class="font-bold text-slate-800 dark:text-slate-100 uppercase">{{ $order->payment_method ?? 'Cash' }}</span>
            </div>

            <div>
                <span class="block text-xs text-slate-400 uppercase font-bold tracking-wider mb-1">Meja / Area</span>
                <span class="font-bold text-slate-800 dark:text-slate-100">{{ $order->table->name ?? 'Penjualan Langsung (Retail)' }}</span>
            </div>

            <div>
                <span class="block text-xs text-slate-400 uppercase font-bold tracking-wider mb-1">Kasir</span>
                <span class="font-bold text-slate-800 dark:text-slate-100">{{ $order->user->name ?? 'Sistem' }}</span>
            </div>

            @if($order->shift_id)
            <div>
                <span class="block text-xs text-slate-400 uppercase font-bold tracking-wider mb-1">ID Shift</span>
                <span class="font-mono text-slate-600 dark:text-slate-300">#SHIFT-{{ $order->shift_id }}</span>
            </div>
            @endif

            <div>
                <span class="block text-xs text-slate-400 uppercase font-bold tracking-wider mb-1">Waktu Transaksi</span>
                <span class="font-bold text-slate-800 dark:text-slate-100">{{ $order->created_at->format('d F Y - H:i:s') }}</span>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .lg\:col-span-2, .lg\:col-span-2 * {
        visibility: visible;
    }
    .lg\:col-span-2 {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }
}
</style>
@endsection
