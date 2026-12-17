@extends('layouts.app')

@section('content')
<div class="qris-demo-page">
    <div class="qris-demo-card">

        <div class="demo-label">
            QRIS DEMO
        </div>

        <h2>Pembayaran Pesanan</h2>
        <p class="description">
            Ini adalah simulasi pembayaran. QR Code ini bukan QRIS
            sungguhan dan tidak dapat digunakan untuk transfer uang.
        </p>

        <div class="order-info">
            <div>
                <span>Nomor Pesanan</span>
                <strong>{{ $order->order_number }}</strong>
            </div>

            <div>
                <span>Total Pembayaran</span>
                <strong class="amount">
                    Rp{{ number_format($order->grand_total, 0, ',', '.') }}
                </strong>
            </div>

            <div>
                <span>Status Pembayaran</span>
                <strong>{{ ucfirst($order->payment_status) }}</strong>
            </div>
        </div>

        <div class="fake-qr">
            <div class="qr-placeholder">
                <span>QRIS</span>
                <strong>DEMO</strong>
                <small>NOT VALID FOR PAYMENT</small>
            </div>
        </div>

        <p class="demo-warning">
            <strong>Perhatian:</strong> Jangan melakukan pembayaran
            sungguhan melalui gambar ini.
        </p>

        @if($order->payment_expires_at)
            <p class="expiry">
                Batas pembayaran:
                {{ $order->payment_expires_at->format('d M Y H:i') }}
            </p>
        @endif

        <div class="demo-actions">
            <form
                action="{{ route('qris.demo.simulate', $order) }}"
                method="POST"
            >
                @csrf
                <input type="hidden" name="result" value="success">

                <button type="submit" class="btn-success">
                    Simulasikan Berhasil
                </button>
            </form>

            <form
                action="{{ route('qris.demo.simulate', $order) }}"
                method="POST"
            >
                @csrf
                <input type="hidden" name="result" value="failed">

                <button type="submit" class="btn-failed">
                    Simulasikan Gagal
                </button>
            </form>
        </div>

    </div>
</div>

<style>
.qris-demo-page {
    min-height: 80vh;
    padding: 45px 20px;
    background: #f5f5f5;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.qris-demo-card {
    width: 100%;
    max-width: 480px;
    background: #fff;
    padding: 32px;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,.07);
    text-align: center;
}

.demo-label {
    display: inline-block;
    padding: 7px 15px;
    color: #fff;
    background: #d71920;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
}

.qris-demo-card h2 {
    margin: 18px 0 8px;
    color: #171717;
}

.description {
    color: #777;
    font-size: 13px;
    line-height: 1.6;
}

.order-info {
    margin: 25px 0;
    padding: 18px;
    background: #f8f8f8;
    border-radius: 10px;
    text-align: left;
}

.order-info div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin: 10px 0;
    font-size: 13px;
}

.order-info span {
    color: #777;
}

.order-info strong {
    text-align: right;
    color: #222;
}

.order-info .amount {
    color: #d71920;
    font-size: 17px;
}

.fake-qr {
    display: flex;
    justify-content: center;
    margin: 25px 0;
}

.qr-placeholder {
    width: 210px;
    height: 210px;
    border: 8px solid #222;
    background:
        repeating-conic-gradient(#222 0 25%, #fff 0 50%)
        0 0 / 18px 18px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    position: relative;
}

.qr-placeholder span,
.qr-placeholder strong,
.qr-placeholder small {
    background: white;
    padding: 5px 12px;
}

.qr-placeholder span {
    font-size: 17px;
    font-weight: bold;
}

.qr-placeholder strong {
    color: #d71920;
    font-size: 30px;
}

.qr-placeholder small {
    font-size: 9px;
    font-weight: bold;
}

.demo-warning {
    padding: 12px;
    background: #fff4e5;
    color: #875400;
    border-radius: 8px;
    font-size: 12px;
    line-height: 1.5;
}

.expiry {
    color: #777;
    font-size: 12px;
}

.demo-actions {
    display: grid;
    gap: 10px;
    margin-top: 25px;
}

.demo-actions button {
    width: 100%;
    border: none;
    border-radius: 8px;
    padding: 13px;
    color: white;
    font-weight: 700;
    cursor: pointer;
}

.btn-success {
    background: #198754;
}

.btn-failed {
    background: #d71920;
}

@media(max-width: 480px) {
    .qris-demo-card {
        padding: 22px 16px;
    }

    .order-info div {
        flex-direction: column;
        gap: 4px;
    }

    .order-info strong {
        text-align: left;
    }
}
</style>
@endsection
