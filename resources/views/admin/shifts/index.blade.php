@extends('admin.layouts.admin')

@section('title', 'Monitoring Shift Kasir')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Buku Shift & Rekonsiliasi</h2>
    <p class="text-slate-500">Pantau aktivitas kasir, jumlah laci uang tunai, dan audit selisih pembukuan.</p>
</div>

<div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
            <tr>
                <th class="px-8 py-5">Nama Kasir</th>
                <th class="px-8 py-5">Waktu Mulai</th>
                <th class="px-8 py-5">Waktu Selesai</th>
                <th class="px-8 py-5">Kas Awal</th>
                <th class="px-8 py-5">Estimasi Tunai</th>
                <th class="px-8 py-5">Kas Aktual (Laci)</th>
                <th class="px-8 py-5">Selisih Audit</th>
                <th class="px-8 py-5 text-center">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @foreach($shifts as $shift)
            @php
                $selisih = null;
                if ($shift->end_time !== null) {
                    $selisih = $shift->ending_cash - $shift->expected_cash;
                }
            @endphp
            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                <td class="px-8 py-5 font-bold text-slate-800 dark:text-slate-100">{{ $shift->user->name }}</td>
                <td class="px-8 py-5 text-slate-600 dark:text-slate-400 font-medium">{{ $shift->start_time->format('d M, H:i') }}</td>
                <td class="px-8 py-5 text-slate-500 font-medium">{{ $shift->end_time ? $shift->end_time->format('d M, H:i') : '-' }}</td>
                <td class="px-8 py-5 font-bold text-slate-700 dark:text-slate-300">Rp {{ number_format($shift->starting_cash, 0, ',', '.') }}</td>
                <td class="px-8 py-5 font-bold text-slate-700 dark:text-slate-300">
                    {{ $shift->end_time ? 'Rp ' . number_format($shift->expected_cash, 0, ',', '.') : '-' }}
                </td>
                <td class="px-8 py-5 font-bold text-slate-700 dark:text-slate-300">
                    {{ $shift->end_time ? 'Rp ' . number_format($shift->ending_cash, 0, ',', '.') : '-' }}
                </td>
                <td class="px-8 py-5 font-bold">
                    @if($selisih === null)
                        <span class="text-slate-400">-</span>
                    @elseif($selisih < 0)
                        <span class="text-red-600 dark:text-red-400">Rp {{ number_format($selisih, 0, ',', '.') }}</span>
                    @elseif($selisih > 0)
                        <span class="text-emerald-600 dark:text-emerald-400">+Rp {{ number_format($selisih, 0, ',', '.') }}</span>
                    @else
                        <span class="text-slate-500 font-medium">Sesuai</span>
                    @endif
                </td>
                <td class="px-8 py-5 text-center">
                    <span class="px-4 py-1 rounded-full text-xs font-bold {{ $shift->end_time ? 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' : 'bg-blue-100 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400' }}">
                        {{ $shift->end_time ? 'SELESAI' : 'AKTIF' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
