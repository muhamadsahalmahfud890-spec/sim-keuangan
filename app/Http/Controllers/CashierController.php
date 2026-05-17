<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CashierController extends Controller
{
    public function index()
    {
        $categories = Category::where('type', 'product')->get();
        $products = Product::where('stock', '>', 0)->latest()->get();
        $taxPercent = \App\Models\Setting::get('app_tax', 11);
        
        return view('cashier.index', compact('categories', 'products', 'taxPercent'));
    }

    public function search(Request $request)
    {
        $search = $request->get('q');
        $categoryId = $request->get('category_id');

        $query = Product::query()->where('stock', '>', 0);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'total_amount' => 'required|numeric',
            'paid_amount' => 'required|numeric|gte:total_amount',
            'payment_method' => 'required|in:tunai,transfer,qris',
        ]);

        try {
            return DB::transaction(function() use ($request) {
                // ... logic remains same ...
                $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6));

                $transaction = Transaction::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id' => auth()->id(),
                    'total_amount' => $request->total_amount,
                    'discount' => $request->discount ?? 0,
                    'tax' => $request->tax ?? 0,
                    'payment_method' => $request->payment_method,
                    'paid_amount' => $request->paid_amount,
                    'change_amount' => $request->paid_amount - $request->total_amount,
                    'status' => 'completed',
                    'notes' => $request->notes,
                ]);

                foreach ($request->items as $item) {
                    $product = Product::findOrFail($item['id']);
                    
                    if ($product->stock < $item['qty']) {
                        throw new \Exception("Stok produk {$product->name} tidak mencukupi.");
                    }
                    $product->decrement('stock', $item['qty']);

                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $item['price'],
                        'quantity' => $item['qty'],
                        'subtotal' => $item['price'] * $item['qty'],
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil diproses.',
                    'invoice' => $transaction->load('transactionItems')
                ]);
            });
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('CASHIER_ERROR: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage()
            ]);
        }
    }
}
