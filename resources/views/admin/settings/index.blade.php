@extends('admin.layouts.admin')

@section('title', 'Pengaturan Aplikasi')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Konfigurasi Sistem</h2>
    <p class="text-slate-500">Sesuaikan mode aplikasi sesuai kebutuhan bisnis Anda.</p>
</div>

<div class="max-w-2xl bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm p-8">
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <div class="space-y-8">
            <div>
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-4">Mode POS (Point of Sale)</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="relative flex p-5 cursor-pointer rounded-2xl border-2 transition-all {{ ($settings['pos_mode'] ?? 'retail') == 'retail' ? 'border-blue-600 bg-blue-50 dark:bg-blue-900/10' : 'border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50' }}">
                        <input type="radio" name="pos_mode" value="retail" class="sr-only" {{ ($settings['pos_mode'] ?? 'retail') == 'retail' ? 'checked' : '' }}>
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-white dark:bg-slate-900 rounded-xl shadow-sm">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            </div>
                            <div>
                                <span class="block text-sm font-bold text-slate-800 dark:text-slate-100 uppercase">Mode Ritel</span>
                                <span class="block text-xs text-slate-500">Stok & Barcode</span>
                            </div>
                        </div>
                    </label>

                    <label class="relative flex p-5 cursor-pointer rounded-2xl border-2 transition-all {{ ($settings['pos_mode'] ?? 'retail') == 'cafe' ? 'border-blue-600 bg-blue-50 dark:bg-blue-900/10' : 'border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50' }}">
                        <input type="radio" name="pos_mode" value="cafe" class="sr-only" {{ ($settings['pos_mode'] ?? 'retail') == 'cafe' ? 'checked' : '' }}>
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-white dark:bg-slate-900 rounded-xl shadow-sm">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"></path></svg>
                            </div>
                            <div>
                                <span class="block text-sm font-bold text-slate-800 dark:text-slate-100 uppercase">Mode Cafe</span>
                                <span class="block text-xs text-slate-500">Manajemen Meja</span>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                <button type="submit" class="w-full py-4 bg-slate-900 dark:bg-blue-600 text-white font-bold rounded-2xl shadow-xl hover:bg-slate-800 dark:hover:bg-blue-700 transition-all">
                    Simpan Pengaturan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
