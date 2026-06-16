@extends('admin.layouts.admin')

@section('title', 'Manajemen Produk')

@section('content')
<div x-data="{ 
    modalOpen: false, 
    editMode: false,
    actionUrl: '',
    
    // Form fields
    p: {
        name: '',
        category_id: '',
        price: 0,
        stock: 0,
        sku: '',
        image_preview: null
    },
    
    openCreate() {
        this.editMode = false;
        this.p = { name: '', category_id: '', price: 0, stock: 0, sku: '', image_preview: null };
        this.actionUrl = '{{ route('admin.products.store') }}';
        this.modalOpen = true;
    },
    
    openEdit(data) {
        this.editMode = true;
        this.p = {
            name: data.name,
            category_id: data.category_id,
            price: data.price,
            stock: data.stock,
            sku: data.sku,
            image_preview: data.image ? '{{ asset('storage') }}/' + data.image : null
        };
        this.actionUrl = '{{ route('admin.products.index') }}/' + data.id;
        this.modalOpen = true;
    },

    handleImage(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (f) => { this.p.image_preview = f.target.result; };
            reader.readAsDataURL(file);
        }
    }
}">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Katalog Produk</h2>
            <p class="text-slate-500">Kelola stok dan harga produk Anda di sini.</p>
        </div>
        <button @click="openCreate()" class="flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Tambah Produk
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                <tr>
                    <th class="px-8 py-5">Produk</th>
                    <th class="px-8 py-5">Kategori</th>
                    <th class="px-8 py-5">Harga</th>
                    <th class="px-8 py-5 text-center">Stok</th>
                    <th class="px-8 py-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($products as $product)
                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4">
                            <div class="h-16 w-16 rounded-2xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="object-cover w-full h-full">
                                @else
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 dark:text-slate-100 text-lg">{{ $product->name }}</p>
                                <p class="text-xs text-slate-400 font-medium">SKU: {{ $product->sku ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 bg-blue-50 dark:bg-blue-900/10 text-blue-600 dark:text-blue-400 rounded-lg text-sm font-bold">
                            {{ $product->category->name }}
                        </span>
                    </td>
                    <td class="px-8 py-5 font-bold text-slate-800 dark:text-slate-100">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>
                    <td class="px-8 py-5 text-center">
                        <span class="px-4 py-1 rounded-full text-xs font-bold {{ $product->stock <= 0 ? 'bg-red-100 text-red-700 dark:bg-red-900/20 dark:text-red-400' : ($product->stock <= 10 ? 'bg-orange-100 text-orange-700 dark:bg-orange-900/20 dark:text-orange-400' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400') }}">
                            {{ $product->stock }} Unit
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <div class="flex justify-end gap-2">
                            <button @click="openEdit({{ json_encode($product) }})" class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-xl transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Premium Modal (Large) -->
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
                 class="relative w-full max-w-4xl bg-white dark:bg-slate-900 rounded-[40px] shadow-2xl border border-white dark:border-slate-800 p-10 overflow-y-auto max-h-[90vh]">
                
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-black text-slate-800 dark:text-slate-100" x-text="editMode ? 'Edit Produk' : 'Tambah Produk Baru'"></h3>
                    <button @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form :action="actionUrl" method="POST" enctype="multipart/form-data">
                    @csrf
                    <template x-if="editMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Nama Produk</label>
                                <input type="text" name="name" x-model="p.name" class="w-full px-6 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium" placeholder="Masukkan nama produk..." required>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Kategori</label>
                                    <select name="category_id" x-model="p.category_id" class="w-full px-6 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium" required>
                                        <option value="">Pilih</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">SKU</label>
                                    <input type="text" name="sku" x-model="p.sku" class="w-full px-6 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium" placeholder="SKU-XXX">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Harga (Rp)</label>
                                    <input type="number" name="price" x-model="p.price" class="w-full px-6 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Stok</label>
                                    <input type="number" name="stock" x-model="p.stock" class="w-full px-6 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium" required>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6 flex flex-col">
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Foto Produk</label>
                            <div class="flex-1 min-h-[200px] bg-slate-50 dark:bg-slate-800 rounded-[32px] border-2 border-dashed border-slate-200 dark:border-slate-700 flex flex-col items-center justify-center relative overflow-hidden group">
                                <template x-if="p.image_preview">
                                    <img :src="p.image_preview" class="absolute inset-0 w-full h-full object-cover transition-transform group-hover:scale-105 duration-500">
                                </template>
                                <template x-if="!p.image_preview">
                                    <div class="text-center">
                                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Pilih Gambar</p>
                                    </div>
                                </template>
                                <input type="file" name="image" @change="handleImage" class="absolute inset-0 opacity-0 cursor-pointer">
                            </div>
                            
                            <div class="pt-4 flex gap-4">
                                <button type="button" @click="modalOpen = false" class="flex-1 py-5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-black rounded-3xl hover:bg-slate-200 transition-all uppercase tracking-widest text-sm">
                                    Batal
                                </button>
                                <button type="submit" class="flex-[2] py-5 bg-blue-600 text-white font-black rounded-3xl shadow-xl shadow-blue-500/30 hover:bg-blue-700 transition-all uppercase tracking-widest text-sm">
                                    Simpan Produk
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
@endsection
