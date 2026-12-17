<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStockRestorationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    private const FINAL_STATUSES = [
        'completed',
        'cancelled',
    ];

    /**
     * Memeriksa ketersediaan kolom arsip.
     */
    private function supportsArchiveColumns(): bool
    {
        return Schema::hasColumn('orders', 'archived_at')
            && Schema::hasColumn('orders', 'finalized_at');
    }

    /**
     * QUERY UTAMA DAN FILTER PESANAN.
     */
    private function orderQuery(Request $request)
    {
        $query = Order::with([
            'user',
            'agent',
            'items.product',
        ]);

        // PENCARIAN UMUM
        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $hasPhone = Schema::hasColumn('users', 'phone');

            $query->where(function ($q) use ($search, $hasPhone) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search, $hasPhone) {
                        $user->where(function ($identity) use ($search, $hasPhone) {
                            $identity->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");

                            if ($hasPhone) {
                                $identity->orWhere('phone', 'like', "%{$search}%");
                            }
                        });
                    });
            });
        }

        // NOMOR ORDER
        if ($request->filled('order_number')) {
            $query->where(
                'order_number',
                'like',
                '%' . trim($request->order_number) . '%'
            );
        }

        // STATUS PESANAN
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // STATUS PEMBAYARAN
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // METODE PEMBAYARAN
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // CUSTOMER
        if ($request->filled('customer')) {
            $customer = trim($request->customer);
            $hasPhone = Schema::hasColumn('users', 'phone');

            $query->whereHas('user', function ($user) use ($customer, $hasPhone) {
                $user->where(function ($identity) use ($customer, $hasPhone) {
                    $identity->where('name', 'like', "%{$customer}%")
                        ->orWhere('email', 'like', "%{$customer}%");

                    if ($hasPhone) {
                        $identity->orWhere('phone', 'like', "%{$customer}%");
                    }
                });
            });
        }

        // PRODUK DAN SKU
        if ($request->filled('product')) {
            $product = trim($request->product);

            $query->whereHas('items.product', function ($q) use ($product) {
                $q->where(function ($search) use ($product) {
                    $search->where('name', 'like', "%{$product}%");

                    if (Schema::hasColumn('products', 'sku')) {
                        $search->orWhere('sku', 'like', "%{$product}%");
                    }
                });
            });
        }

        // JENIS CUSTOMER: MEMBER / PREMIUM / AGENT
        if ($request->filled('customer_type')) {
            $customerType = strtolower(trim((string) $request->customer_type));
            $hasMemberships = Schema::hasTable('memberships');
            $hasPurchaseType = Schema::hasTable('order_items')
                && Schema::hasColumn('order_items', 'purchase_type');

            if ($customerType === 'agent') {
                $query->where(function ($q) {
                    $q->whereHas('agent');

                    if (Schema::hasColumn('users', 'role')) {
                        $q->orWhereHas('user', fn ($user) => $user->where('role', 'agent'));
                    }
                });
            } elseif ($customerType === 'premium') {
                $query->where(function ($q) use ($hasMemberships, $hasPurchaseType) {
                    if (Schema::hasColumn('users', 'role')) {
                        $q->whereHas('user', fn ($user) => $user->where('role', 'premium'));
                    }

                    if ($hasMemberships) {
                        $method = Schema::hasColumn('users', 'role') ? 'orWhereHas' : 'whereHas';

                        $q->{$method}('user.memberships', function ($membership) {
                            if (Schema::hasColumn('memberships', 'status')) {
                                $membership->whereIn('status', ['active', 'aktif', 'approved']);
                            }

                            if (Schema::hasColumn('memberships', 'expires_at')) {
                                $membership->where(function ($expiry) {
                                    $expiry->whereNull('expires_at')
                                        ->orWhere('expires_at', '>=', now());
                                });
                            }

                            if (Schema::hasColumn('memberships', 'end_date')) {
                                $membership->where(function ($expiry) {
                                    $expiry->whereNull('end_date')
                                        ->orWhereDate('end_date', '>=', today());
                                });
                            }
                        });
                    }

                    if ($hasPurchaseType) {
                        $method = ($hasMemberships || Schema::hasColumn('users', 'role'))
                            ? 'orWhereHas'
                            : 'whereHas';

                        $q->{$method}('items', fn ($item) => $item->where('purchase_type', 'premium'));
                    }
                });
            } elseif ($customerType === 'member') {
                if (Schema::hasColumn('users', 'role')) {
                    $query->whereHas('user', fn ($user) => $user->whereIn('role', ['customer', 'member']));
                } else {
                    $query->whereHas('user');
                }

                if ($hasMemberships) {
                    $query->whereDoesntHave('user.memberships', function ($membership) {
                        if (Schema::hasColumn('memberships', 'status')) {
                            $membership->whereIn('status', ['active', 'aktif', 'approved']);
                        }

                        if (Schema::hasColumn('memberships', 'expires_at')) {
                            $membership->where(function ($expiry) {
                                $expiry->whereNull('expires_at')
                                    ->orWhere('expires_at', '>=', now());
                            });
                        }

                        if (Schema::hasColumn('memberships', 'end_date')) {
                            $membership->where(function ($expiry) {
                                $expiry->whereNull('end_date')
                                    ->orWhereDate('end_date', '>=', today());
                            });
                        }
                    });
                }

                if ($hasPurchaseType) {
                    $query->whereDoesntHave('items', fn ($item) => $item->where('purchase_type', 'premium'));
                }
            }
        }

        // FILTER TANGGAL
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        return $query;
    }

    /**
     * PEMBAGIAN TAB PESANAN.
     *
     * active  = semua status selain completed dan cancelled
     * history = completed/cancelled yang belum diarsipkan
     * archive = arsip manual atau otomatis setelah 30 hari
     */
    private function applyTab($query, string $tab, bool $hasArchiveColumns)
    {
        $cutoff = now()->subDays(30);

        if ($tab === 'history') {
            $query->whereIn('status', self::FINAL_STATUSES);

            if ($hasArchiveColumns) {
                $query->whereNull('archived_at')
                    ->where('finalized_at', '>', $cutoff);
            } else {
                $query->where(function ($q) use ($cutoff) {
                    $q->whereNull('delivered_at')
                        ->orWhere('delivered_at', '>', $cutoff);
                });
            }

            return $query;
        }

        if ($tab === 'archive') {
            $query->whereIn('status', self::FINAL_STATUSES);

            if ($hasArchiveColumns) {
                $query->where(function ($q) use ($cutoff) {
                    $q->whereNotNull('archived_at')
                        ->orWhere(function ($automatic) use ($cutoff) {
                            $automatic->whereNotNull('finalized_at')
                                ->where('finalized_at', '<=', $cutoff);
                        });
                });
            } else {
                $query->whereNotNull('delivered_at')
                    ->where('delivered_at', '<=', $cutoff);
            }

            return $query;
        }

        return $query->whereNotIn('status', self::FINAL_STATUSES);
    }

    /**
     * HALAMAN INDEX PESANAN.
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'active');

        if (!in_array($tab, ['active', 'history', 'archive'], true)) {
            $tab = 'active';
        }

        $perPage = (int) $request->query('per_page', 10);

        if (!in_array($perPage, [10, 20, 50], true)) {
            $perPage = 10;
        }

        $hasArchiveColumns = $this->supportsArchiveColumns();
        $cutoff = now()->subDays(30);

        // JUMLAH PESANAN AKTIF
        $activeCount = Order::whereNotIn(
            'status',
            self::FINAL_STATUSES
        )->count();

        // JUMLAH RIWAYAT DAN ARSIP
        if ($hasArchiveColumns) {
            $historyCount = Order::whereIn('status', self::FINAL_STATUSES)
                ->whereNull('archived_at')
                ->where('finalized_at', '>', $cutoff)
                ->count();

            $archiveCount = Order::whereIn('status', self::FINAL_STATUSES)
                ->where(function ($q) use ($cutoff) {
                    $q->whereNotNull('archived_at')
                        ->orWhere(function ($automatic) use ($cutoff) {
                            $automatic->whereNotNull('finalized_at')
                                ->where('finalized_at', '<=', $cutoff);
                        });
                })
                ->count();
        } else {
            $historyCount = Order::whereIn('status', self::FINAL_STATUSES)
                ->where(function ($q) use ($cutoff) {
                    $q->whereNull('delivered_at')
                        ->orWhere('delivered_at', '>', $cutoff);
                })
                ->count();

            $archiveCount = Order::whereIn('status', self::FINAL_STATUSES)
                ->whereNotNull('delivered_at')
                ->where('delivered_at', '<=', $cutoff)
                ->count();
        }

        // STATISTIK STATUS PESANAN
        $stats = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'ready_to_ship' => Order::where('status', 'ready_to_ship')->count(),
            'awaiting_pickup' => Order::where('status', 'awaiting_pickup')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        // QUERY BERDASARKAN TAB DAN FILTER
        $query = $this->orderQuery($request);

        $query = $this->applyTab(
            $query,
            $tab,
            $hasArchiveColumns
        );

        $orders = $query
            ->latest('created_at')
            ->paginate($perPage)
            ->withQueryString();

        // METODE PEMBAYARAN
        $paymentMethods = Order::whereNotNull('payment_method')
            ->where('payment_method', '!=', '')
            ->distinct()
            ->orderBy('payment_method')
            ->pluck('payment_method');

        return view('admin.orders.index', compact(
            'orders',
            'stats',
            'activeCount',
            'historyCount',
            'archiveCount',
            'tab',
            'perPage',
            'paymentMethods',
            'hasArchiveColumns'
        ));
    }

    /**
     * ARSIPKAN PESANAN SECARA MANUAL.
     */
    public function archive(Order $order)
    {
        abort_unless(
            in_array($order->status, self::FINAL_STATUSES, true),
            422,
            'Hanya pesanan Completed atau Cancelled yang dapat diarsipkan.'
        );

        abort_unless(
            $this->supportsArchiveColumns(),
            500,
            'Kolom arsip belum tersedia. Jalankan migration arsip terlebih dahulu.'
        );

        $order->forceFill([
            'archived_at' => now(),
            'finalized_at' => $order->finalized_at ?? now(),
        ])->save();

        return redirect()
            ->route('admin.orders.index', ['tab' => 'archive'])
            ->with('success', 'Pesanan berhasil dipindahkan ke Arsip.');
    }

    /**
     * PULIHKAN PESANAN DARI ARSIP KE RIWAYAT.
     */
    public function restore(Order $order)
    {
        abort_unless(
            in_array($order->status, self::FINAL_STATUSES, true),
            422,
            'Hanya pesanan Completed atau Cancelled yang dapat dipulihkan.'
        );

        abort_unless(
            $this->supportsArchiveColumns(),
            500,
            'Kolom arsip belum tersedia. Jalankan migration arsip terlebih dahulu.'
        );

        $order->forceFill([
            'archived_at' => null,
            'finalized_at' => now(),
        ])->save();

        return redirect()
            ->route('admin.orders.index', ['tab' => 'history'])
            ->with('success', 'Pesanan berhasil dikembalikan ke Riwayat.');
    }

    /**
     * EXPORT DATA PESANAN.
     */
    public function export(Request $request)
    {
        $format = strtolower($request->get('format', 'csv'));

        if (!in_array($format, ['csv', 'xls', 'pdf'], true)) {
            $format = 'csv';
        }

        $tab = $request->get('tab', 'active');

        if (!in_array($tab, ['active', 'history', 'archive'], true)) {
            $tab = 'active';
        }

        $hasArchiveColumns = $this->supportsArchiveColumns();

        $query = $this->orderQuery($request);

        $query = $this->applyTab(
            $query,
            $tab,
            $hasArchiveColumns
        );

        $orders = $query
            ->with(['user', 'agent', 'items.product'])
            ->latest('created_at')
            ->get();

        $filename = 'IBEX-Orders-' . $tab . '-' . now()->format('Ymd-His');

        // EXPORT PDF
        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.orders.export-pdf', [
                'orders' => $orders,
                'tab' => $tab,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        // EXPORT CSV
        if ($format === 'csv') {
            return response()->streamDownload(function () use ($orders) {
                $out = fopen('php://output', 'w');

                // UTF-8 BOM untuk Excel
                fwrite($out, "\xEF\xBB\xBF");

                fputcsv($out, [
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
                    'Mitra',
                    'Kurir',
                    'Tracking Number',
                    'Tanggal Order',
                ]);

                foreach ($orders as $index => $order) {
                    $products = $order->items->map(function ($item) {
                        return ($item->product->name ?? 'Produk dihapus')
                            . ' x'
                            . ($item->quantity ?? 1);
                    })->implode(', ');

                    fputcsv($out, [
                        $index + 1,
                        $order->order_number ?? $order->id,
                        $order->user->name ?? '-',
                        $order->user->email ?? '-',
                        $order->user->phone ?? '-',
                        $order->grand_total ?? $order->total_amount ?? 0,
                        ucfirst(str_replace('_', ' ', $order->status ?? '-')),
                        strtoupper($order->payment_status ?? '-'),
                        $order->payment_method ?? '-',
                        $products ?: '-',
                        $order->agent->name ?? '-',
                        $order->courier ?? '-',
                        $order->tracking_number ?? '-',
                        optional($order->created_at)->format('d-m-Y H:i') ?? '-',
                    ]);
                }

                fclose($out);
            }, $filename . '.csv', [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        // EXPORT XLS (HTML TABLE YANG DIFORMAT AGAR RAPI SAAT DIBUKA DI EXCEL)
        return response()->streamDownload(function () use ($orders, $tab, $filename) {
            $tabLabels = [
                'active' => 'Pesanan Aktif',
                'history' => 'Riwayat Pesanan',
                'archive' => 'Arsip Pesanan',
            ];

            $statusLabels = [
                'pending' => 'Pending',
                'processing' => 'Processing',
                'ready_to_ship' => 'Pengiriman Diatur',
                'awaiting_pickup' => 'Menunggu Pickup',
                'shipped' => 'Dikirim',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];

            echo '<!DOCTYPE html><html><head><meta charset="UTF-8">';
            echo '<style>
                body{font-family:Arial,sans-serif;color:#202124}
                .title{font-size:22px;font-weight:700;color:#c8202e}
                .subtitle{font-size:13px;color:#555}
                .meta{font-size:11px;color:#666}
                .summary{background:#f7f7f7;font-weight:bold}
                table{border-collapse:collapse;width:100%}
                th{background:#171717;color:#fff;font-weight:bold;text-align:center;padding:10px;border:1px solid #333}
                td{padding:8px;border:1px solid #d8d8d8;vertical-align:top}
                .even{background:#f7f7f7}
                .money{mso-number-format:"\\0022Rp\\0022\\ #,##0"}
                .center{text-align:center}
                .nowrap{white-space:nowrap}
            </style></head><body>';

            echo '<table>';
            echo '<tr><td colspan="14" class="title">IBEX RAINWEAR</td></tr>';
            echo '<tr><td colspan="14" class="subtitle">LAPORAN ' . e(strtoupper($tabLabels[$tab] ?? 'PESANAN')) . '</td></tr>';
            echo '<tr><td colspan="14" class="meta">Dicetak: ' . e(now()->format('d-m-Y H:i')) . ' &nbsp; | &nbsp; Total data: ' . $orders->count() . '</td></tr>';
            echo '<tr><td colspan="14"></td></tr>';

            $headings = [
                'No', 'Nomor Pesanan', 'Customer', 'Email', 'Telepon',
                'Total (Rp)', 'Status Pesanan', 'Status Pembayaran',
                'Metode Pembayaran', 'Produk', 'Mitra', 'Kurir',
                'Nomor Resi', 'Tanggal Pesanan',
            ];

            echo '<tr>';
            foreach ($headings as $heading) {
                echo '<th>' . e($heading) . '</th>';
            }
            echo '</tr>';

            foreach ($orders as $index => $order) {
                $products = $order->items->map(function ($item) {
                    return ($item->product->name ?? 'Produk dihapus')
                        . ' x' . ($item->quantity ?? 1);
                })->implode(', ');

                $status = strtolower((string) ($order->status ?? ''));
                $paymentStatus = strtoupper((string) ($order->payment_status ?? '-'));
                $amount = (float) ($order->grand_total ?? $order->total_amount ?? 0);

                $values = [
                    $index + 1,
                    $order->order_number ?? $order->id,
                    $order->user->name ?? '-',
                    $order->user->email ?? '-',
                    $order->user->phone ?? '-',
                    $amount,
                    $statusLabels[$status] ?? strtoupper($status ?: '-'),
                    $paymentStatus,
                    strtoupper((string) ($order->payment_method ?? '-')),
                    $products ?: '-',
                    $order->agent->name ?? '-',
                    $order->courier ?? '-',
                    $order->tracking_number ?? '-',
                    optional($order->created_at)->format('d-m-Y H:i') ?? '-',
                ];

                $rowClass = $index % 2 === 1 ? 'even' : '';
                echo '<tr class="' . $rowClass . '">';
                foreach ($values as $columnIndex => $value) {
                    $class = in_array($columnIndex, [0, 5], true) ? 'center' : '';
                    if ($columnIndex === 5) {
                        $class = 'money';
                    }
                    echo '<td class="' . $class . '">' . e($value) . '</td>';
                }
                echo '</tr>';
            }

            if ($orders->isEmpty()) {
                echo '<tr><td colspan="14" class="center">Tidak ada pesanan untuk filter ini.</td></tr>';
            }

            echo '</table></body></html>';
        }, $filename . '.xls', [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    /**
     * DETAIL PESANAN.
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'agent',
            'items.product',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * UPDATE STATUS PESANAN.
     *
     * Admin hanya boleh memajukan status secara berurutan.
     * Admin tidak boleh mengubah status menjadi completed.
     * Pembatalan akan mengembalikan stok melalui layanan restoration.
     */
    public function updateStatus(
        Request $request,
        Order $order,
        OrderStockRestorationService $stockRestoration
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:processing,ready_to_ship,awaiting_pickup,shipped,cancelled',
            ],
            'courier' => [
                'nullable',
                'string',
                'max:100',
            ],
            'tracking_number' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $newStatus = $validated['status'];

        DB::transaction(function () use (
            $order,
            $newStatus,
            $validated,
            $stockRestoration
        ) {
            $lockedOrder = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            // Pesanan final tidak boleh diubah lagi.
            abort_unless(
                !in_array($lockedOrder->status, self::FINAL_STATUSES, true),
                422,
                'Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah.'
            );

            // PEMBATALAN DIIZINKAN SELAMA BARANG BELUM DISERAHKAN
            // KEPADA KURIR. Status awaiting_pickup masih berarti pesanan
            // menunggu diserahkan, sedangkan shipped sudah masuk proses kirim.
            // Pesanan completed/cancelled tetap dilindungi oleh pengaman final di atas.
            if ($newStatus === 'cancelled') {
                abort_unless(
                    in_array(
                        $lockedOrder->status,
                        ['pending', 'processing', 'ready_to_ship', 'awaiting_pickup'],
                        true
                    ),
                    422,
                    'Pesanan tidak dapat dibatalkan setelah diserahkan kepada kurir atau selesai. Gunakan proses retur/refund.'
                );

                // Mengembalikan stok berdasarkan stock_source
                // dan stock_quantity pada setiap item pesanan.
                $stockRestoration->restore($lockedOrder);

                // Jika pembayaran masih pending, ubah menjadi failed
                // agar webhook tidak memproses ulang pesanan ini.
                // Jika sudah paid, status paid tetap dipertahankan.
                // Refund uang tetap diproses secara terpisah.
                if ($lockedOrder->payment_status === 'pending') {
                    $lockedOrder->payment_status = 'failed';
                }

                $lockedOrder->status = 'cancelled';

                if ($this->supportsArchiveColumns()) {
                    $lockedOrder->forceFill([
                        'finalized_at' => now(),
                        'archived_at' => null,
                    ]);
                }

                $lockedOrder->save();

                return;
            }

            // ALUR 1: PENDING -> PROCESSING
            if ($lockedOrder->status === 'pending') {

                abort_unless(
                    $newStatus === 'processing',
                    422,
                    'Pesanan harus diproses setelah pembayaran berhasil.'
                );

                abort_unless(
                    $lockedOrder->payment_status === 'paid',
                    422,
                    'Pesanan belum dapat diproses karena pembayaran belum berhasil.'
                );

                $lockedOrder->status = 'processing';
            }

            // ALUR 2: PROCESSING -> READY TO SHIP
            elseif ($lockedOrder->status === 'processing') {

                abort_unless(
                    $newStatus === 'ready_to_ship',
                    422,
                    'Status berikutnya adalah Pengiriman Diatur.'
                );

                $requestCourier = trim(
                    (string) ($validated['courier'] ?? '')
                );

                $requestTracking = trim(
                    (string) ($validated['tracking_number'] ?? '')
                );

                if ($requestCourier === '' || $requestTracking === '') {
                    abort(
                        422,
                        'Nama kurir dan nomor resi wajib diisi sebelum pengiriman diatur.'
                    );
                }

                $lockedOrder->courier = $requestCourier;
                $lockedOrder->tracking_number = $requestTracking;
                $lockedOrder->status = 'ready_to_ship';
            }

            // ALUR 3: READY TO SHIP -> AWAITING PICKUP
            elseif ($lockedOrder->status === 'ready_to_ship') {

                abort_unless(
                    $newStatus === 'awaiting_pickup',
                    422,
                    'Status berikutnya adalah Menunggu Diserahkan ke Kurir.'
                );

                $lockedOrder->status = 'awaiting_pickup';
            }

            // ALUR 4: AWAITING PICKUP -> SHIPPED
            elseif ($lockedOrder->status === 'awaiting_pickup') {

                abort_unless(
                    $newStatus === 'shipped',
                    422,
                    'Status berikutnya adalah Sedang Dikirim.'
                );

                abort_unless(
                    !empty($lockedOrder->courier)
                    && !empty($lockedOrder->tracking_number),
                    422,
                    'Kurir dan nomor resi harus tersedia sebelum pesanan dikirim.'
                );

                $lockedOrder->status = 'shipped';
                $lockedOrder->shipped_at = $lockedOrder->shipped_at ?? now();
            }

            else {
                abort(
                    422,
                    'Perubahan status pesanan tidak sesuai dengan urutan proses.'
                );
            }

            $lockedOrder->save();
        });

        return back()->with(
            'success',
            $newStatus === 'cancelled'
                ? 'Pesanan berhasil dibatalkan dan stok berhasil dikembalikan.'
                : 'Status pesanan berhasil diperbarui.'
        );
    }

    /**
     * UPDATE STATUS PEMBAYARAN.
     *
     * Logika pembayaran tetap dipisahkan dari status pesanan.
     */
    public function updatePayment(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
        ]);

        $order->update([
            'payment_status' => $request->payment_status,

            'paid_at' => $request->payment_status === 'paid'
                ? ($order->paid_at ?? now())
                : null,
        ]);

        return back()->with(
            'success',
            'Status pembayaran berhasil diperbarui.'
        );
    }

    /**
     * PESANAN TIDAK DIHAPUS.
     *
     * Method destroy tetap disediakan untuk kompatibilitas
     * dengan resource route yang sudah ada.
     */
    public function destroy(Order $order)
    {
        return back()->with(
            'warning',
            'Transaksi tidak dihapus. Gunakan fitur Arsipkan untuk menyembunyikan pesanan dari daftar.'
        );
    }
}
