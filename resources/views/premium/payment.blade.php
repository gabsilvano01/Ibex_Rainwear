@extends('layouts.app')

@section('content')
<section class="ibex-premium-checkout">
    <div class="ibex-checkout-shell">

        <header class="ibex-checkout-heading">
            <div class="ibex-checkout-brand">
                <span class="ibex-brand-mark"><i class="fa-solid fa-shield-halved"></i></span>
                <span>IBEX RAINWEAR</span>
            </div>

            <span class="ibex-secure-label">
                <i class="fa-solid fa-lock"></i>
                SECURE CHECKOUT
            </span>

            <h1>Upgrade ke <span>IBEX Premium</span></h1>
            <p>Selesaikan pembayaran untuk mulai menikmati keuntungan khusus member Premium.</p>
        </header>

        <main class="ibex-checkout-card">
            <div class="ibex-card-top">
                <div class="ibex-premium-symbol">
                    <i class="fa-solid fa-crown"></i>
                </div>
                <div>
                    <span class="ibex-card-eyebrow">MEMBERSHIP PLAN</span>
                    <h2>IBEX Premium</h2>
                    <p>Akses keanggotaan Premium IBEX Rainwear</p>
                </div>
                <span class="ibex-plan-badge">PREMIUM</span>
            </div>

            <div class="ibex-order-details">
                <div class="ibex-detail-row">
                    <span>Nomor transaksi</span>
                    <strong class="ibex-order-id">{{ $membership->midtrans_order_id }}</strong>
                </div>
                <div class="ibex-detail-row">
                    <span>Durasi membership</span>
                    <strong>{{ max(1, (int) ($membership->duration_months ?: 8)) }} Bulan</strong>
                </div>
            </div>

            <div class="ibex-total-row">
                <div>
                    <span>Total pembayaran</span>
                    <small>Sudah termasuk biaya membership</small>
                </div>
                <strong>Rp{{ number_format((float) $membership->price, 0, ',', '.') }}</strong>
            </div>

            <div class="ibex-payment-section">
                <div class="ibex-section-heading">
                    <span class="ibex-step-number">1</span>
                    <div>
                        <h3>Metode pembayaran</h3>
                        <p>Pilih metode pembayaran yang tersedia</p>
                    </div>
                </div>

                <div class="ibex-qris-option">
                    <span class="ibex-qris-icon"><i class="fa-solid fa-qrcode"></i></span>
                    <span class="ibex-qris-copy">
                        <strong>QRIS</strong>
                        <small>Scan kode QR menggunakan mobile banking atau e-wallet.</small>
                    </span>
                    <span class="ibex-selected"><i class="fa-solid fa-check"></i></span>
                </div>

                <button
                    type="button"
                    id="pay-button"
                    class="ibex-pay-button"
                    @if (empty($snapToken)) disabled @endif
                >
                    <span>Bayar sekarang</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

                <div class="ibex-payment-assurance">
                    <i class="fa-solid fa-lock"></i>
                    Pembayaran aman diproses oleh Midtrans
                </div>
            </div>

            <div class="ibex-checkout-footnote">
                <i class="fa-solid fa-circle-info"></i>
                <p>Membership Premium akan aktif otomatis setelah pembayaran berhasil dikonfirmasi oleh Midtrans. Jika pembayaran masih pending, selesaikan transaksi melalui aplikasi pembayaran kamu.</p>
            </div>

            <div id="payment-message" class="ibex-payment-message" role="status" aria-live="polite"></div>
        </main>

        <p class="ibex-checkout-help">
            Mengalami kendala? Silakan hubungi tim IBEX Rainwear.
        </p>
    </div>
</section>

<style>
    .ibex-premium-checkout {
        --ibex-red: #d71920;
        --ibex-ink: #171717;
        --ibex-muted: #737373;
        width: 100%;
        min-height: 650px;
        padding: 54px 20px 76px;
        background: #f5f6f8;
        box-sizing: border-box;
    }

    .ibex-premium-checkout *,
    .ibex-premium-checkout *::before,
    .ibex-premium-checkout *::after {
        box-sizing: border-box;
    }

    .ibex-checkout-shell {
        width: 100%;
        max-width: 650px;
        margin: 0 auto;
    }

    .ibex-checkout-heading {
        margin: 0 0 25px;
        text-align: center;
    }

    .ibex-checkout-brand {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        color: #262626;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
    }

    .ibex-brand-mark {
        display: inline-flex;
        width: 27px;
        height: 27px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: var(--ibex-red);
        color: #fff;
        font-size: 12px;
    }

    .ibex-secure-label {
        display: flex;
        width: fit-content;
        align-items: center;
        gap: 6px;
        margin: 0 auto 12px;
        color: #777;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.1px;
    }

    .ibex-checkout-heading h1 {
        margin: 0;
        color: var(--ibex-ink);
        font-size: clamp(25px, 4vw, 32px);
        font-weight: 800;
        line-height: 1.2;
    }

    .ibex-checkout-heading h1 span {
        color: var(--ibex-red);
    }

    .ibex-checkout-heading > p {
        max-width: 470px;
        margin: 10px auto 0;
        color: var(--ibex-muted);
        font-size: 13px;
        line-height: 1.65;
    }

    .ibex-checkout-card {
        overflow: hidden;
        padding: 30px;
        border: 1px solid #e9e9e9;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 12px 35px rgba(20, 20, 20, .07);
    }

    .ibex-card-top {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 23px;
        border-bottom: 1px solid #ededed;
    }

    .ibex-premium-symbol {
        display: flex;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #fff1f1;
        color: var(--ibex-red);
        font-size: 21px;
    }

    .ibex-card-eyebrow {
        color: #999;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .ibex-card-top h2 {
        margin: 3px 0 2px;
        color: var(--ibex-ink);
        font-size: 19px;
        font-weight: 800;
    }

    .ibex-card-top p {
        margin: 0;
        color: var(--ibex-muted);
        font-size: 11px;
    }

    .ibex-plan-badge {
        margin-left: auto;
        padding: 6px 9px;
        border-radius: 20px;
        background: #fff1f1;
        color: var(--ibex-red);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
    }

    .ibex-order-details {
        padding: 19px 0;
        border-bottom: 1px solid #ededed;
    }

    .ibex-detail-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 7px 0;
        color: var(--ibex-muted);
        font-size: 12px;
    }

    .ibex-detail-row strong {
        max-width: 68%;
        color: #242424;
        font-size: 12px;
        font-weight: 700;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .ibex-total-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 21px 0 23px;
    }

    .ibex-total-row > div {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .ibex-total-row span {
        color: #333;
        font-size: 13px;
        font-weight: 800;
    }

    .ibex-total-row small {
        color: #999;
        font-size: 10px;
    }

    .ibex-total-row > strong {
        color: var(--ibex-red);
        font-size: clamp(22px, 4vw, 27px);
        font-weight: 800;
        white-space: nowrap;
    }

    .ibex-payment-section {
        padding: 20px;
        border: 1px solid #ededed;
        border-radius: 12px;
        background: #fcfcfc;
    }

    .ibex-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 16px;
    }

    .ibex-step-number {
        display: flex;
        width: 27px;
        height: 27px;
        flex: 0 0 27px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--ibex-ink);
        color: #fff;
        font-size: 11px;
        font-weight: 800;
    }

    .ibex-section-heading h3 {
        margin: 0 0 3px;
        color: #222;
        font-size: 13px;
        font-weight: 800;
    }

    .ibex-section-heading p {
        margin: 0;
        color: #999;
        font-size: 10px;
    }

    .ibex-qris-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px;
        border: 1px solid var(--ibex-red);
        border-radius: 10px;
        background: #fff;
    }

    .ibex-qris-icon {
        display: flex;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: var(--ibex-red);
        color: #fff;
        font-size: 19px;
    }

    .ibex-qris-copy {
        display: flex;
        min-width: 0;
        flex: 1;
        flex-direction: column;
        gap: 4px;
    }

    .ibex-qris-copy strong {
        color: #222;
        font-size: 13px;
        font-weight: 800;
    }

    .ibex-qris-copy small {
        color: #858585;
        font-size: 10px;
        line-height: 1.5;
    }

    .ibex-selected {
        display: flex;
        width: 21px;
        height: 21px;
        flex: 0 0 21px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #198754;
        color: #fff;
        font-size: 10px;
    }

    .ibex-pay-button {
        display: flex;
        width: 100%;
        min-height: 49px;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-top: 14px;
        padding: 13px 18px;
        border: 0;
        border-radius: 9px;
        background: var(--ibex-red);
        color: #fff;
        cursor: pointer;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .5px;
        transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
    }

    .ibex-pay-button:hover:not(:disabled) {
        transform: translateY(-1px);
        background: #b9141a;
        box-shadow: 0 7px 16px rgba(215, 25, 32, .2);
    }

    .ibex-pay-button:disabled {
        cursor: not-allowed;
        opacity: .6;
    }

    .ibex-payment-assurance {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-top: 13px;
        color: #929292;
        font-size: 10px;
    }

    .ibex-payment-assurance i {
        color: #198754;
    }

    .ibex-checkout-footnote {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: 17px;
        padding: 13px 14px;
        border-radius: 9px;
        background: #f6f6f6;
        color: #777;
    }

    .ibex-checkout-footnote i {
        margin-top: 2px;
        color: var(--ibex-red);
        font-size: 13px;
    }

    .ibex-checkout-footnote p {
        margin: 0;
        font-size: 10px;
        line-height: 1.65;
    }

    .ibex-payment-message {
        display: none;
        margin-top: 14px;
        padding: 12px 14px;
        border-radius: 8px;
        font-size: 12px;
        line-height: 1.55;
    }

    .ibex-payment-message.is-visible {
        display: block;
    }

    .ibex-payment-message.is-error {
        background: #fff0f0;
        color: #b42318;
    }

    .ibex-payment-message.is-success {
        background: #effaf3;
        color: #16733b;
    }

    .ibex-checkout-help {
        margin: 17px 0 0;
        color: #999;
        font-size: 10px;
        text-align: center;
    }

    @media (max-width: 600px) {
        .ibex-premium-checkout {
            min-height: 0;
            padding: 35px 14px 50px;
        }

        .ibex-checkout-card {
            padding: 21px 17px;
            border-radius: 13px;
        }

        .ibex-card-top {
            gap: 10px;
        }

        .ibex-premium-symbol {
            width: 44px;
            height: 44px;
            flex-basis: 44px;
        }

        .ibex-card-top h2 {
            font-size: 16px;
        }

        .ibex-card-top p {
            max-width: 175px;
            font-size: 10px;
        }

        .ibex-plan-badge {
            padding: 5px 7px;
            font-size: 8px;
        }

        .ibex-detail-row {
            font-size: 11px;
        }

        .ibex-detail-row strong {
            font-size: 11px;
        }

        .ibex-payment-section {
            padding: 15px 12px;
        }

        .ibex-total-row {
            align-items: flex-start;
        }
    }

    @media (max-width: 380px) {
        .ibex-plan-badge {
            display: none;
        }

        .ibex-total-row > strong {
            font-size: 21px;
        }
    }
</style>

<script
    src="{{ $isProduction
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ $clientKey }}"
></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const payButton = document.getElementById('pay-button');
        const messageBox = document.getElementById('payment-message');
        const snapToken = @json($snapToken);
        const successUrl = @json(route('premium.payment.success', $membership->id));

        function showMessage(message, type) {
            messageBox.textContent = message;
            messageBox.className = 'ibex-payment-message is-visible ' +
                (type === 'success' ? 'is-success' : 'is-error');
        }

        if (!payButton) {
            return;
        }

        if (!snapToken) {
            payButton.disabled = true;
            showMessage('Token pembayaran tidak tersedia. Silakan kembali dan buat pembayaran baru.', 'error');
            return;
        }

        payButton.addEventListener('click', function () {
            if (typeof window.snap === 'undefined') {
                showMessage('Layanan pembayaran Midtrans belum berhasil dimuat. Periksa koneksi internet lalu muat ulang halaman.', 'error');
                return;
            }

            payButton.disabled = true;
            payButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> MEMBUKA PEMBAYARAN...';

            window.snap.pay(snapToken, {
                onSuccess: function () {
                    showMessage('Pembayaran berhasil diterima. Status Premium sedang diperbarui.', 'success');
                    payButton.innerHTML = '<i class="fa-solid fa-check"></i> PEMBAYARAN DITERIMA';

                    window.setTimeout(function () {
                        window.location.href = successUrl;
                    }, 1800);
                },

                onPending: function () {
                    showMessage('Pembayaran QRIS masih menunggu konfirmasi. Selesaikan pembayaran melalui aplikasi yang kamu gunakan.', 'error');
                    payButton.disabled = false;
                    payButton.innerHTML = 'LANJUTKAN PEMBAYARAN';
                },

                onError: function () {
                    showMessage('Pembayaran belum berhasil. Silakan coba kembali.', 'error');
                    payButton.disabled = false;
                    payButton.innerHTML = '<i class="fa-solid fa-rotate-right"></i> COBA LAGI';
                },

                onClose: function () {
                    payButton.disabled = false;
                    payButton.innerHTML = '<span>Bayar sekarang</span><i class="fa-solid fa-arrow-right"></i>';
                    showMessage('Jendela pembayaran ditutup. Kamu masih dapat melanjutkan pembayaran selama transaksi belum kedaluwarsa.', 'error');
                }
            });
        });
    });
</script>
@endsection
