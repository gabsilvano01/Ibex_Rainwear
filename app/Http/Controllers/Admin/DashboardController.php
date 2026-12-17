<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * =========================================================
     * ADMIN DASHBOARD
     * =========================================================
     */
    public function index()
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | BASIC COUNTS
            |--------------------------------------------------------------------------
            */

            $categories = Schema::hasTable('categories')
                ? DB::table('categories')->count()
                : 0;

            $products = Schema::hasTable('products')
                ? DB::table('products')->count()
                : 0;

            $customers = Schema::hasTable('users')
                ? DB::table('users')
                    ->whereIn('role', ['member', 'customer'])
                    ->count()
                : 0;

            $orders = Schema::hasTable('orders')
                ? DB::table('orders')->count()
                : 0;

            $banners = Schema::hasTable('banners')
                ? DB::table('banners')->count()
                : 0;


            /*
            |--------------------------------------------------------------------------
            | TOTAL SALES
            |--------------------------------------------------------------------------
            */

            $orderTotalColumn = null;

            if (Schema::hasTable('orders')) {

                if (Schema::hasColumn('orders', 'grand_total')) {

                    $orderTotalColumn = 'grand_total';

                } elseif (Schema::hasColumn('orders', 'total_amount')) {

                    $orderTotalColumn = 'total_amount';
                }
            }

            $totalSales = 0;

            if ($orderTotalColumn) {

                $totalSales = DB::table('orders')
                    ->where('status', 'completed')
                    ->sum($orderTotalColumn);
            }


            /*
            |--------------------------------------------------------------------------
            | ORDER STATUS
            |--------------------------------------------------------------------------
            */

            $pendingOrders = 0;
            $processingOrders = 0;
            $shippedOrders = 0;
            $completedOrders = 0;
            $cancelledOrders = 0;

            if (Schema::hasTable('orders')) {

                $pendingOrders = DB::table('orders')
                    ->where('status', 'pending')
                    ->count();

                $processingOrders = DB::table('orders')
                    ->where('status', 'processing')
                    ->count();

                $shippedOrders = DB::table('orders')
                    ->where('status', 'shipped')
                    ->count();

                $completedOrders = DB::table('orders')
                    ->where('status', 'completed')
                    ->count();

                $cancelledOrders = DB::table('orders')
                    ->whereIn('status', ['cancelled', 'canceled'])
                    ->count();
            }


            /*
            |--------------------------------------------------------------------------
            | LOW STOCK PRODUCTS
            |--------------------------------------------------------------------------
            */

            $lowStockProducts = collect();

            if (
                Schema::hasTable('products') &&
                Schema::hasTable('categories') &&
                Schema::hasColumn('products', 'category_id')
            ) {

                $lowStockProducts = DB::table('products')
                    ->leftJoin(
                        'categories',
                        'products.category_id',
                        '=',
                        'categories.id'
                    )
                    ->select(
                        'products.*',
                        'categories.name as category_name'
                    )
                    ->where('products.stock', '<', 10)
                    ->orderBy('products.stock', 'asc')
                    ->limit(5)
                    ->get();

            } elseif (Schema::hasTable('products')) {

                $lowStockProducts = DB::table('products')
                    ->select('products.*')
                    ->selectRaw("'Tanpa Kategori' as category_name")
                    ->where('products.stock', '<', 10)
                    ->orderBy('products.stock', 'asc')
                    ->limit(5)
                    ->get();
            }


            /*
            |--------------------------------------------------------------------------
            | LOW STOCK COUNT
            |--------------------------------------------------------------------------
            */

            $lowStockCount = 0;

            if (Schema::hasTable('products')) {

                $lowStockCount = DB::table('products')
                    ->where('stock', '<', 10)
                    ->count();
            }


            /*
            |--------------------------------------------------------------------------
            | LATEST ORDERS
            |--------------------------------------------------------------------------
            */

            $latestOrders = collect();

            if (
                Schema::hasTable('orders') &&
                Schema::hasTable('users') &&
                Schema::hasColumn('orders', 'user_id')
            ) {

                $latestOrders = DB::table('orders')
                    ->leftJoin(
                        'users',
                        'orders.user_id',
                        '=',
                        'users.id'
                    )
                    ->select(
                        'orders.*',
                        'users.name as user_name'
                    )
                    ->orderBy(
                        'orders.created_at',
                        'desc'
                    )
                    ->limit(5)
                    ->get();

            } elseif (Schema::hasTable('orders')) {

                $latestOrders = DB::table('orders')
                    ->select('orders.*')
                    ->orderBy(
                        'orders.created_at',
                        'desc'
                    )
                    ->limit(5)
                    ->get();
            }


            /*
            |--------------------------------------------------------------------------
            | SALES CHART - 12 MONTHS
            |--------------------------------------------------------------------------
            */

            $salesLabels = [];
            $salesData = [];

            for ($i = 11; $i >= 0; $i--) {

                $month = now()->subMonths($i);

                $salesLabels[] = $month->format('M');

                $total = 0;

                if (
                    Schema::hasTable('orders') &&
                    $orderTotalColumn &&
                    Schema::hasColumn('orders', 'created_at')
                ) {

                    $total = DB::table('orders')
                        ->where('status', 'completed')
                        ->whereYear(
                            'created_at',
                            $month->year
                        )
                        ->whereMonth(
                            'created_at',
                            $month->month
                        )
                        ->sum($orderTotalColumn);
                }

                $salesData[] = (float) $total;
            }


            /*
            |--------------------------------------------------------------------------
            | ADMIN DASHBOARD VIEW
            |--------------------------------------------------------------------------
            |
            | PENTING:
            | Jangan gunakan view('dashboard')
            | karena itu dapat mengambil dashboard frontend/member.
            |
            | Admin menggunakan:
            | resources/views/admin/dashboard.blade.php
            |
            |--------------------------------------------------------------------------
            */

            return view(
                'admin.dashboard',
                compact(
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
                )
            );


        } catch (\Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | ERROR HANDLING
            |--------------------------------------------------------------------------
            */

            dd([
                'Dashboard Error' => $e->getMessage(),
                'File' => $e->getFile(),
                'Line' => $e->getLine(),
            ]);
        }
    }
}