@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="px-10 py-8">
    
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:justify-between sm:items-end border-b border-gray-200 pb-5 gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900 tracking-tight flex items-center gap-2">
                <span id="greetingText">Selamat Datang</span>, {{ explode(' ', Auth::user()->name)[0] ?? 'User' }} 👋
            </h2>
            <p class="text-sm font-medium text-gray-500 mt-1">
                @if(Auth::user() && Auth::user()->role === 'admin')
                    Sistem Manajemen & Laporan Restoran (Administrator)
                @else
                    Portal Pelayanan Transaksi Kasir
                @endif
            </p>
        </div>
        <div class="flex items-center gap-4">
            <!-- Clock -->
            <div class="bg-white px-4 py-2.5 rounded-xl shadow-[0_4px_12px_rgb(0,0,0,0.03)] border border-indigo-100 flex items-center gap-2 text-indigo-600 font-bold tracking-wide">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span id="liveClock">00:00:00</span>
            </div>
            
            <div class="hidden sm:block">
                <span class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/50">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse shadow-[0_0_8px_rgba(16,185,129,0.8)]"></span> Terhubung
                </span>
            </div>
        </div>
    </div>

    <!-- 4 Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Card 1 (Admin Only) -->
        @if(Auth::user() && Auth::user()->role === 'admin')
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 flex flex-col justify-between group">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Penjualan</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h3>
            </div>
        </div>
        @else
        <div class="bg-gradient-to-br from-indigo-500 to-violet-600 rounded-[24px] p-6 shadow-[0_8px_30px_rgba(79,70,229,0.3)] transition-all duration-300 flex flex-col justify-between group text-white">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" />
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-xs font-medium text-indigo-100 uppercase tracking-wider mb-1">Shift Aktif</p>
                <h3 class="text-2xl font-bold tracking-tight">Kasir Pagi</h3>
            </div>
        </div>
        @endif

        <!-- Card 2 -->
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 flex flex-col justify-between group">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Transaksi</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 flex flex-col justify-between group">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Rata-rata Order</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">Rp {{ number_format($rataOrder, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 flex flex-col justify-between group">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Produk Aktif</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $products->count() }}</h3>
            </div>
        </div>
    </div>

    <!-- Charts Section (Admin Only) -->
    @if(Auth::user() && Auth::user()->role === 'admin')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Line Chart -->
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 flex flex-col group hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300">
            <h3 class="text-[16px] font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4 flex justify-between items-center">
                Tren Penjualan
                <span class="text-xs font-medium bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-lg">7 Hari Terakhir</span>
            </h3>
            <div class="relative flex-1 min-h-[250px] w-full mt-2">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 flex flex-col group hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300">
            <h3 class="text-[16px] font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4 flex justify-between items-center">
                Distribusi Kategori
                <span class="text-xs font-medium bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-lg">Total Produk</span>
            </h3>
            <div class="relative flex-1 flex items-center justify-center min-h-[250px] mt-2">
                <canvas id="productChart"></canvas>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Top Products Table -->
        <div class="bg-white rounded-[24px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 overflow-hidden flex flex-col h-full">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-[16px] font-bold text-gray-900">Produk Terlaris Hari Ini</h3>
            </div>
            
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80">
                            <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider w-12 text-center rounded-tl-2xl">No</th>
                            <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider">Produk</th>
                            <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider text-right">Terjual</th>
                            <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider text-center rounded-tr-2xl">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($products->take(5) as $index => $product)
                        @php
                            $soldMock = max(5, 30 - ($index * 5));
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full {{ $index < 3 ? 'bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-md' : 'bg-gray-100 text-gray-500' }} text-[13px] font-bold">{{ $index + 1 }}</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-semibold text-gray-900">{{ $product->name }}</td>
                            <td class="py-4 px-6 text-sm text-gray-600 text-right">{{ $soldMock }} porsi</td>
                            <td class="py-4 px-6 text-center">
                                @if($product->stock == 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-red-50 text-red-700 border border-red-200">Habis</span>
                                @elseif($product->stock <= 10)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Menipis</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aman</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-500 text-sm">Belum ada data produk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white rounded-[24px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 overflow-hidden flex flex-col h-full">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-[16px] font-bold text-gray-900">Transaksi Terbaru</h3>
                <a href="{{ route('penjualan') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Lihat Semua</a>
            </div>
            
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80">
                            <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider">ID</th>
                            <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider">Waktu</th>
                            <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider text-right">Total (Rp)</th>
                            <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider text-center rounded-tr-2xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @for($i = 1; $i <= 5; $i++)
                        @php
                            $randomTotal = rand(50, 300) * 1000;
                            $randomMin = rand(1, 59);
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-4 px-6 text-sm font-semibold text-indigo-600">TRX-{{ date('ymd') }}{{ sprintf('%03d', $i) }}</td>
                            <td class="py-4 px-6 text-sm text-gray-600 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 mr-1 text-gray-400"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                {{ $randomMin }} menit yang lalu
                            </td>
                            <td class="py-4 px-6 text-sm font-bold text-gray-900 text-right">{{ number_format($randomTotal, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-center">
                                <button onclick="openDetailModal('TRX-{{ date('ymd') }}{{ sprintf('%03d', $i) }}', '{{ number_format($randomTotal, 0, ',', '.') }}')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 transition-colors" title="Lihat Detail">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL TRANSAKSI MODAL -->
<div id="detailTrxModal" class="fixed inset-0 z-[100] flex items-center justify-center hidden">
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" onclick="closeDetailModal()"></div>
    
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 relative z-10 transform scale-95 opacity-0 transition-all duration-200" id="detailTrxPanel">
        <div class="flex justify-between items-center p-5 border-b border-gray-100">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Detail Transaksi</h3>
                <p id="dt_trx_id" class="text-sm font-semibold text-indigo-600 mt-0.5">TRX-XXXXXX</p>
            </div>
            <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 transition-colors bg-gray-50 p-2 rounded-full">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        
        <div class="p-5">
            <div class="flex justify-between text-sm text-gray-500 border-b border-dashed border-gray-200 pb-3 mb-3">
                <span>Waktu Pembelian: <strong class="text-gray-900">Hari ini</strong></span>
                <span>Kasir: <strong class="text-gray-900">Fajar Nugraha</strong></span>
            </div>
            
            <div class="max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-gray-500 border-b border-gray-100">
                            <th class="py-2 font-medium text-left">Item</th>
                            <th class="py-2 font-medium text-center">Qty</th>
                            <th class="py-2 font-medium text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="dt_items_body">
                        <!-- Items will be injected via JS -->
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex justify-between items-center font-bold text-lg">
                    <span>Total Pembayaran:</span>
                    <span id="dt_trx_total" class="text-indigo-600">Rp 0</span>
                </div>
            </div>
        </div>
        
        <div class="p-5 bg-gray-50 rounded-b-2xl flex gap-3">
            <button onclick="closeDetailModal()" class="flex-1 py-2.5 text-sm font-bold text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-100 transition-colors">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Live Clock & Greeting Logic
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        const clockEl = document.getElementById('liveClock');
        if (clockEl) clockEl.textContent = timeString;

        const hour = now.getHours();
        let greeting = 'Selamat Malam';
        if (hour >= 5 && hour < 11) greeting = 'Selamat Pagi';
        else if (hour >= 11 && hour < 15) greeting = 'Selamat Siang';
        else if (hour >= 15 && hour < 18) greeting = 'Selamat Sore';

        const greetingEl = document.getElementById('greetingText');
        if (greetingEl) greetingEl.textContent = greeting;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Transaction Detail Modal Logic
    const mockItemsPool = [
        { name: 'Nasi Goreng Spesial', price: '25.000' },
        { name: 'Ayam Bakar Madu', price: '30.000' },
        { name: 'Es Teh Manis', price: '5.000' },
        { name: 'Jus Jeruk', price: '12.000' },
        { name: 'Mie Goreng Seafood', price: '28.000' }
    ];

    function openDetailModal(trxId, totalRp) {
        if (typeof playBeep === 'function') playBeep('click');
        
        document.getElementById('dt_trx_id').innerText = trxId;
        document.getElementById('dt_trx_total').innerText = 'Rp ' + totalRp;
        
        // Generate random mock items
        let itemsHtml = '';
        const numItems = Math.floor(Math.random() * 3) + 1; // 1 to 3 items
        for(let i=0; i<numItems; i++) {
            const item = mockItemsPool[Math.floor(Math.random() * mockItemsPool.length)];
            const qty = Math.floor(Math.random() * 2) + 1;
            itemsHtml += `
                <tr class="border-b border-gray-50 last:border-0">
                    <td class="py-3 text-gray-900 font-medium">${item.name}</td>
                    <td class="py-3 text-center text-gray-600">${qty}x</td>
                    <td class="py-3 text-right font-semibold text-gray-900">Rp ${item.price}</td>
                </tr>
            `;
        }
        document.getElementById('dt_items_body').innerHTML = itemsHtml;

        const modal = document.getElementById('detailTrxModal');
        const panel = document.getElementById('detailTrxPanel');
        modal.classList.remove('hidden');
        setTimeout(() => {
            panel.classList.remove('scale-95', 'opacity-0');
            panel.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailTrxModal');
        const panel = document.getElementById('detailTrxPanel');
        panel.classList.remove('scale-100', 'opacity-100');
        panel.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }
    // (Original updateClock logic moved up, removed duplicate here)

    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#6b7280';

    // Simple Clean Line Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($salesChartLabels) !!},
            datasets: [{
                label: 'Penjualan (Rp)',
                data: {!! json_encode($salesChartData) !!},
                borderColor: '#4F46E5',
                borderWidth: 2,
                pointBackgroundColor: '#4F46E5',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: false,
                tension: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#ffffff',
                    titleColor: '#111827',
                    bodyColor: '#4F46E5',
                    borderColor: '#e5e7eb',
                    borderWidth: 1,
                    padding: 10,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 10000,
                    ticks: { stepSize: 2000, font: { size: 11 } },
                    grid: { color: '#f3f4f6', drawBorder: false }
                },
                x: {
                    ticks: { font: { size: 11 } },
                    grid: { display: false, drawBorder: false }
                }
            }
        }
    });

    // Simple Clean Pie Chart
    const productCtx = document.getElementById('productChart').getContext('2d');
    new Chart(productCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($productChartLabels) !!},
            datasets: [{
                data: {!! json_encode($productChartData) !!},
                backgroundColor: ['#4F46E5', '#818CF8', '#38BDF8', '#34D399', '#FBBF24'],
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 4
            }]
        },
        options: {
            cutout: '70%',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { usePointStyle: true, padding: 20, font: { size: 11 } } },
                tooltip: {
                    backgroundColor: '#ffffff',
                    titleColor: '#111827',
                    bodyColor: '#4b5563',
                    borderColor: '#e5e7eb',
                    borderWidth: 1,
                    padding: 10
                }
            }
        }
    });
</script>
@endpush
