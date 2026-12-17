<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pembayaran QRIS - IBEX Rainwear</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #f5f5f5;
            color: #222;
            min-height: 100vh;
        }

        .topbar {
            background: #111;
            color: #fff;
            padding: 17px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand span {
            color: #e31e24;
        }

        .topbar a {
            color: #fff;
            text-decoration: none;
            font-size: 13px;
        }

        .topbar a:hover {
            color: #e31e24;
        }

        .container {
            width: 92%;
            max-width: 850px;
            margin: 45px auto;
        }

        .page-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .page-heading p {
            color: #777;
            font-size: 13px;
            line-height: 1.7;
        }

        .payment-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .05);
        }

        .status {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background: #fff8e6;
            border: 1px solid #f4dfad;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 12px;
            color: #8a6500;
            line-height: 1.7;
        }

        .status-icon {
            font-size: 22px;
        }

        .order-info {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }

        .info-label {
            color: #888;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 700;
            word-break: break-word;
        }

        .total-section {
            background: #fafafa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .total-label {
            color: #666;
            font-size: 13px;
        }

        .total-value {
            color: #e31e24;
            font-size: 23px;
            font-weight: 800;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
        }

        .qris-label {
            font-size: 20px;
            font-weight: 800;
            border: 2px solid #222;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .method-name {
            font-size: 14px;
            font-weight: 700;
        }

        .method-description {
            color: #888;
            font-size: 11px;
            margin-top: 5px;
            line-height: 1.6;
        }

        .btn-pay {
            width: 100%;
            border: none;
            background: #e31e24;
            color: white;
            padding: 16px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: .2s;
        }

        .btn-pay:hover {
            background: #bd171c;
        }

        .btn-pay:disabled {
            background: #999;
            cursor: not-allowed;
        }

        .btn-back {
            display: block;
            text-align: center;
            color: #666;
            text-decoration: none;
            font-size: 12px;
            margin-top: 18px;
        }

        .btn-back:hover {
            color: #e31e24;
        }

        .security-note {
            text-align: center;
            color: #999;
            font-size: 11px;
            line-height: 1.8;
            margin-top: 25px;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #999;
            font-size: 11px;
        }

        @media (max-width: 600px) {
            .container {
                margin: 25px auto;
            }

            .payment-card {
                padding: 20px;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .total-value {
                font-size: 20px;
            }

            .topbar {
                padding: 15px 5%;
            }

            .order-info {
                flex-direction: column;
            }

            .order-info > div:last-child {
                text-align: left !important;
            }

            .total-row {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="brand">
        IBEX <span>RAINWEAR</span>
    </div>

    <a href="{{ route('orders.index') }}">
        Pesanan Saya
    </a>
</header>

<main class="container">

    <div class="page-heading">
        <h1>Selesaikan Pembayaran</h1>

        <p>
            Silakan lakukan pembayaran pesanan IBEX Rainwear
            menggunakan QRIS.
        </p>
    </div>

    <section class="payment-card">

        <div class="status">
            <span class="status-icon">⏳</span>

            <div>
                <strong>Menunggu Pembayaran</strong>
                <br>
                Selesaikan pembayaran sebelum batas waktu berakhir.
            </div>
        </div>

        <div class="order-info">
            <div>
                <div class="info-label">Nomor Pesanan</div>

                <div class="info-value">
                    {{ $order->order_number }}
                </div>
            </div>

            <div style="text-align: right;">
                <div class="info-label">Tanggal Pesanan</div>

                <div class="info-value">
                    {{ $order->created_at->format('d M Y, H:i') }}
                </div>
            </div>
        </div>

        <div class="total-section">
            <div class="total-row">
                <span class="total-label">
                    Total Pembayaran
                </span>

                <span class="total-value">
                    Rp{{ number_format((float) $order->grand_total, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="payment-method">
            <div class="qris-label">
                QRIS
            </div>

            <div>
                <div class="method-name">
                    Pembayaran QRIS
                </div>

                <div class="method-description">
                    Bayar menggunakan aplikasi pembayaran
                    yang mendukung QRIS.
                </div>
            </div>
        </div>

        <button
            type="button"
            id="pay-button"
            class="btn-pay"
        >
            BAYAR SEKARANG
        </button>

        <a
            href="{{ route('orders.show', $order) }}"
            class="btn-back"
        >
            Lihat Detail Pesanan
        </a>

        <div class="security-note">
            Pembayaran diproses secara aman melalui Midtrans.
            <br>
            Status pembayaran diperbarui setelah notifikasi
            resmi Midtrans diterima dan diverifikasi.
        </div>

    </section>

</main>

<footer class="footer">
    &copy; {{ date('Y') }} IBEX Rainwear. All Rights Reserved.
</footer>

{{-- Midtrans Snap --}}
<script
    src="{{ $isProduction
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ $clientKey }}">
</script>

<script>
    const payButton = document.getElementById('pay-button');

    const snapToken = @json($snapToken);

    const orderDetailUrl = @json(route('orders.show', $order));

    let paymentWindowOpening = false;

    payButton.addEventListener('click', function () {

        if (paymentWindowOpening) {
            return;
        }

        if (typeof window.snap === 'undefined') {
            alert(
                'Layanan pembayaran belum berhasil dimuat. Silakan refresh halaman.'
            );

            return;
        }

        paymentWindowOpening = true;

        payButton.disabled = true;
        payButton.textContent = 'MEMBUKA PEMBAYARAN...';

        window.snap.pay(snapToken, {

            onSuccess: function () {

                payButton.textContent = 'MEMERIKSA PEMBAYARAN...';

                alert(
                    'Pembayaran berhasil dikirim. ' +
                    'Kami sedang menunggu konfirmasi resmi dari Midtrans.'
                );

                window.location.href = orderDetailUrl;
            },

            onPending: function () {

                alert(
                    'Pembayaran masih menunggu. ' +
                    'Silakan selesaikan pembayaran QRIS.'
                );

                paymentWindowOpening = false;

                payButton.disabled = false;
                payButton.textContent = 'BAYAR SEKARANG';
            },

            onError: function () {

                alert(
                    'Pembayaran belum berhasil. Silakan coba kembali.'
                );

                paymentWindowOpening = false;

                payButton.disabled = false;
                payButton.textContent = 'COBA BAYAR LAGI';
            },

            onClose: function () {

                paymentWindowOpening = false;

                payButton.disabled = false;
                payButton.textContent = 'BAYAR SEKARANG';
            }

        });

    });
</script>

</body>
</html>
