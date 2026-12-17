<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderFollowUp;
use Illuminate\Http\Request;

class CustomerFollowUpController extends Controller
{
    /**
     * Daftar pesanan yang sudah dikirim minimal 7 hari
     * dan belum dikonfirmasi selesai oleh pelanggan.
     */
    public function index()
    {
        $orders = Order::with([
                'user',
                'items.product',
                'followUp',
            ])
            ->where('status', 'shipped')
            ->whereNotNull('shipped_at')
            ->where('shipped_at', '<=', now()->subDays(7))
            ->orderBy('shipped_at', 'asc')
            ->paginate(10);

        return view(
            'admin.customer-follow-ups.index',
            compact('orders')
        );
    }

    /**
     * Menyimpan catatan komunikasi CS.
     * Tidak mengubah status pesanan.
     */
    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'contact_status' => [
                'required',
                'in:contacted,no_response,follow_up',
            ],
            'contact_result' => [
                'nullable',
                'in:received,not_received,checking,unreachable,other',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        if ($order->status !== 'shipped') {
            return back()->with(
                'error',
                'Pesanan ini sudah tidak memerlukan tindak lanjut.'
            );
        }

        OrderFollowUp::updateOrCreate(
            ['order_id' => $order->id],
            [
                'admin_id' => auth('admin')->id(),
                'contact_status' => $validated['contact_status'],
                'contact_result' => $validated['contact_result'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'contacted_at' => now(),
            ]
        );

        return back()->with(
            'success',
            'Catatan CS berhasil disimpan. Status pesanan tidak berubah.'
        );
    }
}
