<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $categories = DB::table('categories')->count();
            $products = DB::table('products')->count();
            $customers = DB::table('users')->count();
            $orders = DB::table('orders')->count();
            $totalSales = DB::table('orders')
                ->where('status', 'completed')
                ->sum('grand_total') ?? 0;
            $banners = DB::table('banners')->count();

            $pendingOrders = DB::table('orders')->where('status', 'pending')->count();
            $processingOrders = DB::table('orders')->where('status', 'processing')->count();
            $shippedOrders = DB::table('orders')->where('status', 'shipped')->count();
            $completedOrders = DB::table('orders')->where('status', 'completed')->count();
            $cancelledOrders = DB::table('orders')->where('status', 'cancelled')->count();

            $lowStockProducts = DB::table('products')
                ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
                ->select('products.*', 'categories.name as category_name')
                ->where('products.stock', '<=', 5)
                ->orderBy('products.stock', 'asc')
                ->limit(5)
                ->get();
            
            $lowStockCount = DB::table('products')
                ->where('stock', '<=', 5)
                ->count();

            $latestOrders = DB::table('orders')
                ->leftJoin('users', 'orders.user_id', '=', 'users.id')
                ->select('orders.*', 'users.name as user_name')
                ->orderBy('orders.created_at', 'desc')
                ->limit(5)
                ->get();

            $salesLabels = [];
            $salesData = [];
            
            for ($i = 11; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $salesLabels[] = $month->format('M');
                
                $total = DB::table('orders')
                    ->where('status', 'completed')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->sum('grand_total');
                
                $salesData[] = (float) $total;
            }

            // KIRIM KE VIEW dashboard
            return view('dashboard', compact(
                'categories',
                'products',
                'customers',
                'orders',
                'totalSales',
                'banners',
                'pendingOrders',
                'processingOrders',
                'shippedOrders',
                'completedOrders',
                'cancelledOrders',
                'lowStockProducts',
                'lowStockCount',
                'latestOrders',
                'salesLabels',
                'salesData'
            ));
            
        } catch (\Exception $e) {
            dd('Error: ' . $e->getMessage() . ' line ' . $e->getLine());
        }
    }
}