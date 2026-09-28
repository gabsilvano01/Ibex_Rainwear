<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    /**
     * ============================================================
     * QUERY UTAMA ORDERS
     * ============================================================
     */
    private function orderQuery(Request $request)
    {
        $query = Order::with([
            'user',
            'agent',
            'items.product',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        | Order ID / customer / email / phone
        */
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where(
                    'order_number',
                    'like',
                    '%' . $search . '%'
                );

                $q->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery
                        ->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%');
                });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER ORDER NUMBER
        |--------------------------------------------------------------------------
        */
        if ($request->filled('order_number')) {
            $query->where(
                'order_number',
                'like',
                '%' . trim($request->order_number) . '%'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS ORDER
        |--------------------------------------------------------------------------
        */
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER PAYMENT STATUS
        |--------------------------------------------------------------------------
        */
        if ($request->filled('payment_status')) {
            $query->where(
                'payment_status',
                $request->payment_status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER PAYMENT METHOD
        |--------------------------------------------------------------------------
        */
        if ($request->filled('payment_method')) {
            $query->where(
                'payment_method',
                $request->payment_method
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER CUSTOMER
        |--------------------------------------------------------------------------
        */
        if ($request->filled('customer')) {

            $customer = trim($request->customer);

            $query->whereHas('user', function ($q) use ($customer) {

                $q->where(
                    'name',
                    'like',
                    '%' . $customer . '%'
                )
                ->orWhere(
                    'email',
                    'like',
                    '%' . $customer . '%'
                )
                ->orWhere(
                    'phone',
                    'like',
                    '%' . $customer . '%'
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER PRODUCT
        |--------------------------------------------------------------------------
        */
        if ($request->filled('product')) {

            $product = trim($request->product);

            $query->whereHas('items.product', function ($q) use ($product) {

                $q->where(
                    'name',
                    'like',
                    '%' . $product . '%'
                );

                /*
                |--------------------------------------------------------------------------
                | CARI SKU JIKA KOLOM SKU TERSEDIA
                |--------------------------------------------------------------------------
                */
                if (Schema::hasColumn('products', 'sku')) {
                    $q->orWhere(
                        'sku',
                        'like',
                        '%' . $product . '%'
                    );
                }
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER AGENT / KURIR
        |--------------------------------------------------------------------------
        */
        if ($request->filled('agent')) {

            $agent = trim($request->agent);

            $query->whereHas('agent', function ($q) use ($agent) {

                $q->where(
                    'name',
                    'like',
                    '%' . $agent . '%'
                );

                /*
                |--------------------------------------------------------------------------
                | CARI EMAIL AGENT JIKA KOLOM TERSEDIA
                |--------------------------------------------------------------------------
                */
                if (Schema::hasColumn('agents', 'email')) {
                    $q->orWhere(
                        'email',
                        'like',
                        '%' . $agent . '%'
                    );
                }
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL MULAI
        |--------------------------------------------------------------------------
        */
        if ($request->filled('date_from')) {

            $query->whereDate(
                'created_at',
                '>=',
                $request->date_from
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL SELESAI
        |--------------------------------------------------------------------------
        */
        if ($request->filled('date_to')) {

            $query->whereDate(
                'created_at',
                '<=',
                $request->date_to
            );
        }

        return $query;
    }


    /**
     * ============================================================
     * INDEX / ORDER MANAGEMENT
     * ============================================================
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | STATISTIK GLOBAL
        |--------------------------------------------------------------------------
        | PENTING:
        | Statistik dihitung langsung dari database.
        | Tidak mengikuti filter status/search.
        |
        | Jadi ketika klik Pending:
        |
        | All Orders    tetap semua order
        | Pending       tetap jumlah pending
        | Processing    tetap jumlah processing
        | Shipped       tetap jumlah shipped
        | Completed     tetap jumlah completed
        | Cancelled     tetap jumlah cancelled
        |--------------------------------------------------------------------------
        */

        $totalOrders = Order::count();

        $stats = [
            'pending' => Order::where(
                'status',
                'pending'
            )->count(),

            'processing' => Order::where(
                'status',
                'processing'
            )->count(),

            'shipped' => Order::where(
                'status',
                'shipped'
            )->count(),

            'completed' => Order::where(
                'status',
                'completed'
            )->count(),

            'cancelled' => Order::where(
                'status',
                'cancelled'
            )->count(),
        ];


        /*
        |--------------------------------------------------------------------------
        | ORDER UNTUK TABEL
        |--------------------------------------------------------------------------
        | Query ini TETAP menggunakan filter dari request.
        |--------------------------------------------------------------------------
        */

        $orders = $this->orderQuery($request)
            ->latest()
            ->paginate(15)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | PAYMENT METHODS
        |--------------------------------------------------------------------------
        */

        $paymentMethods = Order::query()
            ->whereNotNull('payment_method')
            ->where(
                'payment_method',
                '!=',
                ''
            )
            ->select('payment_method')
            ->distinct()
            ->orderBy('payment_method')
            ->pluck('payment_method');


        /*
        |--------------------------------------------------------------------------
        | AGENTS
        |--------------------------------------------------------------------------
        */

        $agents = collect();

        try {

            $agents = \App\Models\Agent::query()
                ->orderBy('name')
                ->get();

        } catch (\Throwable $e) {

            $agents = collect();
        }


        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.orders.index',
            compact(
                'orders',
                'totalOrders',
                'stats',
                'paymentMethods',
                'agents'
            )
        );
    }


    /**
     * ============================================================
     * EXPORT ORDERS
     * ============================================================
     */
    public function export(Request $request): StreamedResponse
    {
        /*
        |--------------------------------------------------------------------------
        | FORMAT
        |--------------------------------------------------------------------------
        */

        $format = strtolower(
            $request->get(
                'format',
                'csv'
            )
        );

        if (!in_array($format, ['csv', 'xls'])) {
            $format = 'csv';
        }


        /*
        |--------------------------------------------------------------------------
        | EXPORT RANGE
        |--------------------------------------------------------------------------
        | filtered = mengikuti filter aktif
        | all      = seluruh order
        |--------------------------------------------------------------------------
        */

        $exportRange = $request->get(
            'export_range',
            'filtered'
        );


        if ($exportRange === 'all') {

            $orders = Order::with([
                'user',
                'agent',
                'items.product',
            ])
            ->latest()
            ->get();

        } else {

            $orders = $this->orderQuery($request)
                ->latest()
                ->get();
        }


        /*
        |--------------------------------------------------------------------------
        | FILE NAME
        |--------------------------------------------------------------------------
        */

        $filename =
            'IBEX-Orders-' .
            now()->format('Y-m-d-His');


        /*
        |--------------------------------------------------------------------------
        | CSV
        |--------------------------------------------------------------------------
        */

        if ($format === 'csv') {

            return response()->streamDownload(
                function () use ($orders) {

                    $handle = fopen(
                        'php://output',
                        'w'
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | UTF-8 BOM
                    |--------------------------------------------------------------------------
                    | Agar Excel membaca karakter Indonesia dengan benar.
                    |--------------------------------------------------------------------------
                    */

                    fwrite(
                        $handle,
                        "\xEF\xBB\xBF"
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | HEADER
                    |--------------------------------------------------------------------------
                    */

                    fputcsv($handle, [
                        'No',
                        'Order ID',
                        'Customer',
                        'Email',
                        'Phone',
                        'Total',
                        'Status Pesanan',
                        'Status Pembayaran',
                        'Metode Pembayaran',
                        'Produk',
                        'Kurir / Agent',
                        'Tracking Number',
                        'Tanggal Order',
                    ]);


                    /*
                    |--------------------------------------------------------------------------
                    | DATA
                    |--------------------------------------------------------------------------
                    */

                    foreach ($orders as $index => $order) {

                        /*
                        |--------------------------------------------------------------------------
                        | PRODUK
                        |--------------------------------------------------------------------------
                        */

                        $products = $order->items
                            ->map(function ($item) {

                                if (!$item->product) {
                                    return '-';
                                }

                                $name =
                                    $item->product->name
                                    ?? '-';

                                $qty =
                                    $item->quantity
                                    ?? 1;

                                return $name . ' x' . $qty;
                            })
                            ->implode(', ');


                        /*
                        |--------------------------------------------------------------------------
                        | ROW
                        |--------------------------------------------------------------------------
                        */

                        fputcsv($handle, [

                            $index + 1,

                            $order->order_number
                                ?? $order->id,

                            $order->user->name
                                ?? '-',

                            $order->user->email
                                ?? '-',

                            $order->user->phone
                                ?? '-',

                            $order->grand_total
                                ?? $order->total_amount
                                ?? $order->total
                                ?? 0,

                            strtoupper(
                                $order->status ?? '-'
                            ),

                            strtoupper(
                                $order->payment_status ?? '-'
                            ),

                            $order->payment_method
                                ?? '-',

                            $products ?: '-',

                            $order->agent->name
                                ?? '-',

                            $order->tracking_number
                                ?? '-',

                            $order->created_at
                                ? $order->created_at->format(
                                    'd-m-Y H:i'
                                )
                                : '-',
                        ]);
                    }


                    fclose($handle);
                },

                $filename . '.csv',

                [
                    'Content-Type' =>
                        'text/csv; charset=UTF-8',
                ]
            );
        }


        /*
        |--------------------------------------------------------------------------
        | EXCEL COMPATIBLE XLS
        |--------------------------------------------------------------------------
        */

        return response()->streamDownload(

            function () use ($orders) {

                echo '<html>';
                echo '<head>';
                echo '<meta charset="UTF-8">';
                echo '</head>';
                echo '<body>';

                echo '<table border="1">';

                /*
                |--------------------------------------------------------------------------
                | HEADER
                |--------------------------------------------------------------------------
                */

                echo '<thead>';
                echo '<tr>';

                $headers = [
                    'No',
                    'Order ID',
                    'Customer',
                    'Email',
                    'Phone',
                    'Total',
                    'Status Pesanan',
                    'Status Pembayaran',
                    'Metode Pembayaran',
                    'Produk',
                    'Kurir / Agent',
                    'Tracking Number',
                    'Tanggal Order',
                ];

                foreach ($headers as $header) {

                    echo '<th>'
                        . e($header)
                        . '</th>';
                }

                echo '</tr>';
                echo '</thead>';


                /*
                |--------------------------------------------------------------------------
                | BODY
                |--------------------------------------------------------------------------
                */

                echo '<tbody>';

                foreach ($orders as $index => $order) {

                    /*
                    |--------------------------------------------------------------------------
                    | PRODUK
                    |--------------------------------------------------------------------------
                    */

                    $products = $order->items
                        ->map(function ($item) {

                            if (!$item->product) {
                                return '-';
                            }

                            $name =
                                $item->product->name
                                ?? '-';

                            $qty =
                                $item->quantity
                                ?? 1;

                            return $name . ' x' . $qty;
                        })
                        ->implode(', ');


                    echo '<tr>';


                    /*
                    |--------------------------------------------------------------------------
                    | NO
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . ($index + 1)
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | ORDER ID
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            $order->order_number
                            ?? $order->id
                        )
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | CUSTOMER
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            $order->user->name
                            ?? '-'
                        )
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | EMAIL
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            $order->user->email
                            ?? '-'
                        )
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | PHONE
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            $order->user->phone
                            ?? '-'
                        )
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            $order->grand_total
                            ?? $order->total_amount
                            ?? $order->total
                            ?? 0
                        )
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | STATUS PESANAN
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            strtoupper(
                                $order->status ?? '-'
                            )
                        )
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | STATUS PEMBAYARAN
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            strtoupper(
                                $order->payment_status ?? '-'
                            )
                        )
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | METODE PEMBAYARAN
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            $order->payment_method
                            ?? '-'
                        )
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | PRODUK
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            $products ?: '-'
                        )
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | AGENT
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            $order->agent->name
                            ?? '-'
                        )
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | TRACKING
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            $order->tracking_number
                            ?? '-'
                        )
                        . '</td>';


                    /*
                    |--------------------------------------------------------------------------
                    | TANGGAL
                    |--------------------------------------------------------------------------
                    */

                    echo '<td>'
                        . e(
                            $order->created_at
                                ? $order->created_at->format(
                                    'd-m-Y H:i'
                                )
                                : '-'
                        )
                        . '</td>';


                    echo '</tr>';
                }

                echo '</tbody>';

                echo '</table>';

                echo '</body>';
                echo '</html>';
            },

            $filename . '.xls',

            [
                'Content-Type' =>
                    'application/vnd.ms-excel',
            ]
        );
    }


    /**
     * ============================================================
     * DETAIL ORDER
     * ============================================================
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'agent',
            'items.product',
        ]);

        return view(
            'admin.orders.show',
            compact('order')
        );
    }


    /**
     * ============================================================
     * UPDATE STATUS ORDER
     * ============================================================
     */
    public function updateStatus(
        Request $request,
        Order $order
    ) {

        $request->validate([
            'status' => [
                'required',
                'in:pending,processing,shipped,completed,cancelled',
            ],

            'tracking_number' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | DATA UPDATE
        |--------------------------------------------------------------------------
        */

        $data = [
            'status' => $request->status,
        ];


        /*
        |--------------------------------------------------------------------------
        | TRACKING NUMBER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('tracking_number')) {

            $data['tracking_number'] =
                trim($request->tracking_number);
        }


        /*
        |--------------------------------------------------------------------------
        | STATUS SHIPPED
        |--------------------------------------------------------------------------
        */

        if ($request->status === 'shipped') {

            $data['shipped_at'] =
                $order->shipped_at
                ?? now();
        }


        /*
        |--------------------------------------------------------------------------
        | STATUS COMPLETED
        |--------------------------------------------------------------------------
        */

        if ($request->status === 'completed') {

            $data['delivered_at'] =
                $order->delivered_at
                ?? now();
        }


        /*
        |--------------------------------------------------------------------------
        | STATUS KEMBALI KE PENDING / PROCESSING
        |--------------------------------------------------------------------------
        */

        if (
            in_array(
                $request->status,
                [
                    'pending',
                    'processing',
                ]
            )
        ) {

            $data['shipped_at'] = null;

            $data['delivered_at'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | STATUS CANCELLED
        |--------------------------------------------------------------------------
        */

        if ($request->status === 'cancelled') {

            $data['shipped_at'] = null;

            $data['delivered_at'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN
        |--------------------------------------------------------------------------
        */

        $order->update($data);


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->back()
            ->with(
                'success',
                'Status pesanan berhasil diupdate!'
            );
    }


    /**
     * ============================================================
     * UPDATE PAYMENT
     * ============================================================
     */
    public function updatePayment(
        Request $request,
        Order $order
    ) {

        $request->validate([
            'payment_status' => [
                'required',
                'in:pending,paid,failed,refunded',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | DATA UPDATE
        |--------------------------------------------------------------------------
        */

        $data = [
            'payment_status' =>
                $request->payment_status,
        ];


        /*
        |--------------------------------------------------------------------------
        | PAID
        |--------------------------------------------------------------------------
        */

        if ($request->payment_status === 'paid') {

            $data['paid_at'] =
                $order->paid_at
                ?? now();

        } else {

            $data['paid_at'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN
        |--------------------------------------------------------------------------
        */

        $order->update($data);


        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->back()
            ->with(
                'success',
                'Status pembayaran berhasil diupdate!'
            );
    }


    /**
     * ============================================================
     * DELETE ORDER
     * ============================================================
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with(
                'success',
                'Pesanan berhasil dihapus!'
            );
    }
}