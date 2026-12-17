@extends('admin.layouts.app')

@section('title', 'Tindak Lanjut CS')

@section('content')

<style>
    .cs-page {
        padding: 20px 25px 35px;
        color: #171717;
    }

    .cs-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(0,0,0,.035);
        overflow: hidden;
    }

    .cs-header {
        padding: 23px 25px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .cs-title {
        font-size: 22px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .cs-subtitle {
        font-size: 13px;
        color: #888;
        margin: 0;
    }

    .cs-count {
        background: #fff3f3;
        color: #c91f2c;
        border: 1px solid #f3d5d7;
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 13px;
        font-weight: 700;
    }

    .cs-info {
        margin: 20px 25px;
        padding: 13px 15px;
        border-radius: 9px;
        background: #fff9e9;
        border: 1px solid #f2e2b6;
        color: #80621c;
        font-size: 12px;
        line-height: 1.6;
    }

    .cs-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .cs-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .cs-table th {
        background: #f8f8f8;
        color: #777;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .04em;
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    .cs-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
        font-size: 12px;
    }

    .cs-table tr:last-child td {
        border-bottom: none;
    }

    .cs-order-number {
        font-weight: 800;
        color: #171717;
        margin-bottom: 4px;
    }

    .cs-muted {
        color: #888;
        font-size: 11px;
    }

    .cs-customer {
        font-weight: 700;
        margin-bottom: 4px;
    }

    .cs-age {
        display: inline-block;
        background: #fff0e5;
        color: #b45a16;
        padding: 5px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
    }

    .cs-contact {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 11px;
        border-radius: 7px;
        background: #e9f8ef;
        border: 1px solid #c8ebd5;
        color: #16834e;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .cs-contact:hover {
        background: #d9f2e3;
        color: #116b40;
    }

    .cs-no-phone {
        color: #c12b35;
        font-size: 11px;
    }

    .cs-form {
        min-width: 220px;
    }

    .cs-form select,
    .cs-form textarea {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 7px;
        padding: 8px 10px;
        font-size: 11px;
        margin-bottom: 7px;
        background: #fff;
    }

    .cs-form textarea {
        min-height: 55px;
        resize: vertical;
    }

    .cs-save {
        width: 100%;
        border: none;
        border-radius: 7px;
        padding: 9px;
        background: #171717;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .cs-save:hover {
        background: #c91f2c;
    }

    .cs-history {
        margin-top: 7px;
        color: #777;
        font-size: 10px;
        line-height: 1.5;
        white-space: normal;
    }

    .cs-empty {
        padding: 55px 20px !important;
        text-align: center;
        color: #888;
    }

    .cs-empty i {
        display: block;
        font-size: 35px;
        color: #bbb;
        margin-bottom: 10px;
    }

    .cs-footer {
        padding: 15px 22px;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .cs-pagination svg {
        width: 15px;
        height: 15px;
    }

    @media(max-width: 768px) {
        .cs-page {
            padding: 10px;
        }

        .cs-header {
            padding: 18px;
        }

        .cs-info {
            margin: 15px;
        }
    }
</style>

<div class="cs-page">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="cs-card">

        {{-- HEADER --}}
        <div class="cs-header">
            <div>
                <h4 class="cs-title">
                    <i class="bi bi-headset me-2"></i>
                    Tindak Lanjut Customer
                </h4>
                <p class="cs-subtitle">
                    Pantau pesanan yang sudah dikirim tetapi belum dikonfirmasi diterima pelanggan.
                </p>
            </div>

            <div class="cs-count">
                <i class="bi bi-clock-history me-1"></i>
                {{ $orders->total() }} Pesanan Perlu Dicek
            </div>
        </div>

        <div class="cs-info">
            <i class="bi bi-info-circle me-1"></i>
            Daftar ini menampilkan pesanan yang sudah dikirim minimal 7 hari dan belum dikonfirmasi
            diterima pelanggan. CS hanya mencatat hasil komunikasi, bukan menyelesaikan pesanan.
        </div>

        {{-- TABEL --}}
        <div class="cs-table-wrap">
            <table class="cs-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pesanan</th>
                        <th>Customer</th>
                        <th>Tanggal Kirim</th>
                        <th>Kontak</th>
                        <th>Hasil Tindak Lanjut</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                        @php
                            $customer = $order->user;

                            $phone = $customer
                                ? ($customer->shipping_phone ?: $customer->cell_phone)
                                : null;

                            $whatsappNumber = preg_replace('/[^0-9]/', '', (string) $phone);

                            if (str_starts_with($whatsappNumber, '0')) {
                                $whatsappNumber = '62' . substr($whatsappNumber, 1);
                            } elseif (str_starts_with($whatsappNumber, '8')) {
                                $whatsappNumber = '62' . $whatsappNumber;
                            }

                            $message = 'Halo ' . ($customer->name ?? 'Customer')
                                . ', kami dari IBEX Rainwear ingin memastikan apakah pesanan '
                                . ($order->order_number ?? '#' . $order->id)
                                . ' sudah diterima dengan baik. Terima kasih.';

                            $followUp = $order->followUp->first();
                        @endphp

                        <tr>

                            <td>
                                {{ $orders->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="cs-order-number">
                                    {{ $order->order_number ?? '#' . $order->id }}
                                </div>

                                <div class="cs-muted">
                                    Rp {{ number_format((float) ($order->grand_total ?? $order->total_amount ?? 0), 0, ',', '.') }}
                                </div>
                            </td>

                            <td>
                                <div class="cs-customer">
                                    {{ $customer->name ?? 'Customer dihapus' }}
                                </div>

                                <div class="cs-muted">
                                    {{ $customer->email ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div>
                                    {{ $order->shipped_at?->format('d M Y') ?? '-' }}
                                </div>

                                <div class="cs-age">
                                    {{ (int) $order->shipped_at?->diffInDays(now()) }} hari
                                </div>
                            </td>

                            <td>
                                @if($whatsappNumber)
                                    <a
                                        href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode($message) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="cs-contact"
                                    >
                                        <i class="bi bi-whatsapp"></i>
                                        Hubungi
                                    </a>

                                    <div class="cs-muted mt-1">
                                        {{ $phone }}
                                    </div>
                                @else
                                    <span class="cs-no-phone">
                                        Nomor tidak tersedia
                                    </span>
                                @endif
                            </td>

                            <td>
                                <form
                                    method="POST"
                                    action="{{ route('admin.customer-follow-ups.store', $order->id) }}"
                                    class="cs-form"
                                >
                                    @csrf

                                    <select name="contact_status" required>
                                        <option value="contacted"
                                            @selected(($followUp->contact_status ?? '') === 'contacted')>
                                            Sudah Dihubungi
                                        </option>

                                        <option value="no_response"
                                            @selected(($followUp->contact_status ?? '') === 'no_response')>
                                            Belum Ada Respons
                                        </option>

                                        <option value="follow_up"
                                            @selected(($followUp->contact_status ?? '') === 'follow_up')>
                                            Perlu Dihubungi Lagi
                                        </option>
                                    </select>

                                    <select name="contact_result">
                                        <option value="">Pilih hasil komunikasi</option>

                                        <option value="received"
                                            @selected(($followUp->contact_result ?? '') === 'received')>
                                            Sudah Diterima
                                        </option>

                                        <option value="not_received"
                                            @selected(($followUp->contact_result ?? '') === 'not_received')>
                                            Belum Diterima
                                        </option>

                                        <option value="checking"
                                            @selected(($followUp->contact_result ?? '') === 'checking')>
                                            Sedang Dicek Customer
                                        </option>

                                        <option value="unreachable"
                                            @selected(($followUp->contact_result ?? '') === 'unreachable')>
                                            Tidak Bisa Dihubungi
                                        </option>

                                        <option value="other"
                                            @selected(($followUp->contact_result ?? '') === 'other')>
                                            Lainnya
                                        </option>
                                    </select>

                                    <textarea
                                        name="notes"
                                        placeholder="Catatan CS (opsional)"
                                    >{{ $followUp->notes ?? '' }}</textarea>

                                    <button type="submit" class="cs-save">
                                        <i class="bi bi-save me-1"></i>
                                        Simpan Catatan
                                    </button>

                                    @if($followUp?->contacted_at)
                                        <div class="cs-history">
                                            Terakhir dicatat:
                                            {{ $followUp->contacted_at->format('d M Y, H:i') }}
                                        </div>
                                    @endif

                                </form>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="cs-empty">
                                <i class="bi bi-check-circle"></i>

                                <strong>Tidak ada pesanan yang perlu ditindaklanjuti.</strong>

                                <div class="small mt-2">
                                    Semua pesanan masih dalam batas waktu atau sudah dikonfirmasi pelanggan.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="cs-footer">

            <div class="text-muted small">
                Menampilkan {{ $orders->firstItem() ?? 0 }}
                sampai {{ $orders->lastItem() ?? 0 }}
                dari {{ $orders->total() }} pesanan
            </div>

            <div class="cs-pagination">
                {{ $orders->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
