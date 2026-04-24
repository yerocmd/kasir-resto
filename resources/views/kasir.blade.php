@extends('layouts.app')

@section('title', 'Kasir')

@section('content')
<div class="h-full flex flex-row overflow-hidden relative">
    
    <!-- Flash Messages (Overlaid) -->
    @if(session('success'))
    <div id="flash-message" class="absolute top-6 right-[380px] z-50 bg-emerald-50 border border-emerald-200 text-emerald-600 px-4 py-3 rounded-xl flex items-center shadow-lg">
        <svg class="w-5 h-5 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        <span class="font-medium text-sm">{{ session('success') }}</span>
        <button onclick="document.getElementById('flash-message').remove()" class="ml-4 text-emerald-400 hover:text-emerald-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    @endif
    @if(session('error'))
    <div id="flash-message-error" class="absolute top-6 right-[380px] z-50 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl flex items-center shadow-lg">
        <svg class="w-5 h-5 mr-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        <span class="font-medium text-sm">{{ session('error') }}</span>
        <button onclick="document.getElementById('flash-message-error').remove()" class="ml-4 text-red-400 hover:text-red-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    @endif

    <!-- Area Kiri: Produk & Pencarian -->
    <div class="flex-1 px-8 py-8 flex flex-col h-full overflow-hidden border-r border-gray-200 bg-white">
        <!-- Header & Search -->
        <div class="mb-6 flex-shrink-0 flex justify-between items-end">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Kasir Point-of-Sale</h2>
                <p class="text-sm font-medium text-gray-500 mt-1 mb-6">Pilih menu untuk ditambahkan ke keranjang</p>
            </div>
        </div>

        <div class="mb-6">
            <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                </div>
                <input type="text" id="searchInput" onkeyup="filterProducts()" placeholder="Cari hidangan..." 
                       class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] text-sm text-gray-900 placeholder-gray-400 shadow-[0_2px_10px_rgb(0,0,0,0.02)] transition-shadow">
            </div>
        </div>

        <!-- Kategori Filter -->
        <div class="mb-6 flex gap-3 overflow-x-auto pb-2 custom-scrollbar">
            <button type="button" onclick="filterCategory('all', this)" class="cat-filter px-5 py-2.5 rounded-xl text-sm font-semibold whitespace-nowrap bg-indigo-600 text-white shadow-md transition-all">Semua Menu</button>
            <button type="button" onclick="filterCategory('Makanan', this)" class="cat-filter px-5 py-2.5 rounded-xl text-sm font-semibold whitespace-nowrap bg-white text-gray-600 border border-gray-200 hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50 transition-all">Makanan</button>
            <button type="button" onclick="filterCategory('Minuman', this)" class="cat-filter px-5 py-2.5 rounded-xl text-sm font-semibold whitespace-nowrap bg-white text-gray-600 border border-gray-200 hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50 transition-all">Minuman</button>
            <button type="button" onclick="filterCategory('Snack', this)" class="cat-filter px-5 py-2.5 rounded-xl text-sm font-semibold whitespace-nowrap bg-white text-gray-600 border border-gray-200 hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50 transition-all">Snack</button>
        </div>

        <!-- Grid Produk Berjalan dengan Scrollbar -->
        <div class="flex-1 overflow-y-auto pb-6 pr-2 custom-scrollbar" id="productList">
            @if($products->isEmpty())
                <div class="flex flex-col items-center justify-center h-full text-gray-400">
                    <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"></path></svg>
                    <p>Belum ada produk aktif yang tersedia.</p>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5">
                    @foreach($products as $product)
                    @php
                        // Mock images based on category or name for premium feel
                        $imageStr = "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=500&q=80"; // Default food
                        if(strtolower($product->category) == 'minuman') {
                            $imageStr = "https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=500&q=80";
                        }
                    @endphp
                    <!-- Card Produk -->
                    <div class="product-item bg-white rounded-[20px] p-3 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition-all duration-300 cursor-pointer group flex flex-col hover:-translate-y-1"
                         onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})">
                        <div class="relative w-full aspect-square rounded-xl overflow-hidden mb-3 bg-gray-100">
                            <!-- Using a placeholder or external image -->
                            <img src="{{ $imageStr }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-colors"></div>
                            
                            <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm px-2.5 py-1 rounded-lg shadow-sm border border-white/50">
                                <span class="font-bold text-gray-900 text-sm tracking-tight">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>

                            <!-- Kategori Hidden (untuk filter) -->
                            <span class="hidden product-category">{{ $product->category ?? 'Makanan' }}</span>

                            <!-- Tombol Tambah ke Keranjang Overlay (Muncul saat Hover) -->
                            <div class="absolute bottom-3 right-3 w-9 h-9 rounded-full bg-gradient-to-r from-indigo-500 to-violet-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity transform translate-y-2 group-hover:translate-y-0 shadow-lg shadow-indigo-500/40">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" /></svg>
                            </div>
                        </div>
                        <div class="flex-1 flex flex-col justify-between px-1">
                            <h3 class="product-name text-[14px] font-bold text-gray-900 leading-tight mb-1 group-hover:text-[#4F46E5] transition-colors">{{ $product->name }}</h3>
                            <p class="text-sm font-semibold text-[#4F46E5]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Area Kanan: Keranjang (Lebar Tetap) -->
    <div class="w-[380px] bg-white flex flex-col h-full shrink-0 border-l border-gray-100 relative shadow-[-10px_0_30px_rgb(0,0,0,0.03)] z-10">
        <div class="p-6 border-b border-gray-100 bg-white shadow-[0_4px_20px_rgb(0,0,0,0.02)] z-10">
            <h2 class="text-lg font-bold text-gray-900 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 mr-2 text-[#4F46E5]">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
                Struk Pesanan
            </h2>
        </div>

        <!-- Daftar Item Keranjang -->
        <div class="flex-1 overflow-y-auto p-6 custom-scrollbar" id="cartContainer">
            <!-- State Kosong Default -->
            <div id="emptyCartState" class="bg-white rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.02)] border border-gray-100 flex flex-col items-center justify-center p-8 py-12 text-center mt-4 hidden">
                <div class="w-16 h-16 mb-4 bg-gray-50 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-gray-300">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                </div>
                <p class="text-[14px] font-semibold text-gray-400">Keranjang masih kosong</p>
            </div>

            <!-- List Item Render Container -->
            <div id="cartItemsList" class="space-y-4">
                <!-- Javascript will render items here -->
            </div>
        </div>

        <!-- Footer Checkout -->
        <div class="p-6 bg-white border-t border-gray-200 shadow-[0_-4px_10px_rgb(0,0,0,0.02)] z-10" id="checkoutFooter">
            <!-- Form Checkout (Hidden inputs generated dynamically) -->
            <form id="checkoutForm" action="{{ route('kasir.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Kasir Bertugas</label>
                    <input type="text" name="cashier_name" readonly value="{{ Auth::user()->name ?? 'Kasir' }}" class="w-full px-3 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-900 font-medium cursor-not-allowed">
                </div>

                <div class="flex justify-between items-center mb-5 pb-5 border-b border-gray-100">
                    <span class="text-sm font-semibold text-gray-500">Total Harga</span>
                    <span class="text-2xl font-bold text-[#4F46E5]" id="totalPriceDisplay">Rp 0</span>
                </div>

                <div id="dynamicFormInputs"></div> <!-- Generated hidden inputs -->
                <input type="hidden" name="payment_method" id="paymentMethodInput" value="Cash">

                <button type="button" id="checkoutBtn" onclick="openPaymentModal()" disabled class="w-full py-4 rounded-xl text-sm font-bold text-white transition-all flex items-center justify-center space-x-2 bg-gray-200 text-gray-400 cursor-not-allowed shadow-none border border-gray-200">
                    <span>Proses Pembayaran</span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5"><path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm4.28 10.28a.75.75 0 000-1.06l-3-3a.75.75 0 10-1.06 1.06l1.72 1.72H8.25a.75.75 0 000 1.5h5.69l-1.72 1.72a.75.75 0 101.06 1.06l3-3z" clip-rule="evenodd" /></svg>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Pembayaran -->
<div id="paymentModal" class="fixed inset-0 z-[999] hidden items-center justify-center">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closePaymentModal()"></div>
    <div class="bg-white rounded-[24px] shadow-[0_20px_60px_rgb(0,0,0,0.15)] w-full max-w-md mx-4 relative z-10 overflow-hidden transform scale-95 opacity-0 transition-all duration-300" id="paymentModalContent">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-slate-50/50">
            <h3 class="text-xl font-bold text-gray-900">Pembayaran</h3>
            <button type="button" onclick="closePaymentModal()" class="text-gray-400 hover:text-gray-600 bg-white rounded-full p-1.5 hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <div class="p-6">
            <div class="bg-indigo-50 rounded-2xl p-4 mb-5 flex justify-between items-center border border-indigo-100/50">
                <span class="text-indigo-600 font-semibold">Total Tagihan</span>
                <span class="text-3xl font-bold text-indigo-700" id="modalTotalTagihan">Rp 0</span>
            </div>

            <!-- Payment Method Selector -->
            <div class="flex p-1 bg-gray-100 rounded-xl mb-6">
                <button type="button" id="btnMethodCash" onclick="setPaymentMethod('Cash')" class="flex-1 py-2 text-sm font-bold rounded-lg bg-white text-indigo-600 shadow-sm transition-all">
                    Tunai
                </button>
                <button type="button" id="btnMethodQRIS" onclick="setPaymentMethod('QRIS')" class="flex-1 py-2 text-sm font-bold rounded-lg text-gray-500 hover:text-gray-700 transition-all">
                    QRIS / E-Wallet
                </button>
            </div>

            <!-- Cash Payment Section -->
            <div id="cashPaymentSection">
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Uang Dibayar</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-semibold">Rp</span>
                        </div>
                        <input type="number" id="uangDibayar" oninput="calculateChange()" class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-lg font-bold text-gray-900 transition-all" placeholder="0">
                    </div>
                </div>

                <!-- Quick Cash Buttons -->
                <div class="grid grid-cols-3 gap-2 mb-6">
                    <button type="button" onclick="setQuickCash('pas')" class="py-2.5 rounded-lg border border-gray-200 bg-white text-gray-700 font-semibold text-sm hover:border-indigo-300 hover:bg-indigo-50 transition-colors">Uang Pas</button>
                    <button type="button" onclick="setQuickCash(50000)" class="py-2.5 rounded-lg border border-gray-200 bg-white text-gray-700 font-semibold text-sm hover:border-indigo-300 hover:bg-indigo-50 transition-colors">50.000</button>
                    <button type="button" onclick="setQuickCash(100000)" class="py-2.5 rounded-lg border border-gray-200 bg-white text-gray-700 font-semibold text-sm hover:border-indigo-300 hover:bg-indigo-50 transition-colors">100.000</button>
                </div>

                <div class="flex justify-between items-center py-4 border-t border-dashed border-gray-200">
                    <span class="text-gray-500 font-medium">Kembalian</span>
                    <span class="text-2xl font-bold text-gray-900" id="modalKembalian">Rp 0</span>
                </div>
            </div>

            <!-- QRIS Payment Section (Hidden by default) -->
            <div id="qrisPaymentSection" class="hidden flex-col items-center justify-center py-4">
                <div class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 mb-4 inline-block">
                    <!-- Dummy QRIS Image (can use placeholder API) -->
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=DUMMY_QRIS_PAYMENT" alt="QRIS Code" class="w-48 h-48 rounded-xl object-contain">
                </div>
                <div class="flex items-center gap-2 mb-2">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a2/Logo_QRIS.svg/1200px-Logo_QRIS.svg.png" alt="QRIS" class="h-6 object-contain">
                </div>
                <p class="text-sm text-gray-500 text-center font-medium max-w-[250px]">
                    Scan QR Code menggunakan aplikasi E-Wallet (GoPay, OVO, Dana) atau M-Banking Anda.
                </p>
                <div class="mt-4 p-3 bg-green-50 text-green-700 rounded-xl text-sm font-semibold flex items-center justify-center w-full border border-green-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Menunggu Pembayaran...
                </div>
            </div>
        </div>

        <div class="p-6 bg-gray-50 border-t border-gray-100 flex gap-3">
            <button type="button" onclick="closePaymentModal()" class="flex-1 py-3.5 rounded-xl font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 transition-colors">Batal</button>
            <button type="button" id="confirmPaymentBtn" onclick="submitCheckout()" disabled class="flex-1 py-3.5 rounded-xl font-bold text-white bg-gray-300 cursor-not-allowed transition-all flex justify-center items-center gap-2">
                Selesaikan
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
            </button>
        </div>
    </div>

<!-- Gaya Khusus Menyembunyikan Scrollbar Namun Tetap Bisa Di-scroll -->
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #e5e7eb; border-radius: 10px; }
    .custom-scrollbar:hover::-webkit-scrollbar-thumb { background-color: #d1d5db; }
</style>

<!-- Kasir Logic (Vanilla JS) -->
<script>
    let cart = []; // Array to hold cart items

    // Format number to Rupiah
    const formatRp = (num) => {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num).replace('Rp', 'Rp ');
    };

    function addToCart(id, name, price, maxStock) {
        if(maxStock <= 0) {
            if (typeof playBeep === 'function') playBeep('error');
            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Stok produk ini sudah habis!', confirmButtonColor: '#4F46E5' });
            return;
        }

        const existingItem = cart.find(item => item.id === id);
        
        if (existingItem) {
            if (existingItem.qty < maxStock) {
                existingItem.qty += 1;
                if (typeof playBeep === 'function') playBeep('click');
            } else {
                if (typeof playBeep === 'function') playBeep('error');
                Toast.fire({ icon: 'warning', title: 'Maksimal stok tercapai!' });
            }
        } else {
            cart.push({ id, name, price, qty: 1, maxStock });
            if (typeof playBeep === 'function') playBeep('success');
        }
        renderCart();
    }

    function updateQty(id, change) {
        const item = cart.find(item => item.id === id);
        if(!item) return;

        item.qty += change;
        if(item.qty > item.maxStock) {
            item.qty = item.maxStock;
            if (typeof playBeep === 'function') playBeep('error');
            Toast.fire({ icon: 'warning', title: 'Maksimal stok tercapai!' });
        } else if(item.qty <= 0) {
            cart = cart.filter(product => product.id !== id);
            if (typeof playBeep === 'function') playBeep('click');
        } else {
            if (typeof playBeep === 'function') playBeep('click');
        }
        renderCart();
    }

    function renderCart() {
        const cartList = document.getElementById('cartItemsList');
        const emptyState = document.getElementById('emptyCartState');
        const dynamicFormInputs = document.getElementById('dynamicFormInputs');
        const totalPriceDisplay = document.getElementById('totalPriceDisplay');
        const checkoutBtn = document.getElementById('checkoutBtn');

        // Clear dynamic elements
        cartList.innerHTML = '';
        dynamicFormInputs.innerHTML = '';
        
        let grandTotal = 0;

        if (cart.length === 0) {
            emptyState.classList.remove('hidden');
            checkoutBtn.disabled = true;
            checkoutBtn.className = "w-full py-4 rounded-xl text-sm font-bold transition-all flex items-center justify-center space-x-2 bg-gray-100 text-gray-400 cursor-not-allowed shadow-none border border-gray-200";
        } else {
            emptyState.classList.add('hidden');
            checkoutBtn.disabled = false;
            checkoutBtn.className = "w-full py-4 rounded-xl text-sm font-bold text-white transition-all duration-300 flex items-center justify-center space-x-2 bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 shadow-[0_4px_16px_rgb(79,70,229,0.3)] hover:shadow-[0_8px_20px_rgb(79,70,229,0.4)] cursor-pointer hover:-translate-y-0.5 btn-interact";

            cart.forEach((item, index) => {
                const subtotal = item.price * item.qty;
                grandTotal += subtotal;

                // Build HTML Card
                const cardHTML = `
                <div class="bg-white border text-sm border-gray-100 p-4 rounded-2xl shadow-sm relative group overflow-hidden">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-bold text-gray-900 pr-5 leading-tight">${item.name}</h4>
                        <button type="button" onclick="updateQty(${item.id}, -${item.qty})" class="text-red-300 hover:text-red-500 transition-colors absolute top-4 right-4">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"></path></svg>
                        </button>
                    </div>
                    <div class="text-[#4F46E5] font-semibold mb-3">${formatRp(item.price)}</div>
                    
                    <div class="flex justify-between items-center">
                        <div class="flex items-center w-24 h-8 bg-gray-50 border border-gray-200 rounded-lg overflow-hidden">
                            <button type="button" onclick="updateQty(${item.id}, -1)" class="w-8 h-full flex items-center justify-center text-gray-500 hover:bg-gray-200 transition-colors cursor-pointer">-</button>
                            <div class="flex-1 text-center font-bold text-gray-900 bg-white border-x border-gray-200 h-full flex items-center justify-center">${item.qty}</div>
                            <button type="button" onclick="updateQty(${item.id}, 1)" class="w-8 h-full flex items-center justify-center text-gray-500 hover:bg-gray-200 transition-colors cursor-pointer">+</button>
                        </div>
                        <div class="font-bold text-gray-900">${formatRp(subtotal)}</div>
                    </div>
                </div>`;
                cartList.insertAdjacentHTML('beforeend', cardHTML);

                // Build Form Hidden Inputs
                dynamicFormInputs.insertAdjacentHTML('beforeend', `<input type="hidden" name="product_id[]" value="${item.id}">`);
                dynamicFormInputs.insertAdjacentHTML('beforeend', `<input type="hidden" name="quantity[]" value="${item.qty}">`);
            });
        }

        totalPriceDisplay.innerHTML = formatRp(grandTotal);
        currentGrandTotal = grandTotal; // Save for modal
    }

    // Client-side search logic
    function filterProducts() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const items = document.getElementsByClassName('product-item');
        
        for (let i = 0; i < items.length; i++) {
            const name = items[i].querySelector('.product-name').innerText.toLowerCase();
            if (name.includes(input)) {
                items[i].style.display = "";
            } else {
                items[i].style.display = "none";
            }
        }
    }

    // Category Filter logic
    function filterCategory(category, btnElement) {
        // Update active class on buttons
        document.querySelectorAll('.cat-filter').forEach(btn => {
            btn.classList.remove('bg-indigo-600', 'text-white', 'shadow-md');
            btn.classList.add('bg-white', 'text-gray-600', 'hover:border-indigo-300', 'hover:text-indigo-600');
        });
        btnElement.classList.remove('bg-white', 'text-gray-600', 'hover:border-indigo-300', 'hover:text-indigo-600');
        btnElement.classList.add('bg-indigo-600', 'text-white', 'shadow-md');

        // Filter products
        const items = document.getElementsByClassName('product-item');
        for (let i = 0; i < items.length; i++) {
            const cat = items[i].querySelector('.product-category').innerText;
            if (category === 'all' || cat === category) {
                items[i].style.display = "";
            } else {
                items[i].style.display = "none";
            }
        }
    }

    // Payment Modal Logic
    let currentGrandTotal = 0;
    let currentPaymentMethod = 'Cash';

    function setPaymentMethod(method) {
        currentPaymentMethod = method;
        document.getElementById('paymentMethodInput').value = method;
        
        const btnCash = document.getElementById('btnMethodCash');
        const btnQRIS = document.getElementById('btnMethodQRIS');
        const cashSection = document.getElementById('cashPaymentSection');
        const qrisSection = document.getElementById('qrisPaymentSection');
        const confirmBtn = document.getElementById('confirmPaymentBtn');

        if (method === 'Cash') {
            btnCash.className = "flex-1 py-2 text-sm font-bold rounded-lg bg-white text-indigo-600 shadow-sm transition-all";
            btnQRIS.className = "flex-1 py-2 text-sm font-bold rounded-lg text-gray-500 hover:text-gray-700 transition-all";
            cashSection.classList.remove('hidden');
            qrisSection.classList.add('hidden');
            qrisSection.classList.remove('flex');
            calculateChange(); // Re-validate confirm button based on cash
        } else {
            btnQRIS.className = "flex-1 py-2 text-sm font-bold rounded-lg bg-white text-indigo-600 shadow-sm transition-all";
            btnCash.className = "flex-1 py-2 text-sm font-bold rounded-lg text-gray-500 hover:text-gray-700 transition-all";
            cashSection.classList.add('hidden');
            qrisSection.classList.remove('hidden');
            qrisSection.classList.add('flex');
            
            // For QRIS, confirm button is always enabled because payment is assumed to be handled exactly by the gateway/QR
            confirmBtn.disabled = false;
            confirmBtn.classList.remove('bg-gray-300', 'cursor-not-allowed');
            confirmBtn.classList.add('bg-indigo-600', 'hover:bg-indigo-700', 'cursor-pointer');
        }
    }

    function openPaymentModal() {
        document.getElementById('paymentModal').classList.remove('hidden');
        document.getElementById('paymentModal').classList.add('flex');
        setTimeout(() => {
            document.getElementById('paymentModalContent').classList.remove('scale-95', 'opacity-0');
            document.getElementById('paymentModalContent').classList.add('scale-100', 'opacity-100');
        }, 10);
        document.getElementById('modalTotalTagihan').innerText = formatRp(currentGrandTotal);
        document.getElementById('uangDibayar').value = '';
        
        // Reset to Cash
        setPaymentMethod('Cash');
        
        document.getElementById('uangDibayar').focus();
    }

    function closePaymentModal() {
        document.getElementById('paymentModalContent').classList.remove('scale-100', 'opacity-100');
        document.getElementById('paymentModalContent').classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            document.getElementById('paymentModal').classList.add('hidden');
            document.getElementById('paymentModal').classList.remove('flex');
        }, 300);
    }

    function setQuickCash(amount) {
        if (amount === 'pas') {
            document.getElementById('uangDibayar').value = currentGrandTotal;
        } else {
            document.getElementById('uangDibayar').value = amount;
        }
        calculateChange();
    }

    function calculateChange() {
        if (currentPaymentMethod === 'QRIS') return; // Skip if QRIS

        const dibayar = parseInt(document.getElementById('uangDibayar').value) || 0;
        const kembalian = dibayar - currentGrandTotal;
        
        const modalKembalian = document.getElementById('modalKembalian');
        const confirmBtn = document.getElementById('confirmPaymentBtn');

        if (kembalian >= 0 && currentGrandTotal > 0 && dibayar > 0) {
            modalKembalian.innerText = formatRp(kembalian);
            modalKembalian.classList.remove('text-red-500');
            modalKembalian.classList.add('text-green-600');
            confirmBtn.disabled = false;
            confirmBtn.classList.remove('bg-gray-300', 'cursor-not-allowed');
            confirmBtn.classList.add('bg-indigo-600', 'hover:bg-indigo-700', 'cursor-pointer');
        } else {
            const kurang = currentGrandTotal - dibayar;
            modalKembalian.innerText = dibayar === 0 ? "Rp 0" : "Kurang " + formatRp(kurang);
            modalKembalian.classList.remove('text-green-600');
            modalKembalian.classList.add('text-red-500');
            confirmBtn.disabled = true;
            confirmBtn.classList.add('bg-gray-300', 'cursor-not-allowed');
            confirmBtn.classList.remove('bg-indigo-600', 'hover:bg-indigo-700', 'cursor-pointer');
        }
    }

    function submitCheckout() {
        const confirmBtn = document.getElementById('confirmPaymentBtn');
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = 'Memproses...';
        document.getElementById('checkoutForm').submit();
    }

    // Setup form submit to prevent double-click (if submitted via enter key)
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        // Prevent default submit since we handle it via modal now
        e.preventDefault();
        openPaymentModal();
    });
    
    // Initial render
    renderCart();

    // Trigger Confetti if session has success message
    @if(session('success'))
        if (typeof confetti === 'function') {
            setTimeout(() => {
                confetti({
                    particleCount: 150,
                    spread: 80,
                    origin: { y: 0.6 },
                    colors: ['#4F46E5', '#10B981', '#F59E0B', '#3B82F6']
                });
            }, 300);
        }
    @endif
</script>

@endsection
