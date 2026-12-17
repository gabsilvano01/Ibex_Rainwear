<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan IBEX Rainwear</title>
    <style>
        @page { margin: 24px 26px; }
        body { font-family: DejaVu Sans, sans-serif; color: #222; font-size: 9px; }
        .header { border-bottom: 2px solid #c91f2c; padding-bottom: 10px; margin-bottom: 14px; }
        h1 { font-size: 18px; margin: 0 0 5px; color: #171717; }
        .muted { color: #666; font-size: 8px; }
        .meta { margin-top: 8px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th { background: #f1f1f1; color: #333; font-weight: bold; text-align: left; }
        th, td { border: 1px solid #d9d9d9; padding: 6px 5px; vertical-align: top; word-wrap: break-word; }
        tbody tr:nth-child(even) { background: #fafafa; }
        .right { text-align: right; }
        .center { text-align: center; }
        .footer { margin-top: 12px; color: #666; font-size: 8px; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    @php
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
    @endphp

    <div class="header">
        <h1>IBEX RAINWEAR</h1>
        <div><strong>Laporan {{ $tabLabels[$tab] ?? 'Pesanan' }}</strong></div>
        <div class="meta">
            Dicetak: {{ $generatedAt->format('d-m-Y H:i') }}<br>
            Jumlah pesanan: {{ $orders->count() }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%">No</th>
                <th style="width: 11%">Nomor Pesanan</th>
                <th style="width: 12%">Customer</th>
                <th style="width: 8%">Telepon</th>
                <th style="width: 10%">Total</th>
                <th style="width: 9%">Status Pesanan</th>
                <th style="width: 9%">Pembayaran</th>
                <th style="width: 9%">Metode</th>
                <th style="width: 17%">Produk</th>
                <th style="width: 6%">Kurir</th>
                <th style="width: 6%">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                @php
                    $products = $order->items->map(function ($item) {
                        return ($item->product->name ?? 'Produk dihapus') . ' x' . ($item->quantity ?? 1);
                    })->implode(', ');
                    $status = strtolower($order->status ?? '');
                    $amount = $order->grand_total ?? $order->total_amount ?? 0;
                @endphp
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $order->order_number ?? $order->id }}</td>
                    <td>{{ $order->user->name ?? 'Customer dihapus' }}<br><span class="muted">{{ $order->user->email ?? '-' }}</span></td>
                    <td>{{ $order->user->phone ?? '-' }}</td>
                    <td class="right">Rp {{ number_format((float) $amount, 0, ',', '.') }}</td>
                    <td>{{ $statusLabels[$status] ?? strtoupper($status ?: '-') }}</td>
                    <td>{{ strtoupper($order->payment_status ?? '-') }}</td>
                    <td>{{ $order->payment_method ?? '-' }}</td>
                    <td>{{ $products ?: '-' }}</td>
                    <td>{{ $order->courier ?? '-' }}</td>
                    <td>{{ optional($order->created_at)->format('d-m-Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="center">Tidak ada pesanan untuk filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen dibuat otomatis oleh sistem administrasi IBEX Rainwear.
    </div>
</body>
</html>
