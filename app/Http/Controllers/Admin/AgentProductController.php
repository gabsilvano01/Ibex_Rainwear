<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\AgentProductStock;
use Illuminate\View\View;

class AgentProductController extends Controller
{
    /**
     * Menampilkan informasi stok bersama ketika admin
     * membuka halaman produk milik seorang agen.
     *
     * Stok tidak dimiliki secara terpisah oleh agen.
     * Semua agen menggunakan stok berdasarkan product_id.
     */
    public function index(Agent $agent): View
    {
        $agent->load('user');

        $stocks = AgentProductStock::query()
            ->with('product')
            ->whereHas('product')
            ->orderByDesc('updated_at')
            ->get();

        $totalProducts = $stocks->count();

        $totalBags = (int) $stocks->sum('stock_bags');

        $totalPcs = (int) $stocks->sum(function ($stock) {
            return (int) $stock->stock_bags
                * (int) $stock->pcs_per_bag;
        });

        return view('admin.agents.products.index', compact(
            'agent',
            'stocks',
            'totalProducts',
            'totalBags',
            'totalPcs'
        ));
    }
}
