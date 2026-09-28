{{-- =========================================================
     IBEX RAINWEAR
     TERMS & CONDITIONS
     resources/views/footer/terms.blade.php
========================================================= --}}

@extends('footer.info-layout')


@section('page-title')
    TERMS & CONDITIONS
@endsection


@section('info-content')

    <h2>SYARAT &amp; KETENTUAN</h2>

    <p>
        Dengan mengakses dan menggunakan website IBEX Rainwear,
        pelanggan dianggap telah membaca, memahami, dan menyetujui
        syarat dan ketentuan yang berlaku.
    </p>


    {{-- =====================================================
         1. AKUN PENGGUNA
    ====================================================== --}}

    <h3>1. AKUN PENGGUNA</h3>

    <p>
        Pelanggan bertanggung jawab atas informasi akun yang
        diberikan pada saat melakukan registrasi dan wajib menjaga
        keamanan informasi akun masing-masing.
    </p>


    {{-- =====================================================
         2. PEMESANAN PRODUK
    ====================================================== --}}

    <h3>2. PEMESANAN PRODUK</h3>

    <p>
        Pelanggan dapat melakukan pemesanan melalui website dengan
        memilih produk, menentukan pilihan yang tersedia, kemudian
        melanjutkan proses checkout.
    </p>


    {{-- =====================================================
         3. HARGA PRODUK
    ====================================================== --}}

    <h3>3. HARGA PRODUK</h3>

    <p>
        Harga produk yang tercantum pada website merupakan harga
        yang berlaku pada saat pelanggan melakukan pemesanan.
        Harga dapat berubah sewaktu-waktu.
    </p>


    {{-- =====================================================
         4. KETERSEDIAAN PRODUK
    ====================================================== --}}

    <h3>4. KETERSEDIAAN PRODUK</h3>

    <p>
        Ketersediaan produk mengikuti stok yang tersedia.
        Apabila terjadi perbedaan informasi stok, IBEX Rainwear
        akan menghubungi pelanggan untuk memberikan solusi yang
        sesuai.
    </p>


    {{-- =====================================================
         5. PEMBAYARAN
    ====================================================== --}}

    <h3>5. PEMBAYARAN</h3>

    <p>
        Pelanggan wajib menyelesaikan pembayaran sesuai metode
        pembayaran yang tersedia pada halaman checkout.
    </p>


    {{-- =====================================================
         6. PENGIRIMAN
    ====================================================== --}}

    <h3>6. PENGIRIMAN</h3>

    <p>
        Pesanan akan diproses setelah pembayaran berhasil
        dikonfirmasi. Waktu pengiriman dapat berbeda tergantung
        lokasi tujuan dan layanan pengiriman yang digunakan.
    </p>

    <p>
        Informasi mengenai proses dan ketentuan pengiriman dapat
        dilihat pada halaman
        <a
            href="{{ route('shipping') }}"
            class="ibex-inline-link"
        >
            Shipping Information
        </a>.
    </p>


    {{-- =====================================================
         7. PENGEMBALIAN
    ====================================================== --}}

    <h3>7. PENGEMBALIAN</h3>

    <p>
        Pengembalian produk mengikuti ketentuan
        <a
            href="{{ route('refund-policy') }}"
            class="ibex-inline-link"
        >
            Return &amp; Refund Policy
        </a>
        yang berlaku di IBEX Rainwear.
    </p>


    {{-- =====================================================
         8. PERUBAHAN KETENTUAN
    ====================================================== --}}

    <h3>8. PERUBAHAN KETENTUAN</h3>

    <p>
        IBEX Rainwear dapat melakukan perubahan terhadap syarat
        dan ketentuan apabila diperlukan. Perubahan akan
        ditampilkan pada halaman ini.
    </p>


    {{-- =====================================================
         CATATAN
    ====================================================== --}}

    <div class="ibex-contact-box">

        <h3>
            CATATAN
        </h3>

        <p>
            Dengan melanjutkan penggunaan website dan melakukan
            pemesanan, pelanggan dianggap telah membaca dan
            memahami syarat dan ketentuan yang berlaku.
        </p>

    </div>

@endsection