@extends('footer.info-layout')

@section('page-title', $information->title ?? 'Kebijakan Pengembalian Barang')

@section('info-content')
<div class="refund-policy-content">

    <div class="refund-policy-intro">
        <span class="refund-policy-eyebrow">IBEX RAINWEAR</span>
        <h2>{{ $information->title ?? 'Kebijakan Pengembalian Barang' }}</h2>
        <p>
            Informasi mengenai pengajuan pengembalian barang dan penyelesaian
            kendala pesanan IBEX Rainwear.
        </p>
    </div>

    @if (filled($information?->content))
        <article class="refund-policy-body">
            {!! $information->content !!}
        </article>
    @else
        <section class="refund-policy-section">
            <h3>1. Ketentuan Umum</h3>
            <p>
                IBEX Rainwear berkomitmen memberikan pengalaman berbelanja yang
                baik kepada setiap pelanggan. Jika produk yang diterima mengalami
                masalah, silakan hubungi tim kami untuk mendapatkan bantuan dan
                pemeriksaan lebih lanjut.
            </p>
        </section>

        <section class="refund-policy-section">
            <h3>2. Kondisi Pengajuan</h3>
            <p>Pengajuan dapat disampaikan apabila terdapat kendala seperti:</p>
            <ul>
                <li>Produk yang diterima tidak sesuai dengan pesanan.</li>
                <li>Produk mengalami kerusakan atau cacat saat diterima.</li>
                <li>Jumlah produk yang diterima tidak sesuai dengan pesanan.</li>
            </ul>
            <p>
                Setiap pengajuan akan diperiksa berdasarkan kondisi produk dan
                bukti transaksi yang diberikan.
            </p>
        </section>

        <section class="refund-policy-section">
            <h3>3. Cara Mengajukan Pengembalian</h3>
            <ol>
                <li>Siapkan nomor pesanan dan bukti pembelian.</li>
                <li>Dokumentasikan kondisi produk yang bermasalah.</li>
                <li>Hubungi tim IBEX Rainwear melalui halaman Contact Us.</li>
                <li>Tunggu konfirmasi dan petunjuk penyelesaian dari tim kami.</li>
            </ol>
        </section>

        <section class="refund-policy-section">
            <h3>4. Pemeriksaan dan Penyelesaian</h3>
            <p>
                Tim kami akan meninjau informasi dan bukti yang diberikan.
                Penyelesaian dapat berupa penggantian produk atau solusi lain
                berdasarkan hasil pemeriksaan dan kesepakatan yang berlaku.
            </p>
        </section>

        <section class="refund-policy-section">
            <h3>5. Pengembalian Dana</h3>
            <p>
                Jika pengembalian dana disetujui, proses dan metode pengembalian
                akan diinformasikan oleh tim IBEX Rainwear. Waktu penyelesaian
                dapat bergantung pada metode pembayaran dan penyedia layanan
                terkait.
            </p>
        </section>

        <section class="refund-policy-section">
            <h3>6. Hubungi Kami</h3>
            <p>
                Jika memiliki pertanyaan atau ingin mengajukan pengembalian,
                silakan hubungi tim kami.
            </p>
            <a href="{{ route('contact') }}" class="refund-policy-contact">
                Hubungi IBEX Rainwear
            </a>
        </section>
    @endif

</div>

<style>
    .refund-policy-content {
        color: #242424;
        line-height: 1.8;
    }

    .refund-policy-intro {
        padding-bottom: 26px;
        margin-bottom: 26px;
        border-bottom: 1px solid #e8e8e8;
    }

    .refund-policy-eyebrow {
        display: inline-block;
        margin-bottom: 8px;
        color: #ed1c24;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .refund-policy-intro h2 {
        margin: 0 0 12px;
        color: #111;
        font-size: clamp(23px, 3vw, 32px);
        font-weight: 800;
        line-height: 1.3;
    }

    .refund-policy-intro p,
    .refund-policy-section p,
    .refund-policy-section li,
    .refund-policy-body {
        color: #555;
        font-size: 14px;
        line-height: 1.9;
    }

    .refund-policy-intro p,
    .refund-policy-section p {
        margin-top: 0;
        margin-bottom: 12px;
    }

    .refund-policy-section {
        padding: 22px 0;
        border-bottom: 1px solid #ededed;
    }

    .refund-policy-section:last-child {
        border-bottom: 0;
    }

    .refund-policy-section h3,
    .refund-policy-body h2,
    .refund-policy-body h3 {
        margin: 0 0 12px;
        color: #171717;
        font-size: 18px;
        font-weight: 750;
    }

    .refund-policy-body h2,
    .refund-policy-body h3 {
        margin-top: 25px;
    }

    .refund-policy-body > :first-child {
        margin-top: 0;
    }

    .refund-policy-body ul,
    .refund-policy-body ol,
    .refund-policy-section ul,
    .refund-policy-section ol {
        padding-left: 23px;
        margin: 10px 0 16px;
    }

    .refund-policy-body a {
        color: #c9141b;
        text-underline-offset: 3px;
    }

    .refund-policy-contact {
        display: inline-block;
        margin-top: 8px;
        padding: 11px 19px;
        border-radius: 5px;
        background: #ed1c24;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: background .2s ease;
    }

    .refund-policy-contact:hover {
        background: #c9141b;
        color: #fff;
    }

    @media (max-width: 600px) {
        .refund-policy-section {
            padding: 18px 0;
        }

        .refund-policy-section h3,
        .refund-policy-body h2,
        .refund-policy-body h3 {
            font-size: 16px;
        }
    }
</style>
@endsection
