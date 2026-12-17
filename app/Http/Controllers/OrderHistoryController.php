<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderStockRestorationService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrderHistoryController extends Controller
{
    /**
     * Daftar pesanan milik customer yang sedang login.
     */
    public function index(Request $request): View
    {
        $user = $request->user('web');

        $query = Order::query()
            ->where('user_id', $user->id)
            ->with(['items.product'])
            ->latest();

        if ($request->filled('status')) {
            $status = $request->input('status');

            if ($status === 'processing') {
                $query->whereIn('status', [
                    'processing',
                    'ready_to_ship',
                    'awaiting_pickup',
                ]);
            } elseif (in_array($status, Order::STATUSES, true)) {
                $query->where('status', $status);
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(
                'order_number',
                'like',
                '%' . $search . '%'
            );
        }

        $orders = $query
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    /**
     * Detail pesanan milik customer.
     */
    public function show(Request $request, int $order): View
    {
        $user = $request->user('web');

        $orderData = Order::query()
            ->where('user_id', $user->id)
            ->with(['items.product'])
            ->findOrFail($order);

        return view('orders.show', [
            'order' => $orderData,
        ]);
    }

    /**
     * Customer membatalkan pesanan.
     *
     * Customer hanya boleh membatalkan:
     * - pending
     * - processing
     *
     * Setelah ready_to_ship, pembatalan customer ditutup.
     */
    public function cancel(
        Request $request,
        int $order,
        OrderStockRestorationService $stockRestoration
    ): RedirectResponse {
        $user = $request->user('web');

        DB::transaction(function () use (
            $user,
            $order,
            $stockRestoration
        ) {
            $orderData = Order::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->findOrFail($order);

            abort_unless(
                in_array(
                    $orderData->status,
                    ['pending', 'processing'],
                    true
                ),
                422,
                'Pesanan hanya dapat dibatalkan ketika Menunggu Pembayaran atau Pesanan Diproses.'
            );

            // Kembalikan stok sesuai sumber pembelian.
            $stockRestoration->restore($orderData);

            // Pembayaran pending menjadi failed.
            // Pembayaran yang sudah paid tetap paid.
            // Refund diproses secara terpisah.
            if ($orderData->payment_status === 'pending') {
                $orderData->payment_status = 'failed';
            }

            $orderData->status = 'cancelled';

            $archiveData = [];

            if (Schema::hasColumn('orders', 'finalized_at')) {
                $archiveData['finalized_at'] = now();
            }

            if (Schema::hasColumn('orders', 'archived_at')) {
                $archiveData['archived_at'] = null;
            }

            if (!empty($archiveData)) {
                $orderData->forceFill($archiveData);
            }

            $orderData->save();
        });

        return redirect()
            ->route('orders.show', $order)
            ->with(
                'success',
                'Pesanan berhasil dibatalkan. Stok produk telah dikembalikan.'
            );
    }

    /**
     * Customer mengonfirmasi bahwa barang sudah diterima.
     */
    public function confirmReceived(
        Request $request,
        int $order
    ): RedirectResponse {
        $user = $request->user('web');

        DB::transaction(function () use ($user, $order) {

            $orderData = Order::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->findOrFail($order);

            abort_unless(
                $orderData->canBeConfirmedByCustomer(),
                422,
                'Pesanan belum dapat dikonfirmasi sebagai diterima.'
            );

            $orderData->update([
                'status' => 'completed',
                'delivered_at' => $orderData->delivered_at ?? now(),
            ]);

            $archiveData = [];

            if (Schema::hasColumn('orders', 'finalized_at')) {
                $archiveData['finalized_at'] = now();
            }

            if (Schema::hasColumn('orders', 'archived_at')) {
                $archiveData['archived_at'] = null;
            }

            if (!empty($archiveData)) {
                $orderData->forceFill($archiveData)->save();
            }
        });

        return redirect()
            ->route('orders.show', $order)
            ->with(
                'success',
                'Terima kasih! Pesanan berhasil dikonfirmasi telah diterima.'
            );
    }
}
