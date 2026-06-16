@extends('admin.layouts.admin')

@section('title', 'Manajemen Meja Cafe')

@section('content')
<div x-data="{ 
    modalOpen: false, 
    editMode: false,
    tableName: '',
    tableStatus: 'available',
    categoryId: null,
    actionUrl: '',
    
    openCreate() {
        this.editMode = false;
        this.tableName = '';
        this.tableStatus = 'available';
        this.actionUrl = '{{ route('admin.tables.store') }}';
        this.modalOpen = true;
    },
    
    openEdit(id, name, status) {
        this.editMode = true;
        this.tableName = name;
        this.tableStatus = status;
        this.actionUrl = '{{ route('admin.tables.index') }}/' + id;
        this.modalOpen = true;
    }
}">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Daftar Meja</h2>
            <p class="text-slate-500">Kelola nomor meja dan monitor status ketersediaan.</p>
        </div>
        <button @click="openCreate()" class="flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Tambah Meja
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($tables as $table)
        <div class="p-6 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:shadow-md h-full flex flex-col">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 {{ $table->status == 'available' ? 'text-emerald-600 bg-emerald-50 dark:bg-emerald-900/10' : 'text-red-600 bg-red-50 dark:bg-red-900/10' }} rounded-2xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"></path></svg>
                </div>
                <div class="flex gap-1">
                    <button @click="openEdit({{ $table->id }}, '{{ $table->name }}', '{{ $table->status }}')" class="p-2 text-slate-400 hover:text-blue-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </button>
                    <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus meja ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-slate-400 hover:text-red-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-slate-100 mb-1 leading-tight">{{ $table->name }}</h3>
            <p class="text-xs font-black tracking-widest mt-1 {{ $table->status == 'available' ? 'text-emerald-500' : 'text-red-500' }}">
                {{ strtoupper($table->status == 'available' ? 'TERSEDIA' : 'TERISI') }}
            </p>
        </div>
        @endforeach
    </div>

    <!-- Premium Modal -->
    <template x-teleport="body">
        <div x-show="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <!-- Backdrop -->
            <div x-show="modalOpen" 
                 x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="transition ease-in duration-200" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" 
                 @click="modalOpen = false"></div>

            <!-- Modal Content -->
            <div x-show="modalOpen" 
                 x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0 scale-95" 
                 x-transition:enter-end="opacity-100 scale-100" 
                 x-transition:leave="transition ease-in duration-200" 
                 x-transition:leave-start="opacity-100 scale-100" 
                 x-transition:leave-end="opacity-0 scale-95" 
                 class="relative w-full max-w-lg bg-white dark:bg-slate-900 rounded-[40px] shadow-2xl border border-white dark:border-slate-800 p-8">
                
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-100" x-text="editMode ? 'Edit Meja' : 'Tambah Meja'"></h3>
                    <button @click="modalOpen = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form :action="actionUrl" method="POST">
                    @csrf
                    <template x-if="editMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Nama / Nomor Meja</label>
                            <input type="text" name="name" x-model="tableName" 
                                class="w-full px-6 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-800 dark:text-slate-100"
                                placeholder="Contoh: Meja 04" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Status</label>
                            <select name="status" x-model="tableStatus" class="w-full px-6 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-800 dark:text-slate-100" required>
                                <option value="available">Tersedia (Kosong)</option>
                                <option value="occupied">Terisi (Pelanggan)</option>
                            </select>
                        </div>

                        <div class="pt-4 grid grid-cols-2 gap-4">
                            <button type="button" @click="modalOpen = false" class="py-4 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold rounded-2xl hover:bg-slate-200 transition-all">
                                Batal
                            </button>
                            <button type="submit" class="py-4 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all">
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
@endsection
