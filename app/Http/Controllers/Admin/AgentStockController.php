<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentProductStock;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AgentStockController extends Controller
{
    /**
     * Menampilkan stok bersama, harga khusus, dan minimal pembelian Agen.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $products = Product::query()
            ->with('agentStocks')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");

                    if (Schema::hasColumn('products', 'sku')) {
                        $q->orWhere('sku', 'like', "%{$search}%");
                    }
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.agent-stocks.index', compact('products', 'search'));
    }

    /**
     * Menyimpan stok bersama dan pengaturan harga/minimal Agen.
     * Harga Agen tetap berada pada kolom products.agent_price sehingga
     * ProductPurchaseService dan proses checkout yang sudah ada tetap memakainya.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'stock_bags' => ['required', 'integer', 'min:0', 'max:1000000'],
            'pcs_per_bag' => ['required', 'integer', 'min:1', 'max:1000000'],
            'agent_price' => ['nullable', 'numeric', 'min:0', 'max:1000000000'],
            'agent_min_qty' => ['nullable', 'integer', 'min:1', 'max:1000000'],
        ], [
            'product_id.required' => 'Silakan pilih produk.',
            'product_id.exists' => 'Produk tidak ditemukan.',
            'stock_bags.required' => 'Jumlah karung wajib diisi.',
            'stock_bags.integer' => 'Jumlah karung harus berupa angka bulat.',
            'stock_bags.min' => 'Jumlah karung tidak boleh negatif.',
            'pcs_per_bag.required' => 'PCS per karung wajib diisi.',
            'pcs_per_bag.integer' => 'PCS per karung harus berupa angka bulat.',
            'pcs_per_bag.min' => 'PCS per karung minimal 1.',
            'agent_price.numeric' => 'Harga khusus Agen harus berupa angka.',
            'agent_price.min' => 'Harga khusus Agen tidak boleh negatif.',
            'agent_min_qty.integer' => 'Minimal pembelian Agen harus berupa angka bulat.',
            'agent_min_qty.min' => 'Minimal pembelian Agen minimal 1 karung.',
        ]);

        DB::transaction(function () use ($validated) {
            // Kunci baris produk agar pengaturan harga/minimal tersimpan konsisten.
            $product = Product::query()
                ->whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $stock = AgentProductStock::query()
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            $stockData = [
                'stock_bags' => (int) $validated['stock_bags'],
                'pcs_per_bag' => (int) $validated['pcs_per_bag'],
            ];

            if ($stock) {
                $stock->update($stockData);
            } else {
                AgentProductStock::create([
                    'product_id' => (int) $product->id,
                    ...$stockData,
                ]);
            }

            // Tetap gunakan kolom products yang sudah dipakai alur harga Agen.
            $product->agent_price = $validated['agent_price'] ?? null;
            $product->agent_min_qty = $validated['agent_min_qty'] ?? null;
            $product->save();
        });

        return redirect()
            ->route('admin.agent-stocks.index', $request->only('search'))
            ->with('success', 'Stok bersama, harga khusus, dan minimal pembelian Agen berhasil disimpan.');
    }
}
