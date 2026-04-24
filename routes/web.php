<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\AuthController;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']); // Fallback GET route to clear stuck sessions

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $products = Product::orderBy('stock', 'desc')->take(5)->get();
        
        // Stats for cards
        $totalPenjualan = Transaction::sum('total_price');
        $totalTransaksi = Transaction::count();
        $rataOrder = $totalTransaksi > 0 ? $totalPenjualan / $totalTransaksi : 0;
        $pelangganAktif = $totalTransaksi; // Simplified metric
        
        // Dynamic chart data: Penjualan 7 hari terakhir
        $salesChartData = [];
        $salesChartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $salesChartLabels[] = $date->translatedFormat('D');
            $dailySales = Transaction::whereDate('created_at', $date->toDateString())->sum('total_price');
            $salesChartData[] = $dailySales;
        }

        // Dynamic chart data: Distribusi Produk
        $topProducts = \App\Models\TransactionDetail::select('product_id', DB::raw('SUM(quantity) as total_qty'))
                        ->groupBy('product_id')
                        ->orderByDesc('total_qty')
                        ->take(5)
                        ->with('product')
                        ->get();
                        
        $productChartLabels = [];
        $productChartData = [];
        foreach($topProducts as $tp) {
            if($tp->product) {
                $productChartLabels[] = $tp->product->name;
                $productChartData[] = $tp->total_qty;
            }
        }
        
        if(count($productChartLabels) == 0) {
            $productChartLabels = ['Belum ada data'];
            $productChartData = [1];
        }

        return view('dashboard', compact(
            'products', 'totalPenjualan', 'totalTransaksi', 'rataOrder', 'pelangganAktif',
            'salesChartLabels', 'salesChartData', 'productChartLabels', 'productChartData'
        ));
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::resource('/stok', ProductController::class)->parameters([
            'stok' => 'product'
        ]);
        
        Route::get('/petugas', function () {
            return view('petugas');
        })->name('petugas');
    });

    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/checkout', [KasirController::class, 'store'])->name('kasir.store');

    Route::get('/penjualan', function () {
        $transactions = Transaction::with('details.product')->latest()->get();
        
        $totalPenjualan = Transaction::sum('total_price');
        $totalTransaksi = Transaction::count();
        $rataOrder = $totalTransaksi > 0 ? $totalPenjualan / $totalTransaksi : 0;
        
        return view('penjualan', compact('transactions', 'totalPenjualan', 'totalTransaksi', 'rataOrder'));
    })->name('penjualan');


});
