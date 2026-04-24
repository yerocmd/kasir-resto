@extends('layouts.app')

@section('title', 'Stok Produk')

@section('content')
<div class="px-10 py-8 relative">
    
    <!-- Flash Message -->
    @if(session('success'))
    <div id="flash-message" class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-600 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>
        <button onclick="document.getElementById('flash-message').remove()" class="text-emerald-400 hover:text-emerald-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    @endif

    <!-- Header -->
    <div class="mb-8 flex justify-between items-end border-b border-gray-200 pb-5">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Stok Produk</h2>
            <p class="text-sm font-medium text-gray-500 mt-1">Kelola inventaris produk restoran</p>
        </div>
        <div>
            <button onclick="openModal('addModal')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-5 rounded-xl transition-all duration-300 shadow-[0_4px_16px_rgb(79,70,229,0.3)] hover:shadow-[0_8px_20px_rgb(79,70,229,0.4)] flex items-center btn-interact">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 mr-1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Produk
            </button>
        </div>
    </div>

    <!-- 3 Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card 1: Stok Tersedia -->
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 relative overflow-hidden flex items-center group">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-gray-500 mb-0.5 uppercase tracking-wider">Stok Tersedia</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $stokTersedia ?? 0 }}</h3>
            </div>
        </div>

        <!-- Card 2: Stok Menipis -->
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 relative overflow-hidden flex items-center group">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-gray-500 mb-0.5 uppercase tracking-wider">Stok Menipis</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $stokMenipis ?? 0 }}</h3>
            </div>
        </div>

        <!-- Card 3: Total Produk -->
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 relative overflow-hidden flex items-center group">
            <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-gray-500 mb-0.5 uppercase tracking-wider">Total Produk</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $totalProducts ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <!-- Search Bar Section -->
    <div class="bg-white rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.02)] border border-gray-100 mb-6 p-4">
        <div class="relative w-full max-w-full">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
            </div>
            <input type="text" placeholder="Cari produk atau kategori..." class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] text-sm text-gray-900 placeholder-gray-400">
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-[24px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 mb-8 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80">
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider w-1/4 rounded-tl-2xl">Produk</th>
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider">Kategori</th>
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider text-center">Stok</th>
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider">Harga</th>
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider text-center">Status</th>
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider text-center rounded-tr-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 rounded-[10px] bg-[#4F46E5] flex items-center justify-center text-white shrink-0 shadow-sm">
                                    <span class="font-bold text-lg leading-none">{{ substr($product->name, 0, 1) }}</span>
                                </div>
                                <span class="text-sm font-medium text-gray-700 leading-tight">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-600 border border-indigo-100">{{ $product->category }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <form action="{{ route('stok.update', $product->id) }}" method="POST" class="inline-flex items-center gap-1 bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden p-0.5">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="name" value="{{ $product->name }}">
                                <input type="hidden" name="category" value="{{ $product->category }}">
                                <input type="hidden" name="price" value="{{ $product->price }}">
                                <button type="button" onclick="if(typeof playBeep === 'function') playBeep('click'); this.nextElementSibling.stepDown(); this.form.submit(); startLoader();" class="w-6 h-6 flex items-center justify-center rounded-md bg-gray-50 hover:bg-gray-200 text-gray-600 transition-colors font-bold">-</button>
                                <input type="number" name="stock" value="{{ $product->stock }}" class="w-10 text-center bg-transparent border-none p-0 text-sm font-bold text-gray-900 focus:ring-0 pointer-events-none" readonly>
                                <button type="button" onclick="if(typeof playBeep === 'function') playBeep('click'); this.previousElementSibling.stepUp(); this.form.submit(); startLoader();" class="w-6 h-6 flex items-center justify-center rounded-md bg-gray-50 hover:bg-gray-200 text-gray-600 transition-colors font-bold">+</button>
                            </form>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="py-4 px-6 text-center">
                            @if($product->stock == 0)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200 shadow-[0_0_10px_rgba(220,38,38,0.2)]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-600 mr-1.5 animate-pulse"></span> Habis
                                </span>
                            @elseif($product->stock <= 10)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200 shadow-[0_0_10px_rgba(217,119,6,0.2)]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span> Menipis
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200 shadow-[0_0_10px_rgba(16,185,129,0.2)]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Aman
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center space-x-3">
                                <!-- Edit Button -->
                                <button onclick="openEditModal({{ $product->id }}, '{{ addslashes($product->name) }}', '{{ addslashes($product->category) }}', {{ $product->stock }}, {{ $product->price }})" class="text-blue-500 hover:text-blue-700 transition-colors" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-[18px] h-[18px]"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                                </button>
                                <!-- Delete Button -->
                                <button onclick="openDeleteModal({{ $product->id }})" class="text-red-500 hover:text-red-700 transition-colors" title="Hapus">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-[18px] h-[18px]"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-gray-500">
                            Belum ada produk yang ditambahkan. Klik tombol "Tambah Produk" untuk memulai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODALS ================= -->

<!-- ADD PRODUCT MODAL -->
<div id="addModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('addModal')"></div>
    
    <!-- Modal Panel -->
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 relative z-10 transform scale-95 opacity-0 transition-all duration-200" id="addModalPanel">
        <div class="flex justify-between items-center p-5 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">Tambah Produk Baru</h3>
            <button onclick="closeModal('addModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form action="{{ route('stok.store') }}" method="POST">
            @csrf
            <div class="p-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <input type="text" name="category" required class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok Awal</label>
                        <input type="number" name="stock" min="0" required class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" min="0" required class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                    </div>
                </div>
            </div>
            <div class="p-5 border-t border-gray-100 bg-gray-50/50 rounded-b-2xl flex justify-end space-x-3">
                <button type="button" onclick="closeModal('addModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors shadow-sm">Batal</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-[#4F46E5] rounded-xl hover:bg-[#4338CA] transition-colors shadow-sm">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT PRODUCT MODAL -->
<div id="editModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('editModal')"></div>
    
    <!-- Modal Panel -->
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 relative z-10 transform scale-95 opacity-0 transition-all duration-200" id="editModalPanel">
        <div class="flex justify-between items-center p-5 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">Edit Produk</h3>
            <button onclick="closeModal('editModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="p-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                    <input type="text" name="name" id="edit_name" required class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <input type="text" name="category" id="edit_category" required class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok Terbaru</label>
                        <input type="number" name="stock" id="edit_stock" min="0" required class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" id="edit_price" min="0" required class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm transition-colors">
                    </div>
                </div>
            </div>
            <div class="p-5 border-t border-gray-100 bg-gray-50/50 rounded-b-2xl flex justify-end space-x-3">
                <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors shadow-sm">Batal</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-[#4F46E5] rounded-xl hover:bg-[#4338CA] transition-colors shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- DELETE PRODUCT MODAL -->
<div id="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeModal('deleteModal')"></div>
    
    <!-- Modal Panel -->
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4 relative z-10 transform scale-95 opacity-0 transition-all duration-200" id="deleteModalPanel">
        <div class="p-6 text-center">
            <div class="w-14 h-14 rounded-full bg-red-100 text-red-500 mx-auto flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Hapus Produk?</h3>
            <p class="text-sm text-gray-500 mb-6">Apakah Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.</p>
            
            <form id="deleteForm" method="POST" class="flex justify-center space-x-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('deleteModal')" class="flex-1 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors shadow-sm">Batal</button>
                <button type="submit" class="flex-1 py-2.5 text-sm font-medium text-white bg-red-600 rounded-xl hover:bg-red-700 transition-colors shadow-sm">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>

<!-- Vanilla JS for Modal Operations -->
<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        const panel = document.getElementById(id + 'Panel');
        modal.classList.remove('hidden');
        // Small delay to allow CSS transition to apply
        setTimeout(() => {
            panel.classList.remove('scale-95', 'opacity-0');
            panel.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        const panel = document.getElementById(id + 'Panel');
        panel.classList.remove('scale-100', 'opacity-100');
        panel.classList.add('scale-95', 'opacity-0');
        // Wait for transition to finish
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }

    function openEditModal(id, name, category, stock, price) {
        // Set form action dynamically
        document.getElementById('editForm').action = `/stok/${id}`;
        
        // Populate fields
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_category').value = category;
        document.getElementById('edit_stock').value = stock;
        document.getElementById('edit_price').value = price;
        
        openModal('editModal');
    }

    function openDeleteModal(id) {
        Swal.fire({
            title: 'Hapus Produk?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl',
                cancelButton: 'rounded-xl'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm').action = `/stok/${id}`;
                if (typeof playBeep === 'function') playBeep('click');
                startLoader();
                document.getElementById('deleteForm').submit();
            }
        });
    }
</script>
@endsection
