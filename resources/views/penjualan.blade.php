@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')
<div class="px-10 py-8">
    
    <!-- Header -->
    <div class="mb-8 flex justify-between items-end border-b border-gray-200 pb-5">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Detail Penjualan</h2>
            <p class="text-sm font-medium text-gray-500 mt-1">Riwayat transaksi dan laporan penjualan</p>
        </div>
        <div>
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-5 rounded-xl transition-all duration-300 shadow-[0_4px_16px_rgb(79,70,229,0.3)] hover:shadow-[0_8px_20px_rgb(79,70,229,0.4)] flex items-center btn-interact">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 mr-2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Export Laporan
            </button>
        </div>
    </div>

    <!-- 3 Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <!-- Card 1: Total Penjualan -->
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 relative overflow-hidden flex items-center group">
            <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-gray-500 mb-0.5 uppercase tracking-wider">Total Penjualan</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Card 2: Total Transaksi -->
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 relative overflow-hidden flex items-center group">
            <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
                </svg>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-gray-500 mb-0.5 uppercase tracking-wider">Total Transaksi</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Card 3: Rata-rata Transaksi -->
        <div class="bg-white rounded-[24px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 relative overflow-hidden flex items-center group">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                </svg>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-gray-500 mb-0.5 uppercase tracking-wider">Rata-rata Transaksi</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">Rp {{ number_format($rataOrder, 0, ',', '.') }}</h3>
            </div>
        </div>

    </div>

    <!-- Filter Section (Search & Date) -->
    <div class="bg-white rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.02)] border border-gray-100 mb-6 p-4 flex flex-col md:flex-row gap-4">
        <!-- Search -->
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </div>
            <input type="text" placeholder="Cari transaksi atau kasir..." 
                   class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] text-sm text-gray-900 placeholder-gray-400">
        </div>
        
        <!-- Date Picker -->
        <div class="relative md:w-64">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
            </div>
            <input type="text" value="21/04/2026" 
                   class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] text-sm text-gray-900 placeholder-gray-600 font-medium">
        </div>
    </div>

    <!-- Transaction Data Table -->
    <div class="bg-white rounded-[24px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100/50 mb-8 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50/80">
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider rounded-tl-2xl">ID Transaksi</th>
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider">Tanggal & Waktu</th>
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider">Kasir</th>
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider text-center">Item</th>
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider">Total</th>
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider">Pembayaran</th>
                        <th class="py-4 px-6 font-semibold text-slate-500 text-xs uppercase tracking-wider text-center w-24 rounded-tr-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $trx)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 text-sm font-medium text-[#4F46E5]">TRX-{{ str_pad($trx->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-4 px-6 text-sm text-gray-600 leading-tight">
                            <span class="block">{{ $trx->created_at->translatedFormat('d M Y') }}</span>
                            <span class="block text-gray-400 mt-0.5">{{ $trx->created_at->format('H:i') }}</span>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-600 leading-tight">
                            <span class="block text-gray-800 font-medium">{{ $trx->cashier_name }}</span>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-600 text-center">
                            {{ $trx->details->sum('quantity') }}<br><span class="text-xs text-gray-400">item</span>
                        </td>
                        <td class="py-4 px-6 text-sm font-medium text-gray-800">Rp<br>{{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            @if($trx->payment_method == 'QRIS')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold tracking-wide bg-blue-100 text-blue-700">{{ $trx->payment_method }}</span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold tracking-wide bg-emerald-100 text-emerald-700">{{ $trx->payment_method }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center space-x-3">
                                <button class="text-blue-500 hover:text-blue-700 transition-colors" title="Lihat Detail">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-[18px] h-[18px]"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                </button>
                                <button onclick="printReceipt({{ $trx->id }}, '{{ $trx->created_at->format('d/m/Y H:i') }}', '{{ $trx->cashier_name }}', {{ $trx->total_price }}, {{ json_encode($trx->details->map(function($d) { return ['name' => $d->product->name, 'qty' => $d->quantity, 'price' => $d->price]; })) }})" class="text-indigo-500 hover:text-indigo-700 transition-colors" title="Cetak Struk">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-[18px] h-[18px]"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.724.092m6.524-4.659A15.681 15.681 0 0114.628 8c-.23.115-.46.227-.694.336m-6.398 0A15.681 15.681 0 005.372 8c.23.115.46.227.694.336m6.398 0a15.681 15.681 0 016.398 0c.234.11.464.221.694.336A15.681 15.681 0 0019.372 8m-6.398 0c-.234.11-.464.221-.694.336m6.398 0a15.681 15.681 0 01-6.398 0c-.23.115-.46.227-.694.336m6.398 0a15.681 15.681 0 00-6.398 0m-1.398 0a15.681 15.681 0 00-6.398 0m6.398 0a15.681 15.681 0 016.398 0m0 0a15.681 15.681 0 01-6.398 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75v-1.5A2.25 2.25 0 019 3h6a2.25 2.25 0 012.25 2.25v1.5m-9 0V9a2.25 2.25 0 00-2.25 2.25v2.25h13.5v-2.25A2.25 2.25 0 0017.25 9V6.75m-10.5 0h10.5M6.75 16.5v2.25A2.25 2.25 0 009 21h6a2.25 2.25 0 002.25-2.25v-2.25m-10.5 0h10.5" /></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 px-6 text-center text-sm text-gray-500">
                            Belum ada transaksi penjualan hari ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Struk -->
<div id="receiptModal" class="fixed inset-0 z-[999] hidden items-center justify-center">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeReceiptModal()"></div>
    <div class="bg-white rounded-[24px] shadow-[0_20px_60px_rgb(0,0,0,0.15)] w-full max-w-[400px] mx-4 relative z-10 overflow-hidden transform scale-95 opacity-0 transition-all duration-300" id="receiptModalContent">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-slate-50/50 print:hidden">
            <h3 class="text-xl font-bold text-gray-900">Preview Struk</h3>
            <button onclick="closeReceiptModal()" class="text-gray-400 hover:text-gray-600 bg-white rounded-full p-1.5 hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <!-- Area Struk (Gaya Kertas Termal) -->
        <div class="p-8 bg-white" id="printableArea">
            <div class="text-center mb-6">
                <h2 class="text-xl font-bold text-gray-900 font-mono tracking-widest">RESTORAN PRESMA</h2>
                <p class="text-xs text-gray-500 font-mono mt-1">Jl. Pendidikan No. 1, Kampus Presma<br>Telp: 0812-3456-7890</p>
            </div>
            
            <div class="border-t border-b border-dashed border-gray-300 py-3 mb-4 text-xs text-gray-600 font-mono flex justify-between">
                <div>
                    <p>TRX: <span id="r_id" class="font-bold text-gray-900"></span></p>
                    <p>Waktu: <span id="r_time"></span></p>
                </div>
                <div class="text-right">
                    <p>Kasir: <span id="r_cashier" class="font-bold text-gray-900"></span></p>
                </div>
            </div>

            <div class="mb-4 min-h-[150px]">
                <table class="w-full text-xs font-mono text-gray-800">
                    <tbody id="r_items">
                        <!-- Items rendered via JS -->
                    </tbody>
                </table>
            </div>

            <div class="border-t border-dashed border-gray-300 pt-3 mb-6">
                <div class="flex justify-between text-sm font-bold text-gray-900 font-mono">
                    <span>TOTAL</span>
                    <span id="r_total"></span>
                </div>
            </div>

            <div class="text-center text-xs text-gray-500 font-mono mt-8">
                <p>Terima Kasih Atas Kunjungan Anda!</p>
                <p class="mt-1">Layanan Pelanggan: www.presma.com</p>
            </div>
        </div>

        <div class="p-6 bg-gray-50 border-t border-gray-100 flex gap-3 print:hidden">
            <button onclick="window.print()" class="w-full py-3.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-500/30 transition-all flex justify-center items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.724.092m6.524-4.659A15.681 15.681 0 0114.628 8c-.23.115-.46.227-.694.336m-6.398 0A15.681 15.681 0 005.372 8c.23.115.46.227.694.336m6.398 0a15.681 15.681 0 016.398 0c.234.11.464.221.694.336A15.681 15.681 0 0019.372 8m-6.398 0c-.234.11-.464.221-.694.336m6.398 0a15.681 15.681 0 01-6.398 0c-.23.115-.46.227-.694.336m6.398 0a15.681 15.681 0 00-6.398 0m-1.398 0a15.681 15.681 0 00-6.398 0m6.398 0a15.681 15.681 0 016.398 0m0 0a15.681 15.681 0 01-6.398 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75v-1.5A2.25 2.25 0 019 3h6a2.25 2.25 0 012.25 2.25v1.5m-9 0V9a2.25 2.25 0 00-2.25 2.25v2.25h13.5v-2.25A2.25 2.25 0 0017.25 9V6.75m-10.5 0h10.5M6.75 16.5v2.25A2.25 2.25 0 009 21h6a2.25 2.25 0 002.25-2.25v-2.25m-10.5 0h10.5" /></svg>
                Cetak Struk
            </button>
        </div>
    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        #receiptModal, #receiptModalContent, #printableArea, #printableArea * { visibility: visible; }
        #printableArea { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none !important; }
        @page { size: auto; margin: 0mm; }
    }
</style>

<script>
    const formatRp = (num) => {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num).replace('Rp', 'Rp ');
    };

    function printReceipt(id, time, cashier, total, items) {
        document.getElementById('r_id').innerText = String(id).padStart(4, '0');
        document.getElementById('r_time').innerText = time;
        document.getElementById('r_cashier').innerText = cashier;
        document.getElementById('r_total').innerText = formatRp(total);

        let itemsHtml = '';
        items.forEach(item => {
            const subtotal = item.qty * item.price;
            itemsHtml += `
                <tr>
                    <td class="py-1.5 align-top" colspan="3">${item.name}</td>
                </tr>
                <tr>
                    <td class="py-1 pb-2 pl-4 text-gray-500">${item.qty} x ${formatRp(item.price)}</td>
                    <td class="py-1 pb-2 text-right" colspan="2">${formatRp(subtotal)}</td>
                </tr>
            `;
        });
        document.getElementById('r_items').innerHTML = itemsHtml;

        document.getElementById('receiptModal').classList.remove('hidden');
        document.getElementById('receiptModal').classList.add('flex');
        setTimeout(() => {
            document.getElementById('receiptModalContent').classList.remove('scale-95', 'opacity-0');
            document.getElementById('receiptModalContent').classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeReceiptModal() {
        document.getElementById('receiptModalContent').classList.remove('scale-100', 'opacity-100');
        document.getElementById('receiptModalContent').classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            document.getElementById('receiptModal').classList.add('hidden');
            document.getElementById('receiptModal').classList.remove('flex');
        }, 300);
    }
</script>
@endsection
