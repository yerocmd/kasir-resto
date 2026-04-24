<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        // Only show products with stock
        $products = Product::where('stock', '>', 0)->get();
        return view('kasir', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cashier_name' => 'required|string',
            'product_id' => 'required|array',
            'quantity' => 'required|array',
        ]);

        try {
            DB::beginTransaction();

            $totalPrice = 0;
            $details = [];

            // First pass to validate stock and calculate total
            foreach ($request->product_id as $key => $productId) {
                $product = Product::findOrFail($productId);
                $qty = $request->quantity[$key];
                
                if ($product->stock < $qty) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi. Tersisa: {$product->stock}");
                }

                $subtotal = $product->price * $qty;
                $totalPrice += $subtotal;

                $details[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'price' => $product->price,
                    'subtotal' => $subtotal
                ];
            }

            // Create Transaction
            $transaction = Transaction::create([
                'cashier_name' => $request->cashier_name,
                'total_price' => $totalPrice,
                'payment_method' => $request->input('payment_method', 'Cash')
            ]);

            // Create details and deduct stock
            foreach ($details as $detail) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $detail['product']->id,
                    'quantity' => $detail['quantity'],
                    'price' => $detail['price'],
                    'subtotal' => $detail['subtotal']
                ]);

                // Deduct stock
                $detail['product']->decrement('stock', $detail['quantity']);
            }

            DB::commit();

            return redirect()->route('kasir.index')->with('success', 'Transaksi berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
