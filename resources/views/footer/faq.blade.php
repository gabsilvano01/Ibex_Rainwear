{{-- =========================================================
     IBEX RAINWEAR
     FREQUENTLY ASKED QUESTIONS
     resources/views/footer/faq.blade.php
========================================================= --}}

@extends('footer.info-layout')


@section('page-title')
    FAQ
@endsection


@section('info-content')

    <h2>FREQUENTLY ASKED QUESTIONS</h2>

    <p>
        Berikut beberapa pertanyaan yang sering ditanyakan pelanggan
        mengenai IBEX Rainwear.
    </p>


    {{-- =====================================================
         REGISTRATION
    ====================================================== --}}

    <div class="ibex-faq-category">

        <h2>REGISTRATION</h2>


        <div class="ibex-faq-item">

            <h3>
                Bagaimana cara membuat akun?
            </h3>

            <p>
                Klik menu Register pada website, kemudian isi informasi
                yang diperlukan dan ikuti proses pendaftaran.
            </p>

        </div>


        <div class="ibex-faq-item">

            <h3>
                Apakah harus memiliki akun untuk berbelanja?
            </h3>

            <p>
                Akun diperlukan untuk menggunakan fitur tertentu dan
                membantu proses pemesanan serta pengelolaan transaksi.
            </p>

        </div>

    </div>


    {{-- =====================================================
         ORDER
    ====================================================== --}}

    <div class="ibex-faq-category">

        <h2>ORDER</h2>


        <div class="ibex-faq-item">

            <h3>
                Bagaimana cara melakukan pemesanan?
            </h3>

            <p>
                Pilih produk yang diinginkan, tentukan pilihan produk,
                kemudian lanjutkan ke proses checkout.
            </p>

        </div>


        <div class="ibex-faq-item">

            <h3>
                Bagaimana cara mengetahui status pesanan?
            </h3>

            <p>
                Status pesanan dapat dilihat melalui akun pelanggan
                setelah login.
            </p>

        </div>

    </div>


    {{-- =====================================================
         PRODUCT
    ====================================================== --}}

    <div class="ibex-faq-category">

        <h2>PRODUCT</h2>


        <div class="ibex-faq-item">

            <h3>
                Bagaimana cara memilih ukuran?
            </h3>

            <p>
                Informasi ukuran produk dapat dilihat pada detail
                produk. Pastikan untuk membaca informasi ukuran
                sebelum melakukan pemesanan.
            </p>

        </div>


        <div class="ibex-faq-item">

            <h3>
                Apakah produk memiliki pilihan warna?
            </h3>

            <p>
                Pilihan warna tersedia sesuai dengan masing-masing
                produk dan stok yang tersedia.
            </p>

        </div>

    </div>


    {{-- =====================================================
         PAYMENT
    ====================================================== --}}

    <div class="ibex-faq-category">

        <h2>PAYMENT</h2>


        <div class="ibex-faq-item">

            <h3>
                Metode pembayaran apa yang tersedia?
            </h3>

            <p>
                Metode pembayaran yang tersedia akan ditampilkan
                pada halaman checkout sesuai dengan sistem
                pembayaran yang digunakan.
            </p>

        </div>


        <div class="ibex-faq-item">

            <h3>
                Kapan pembayaran harus dilakukan?
            </h3>

            <p>
                Pembayaran dilakukan setelah pelanggan menyelesaikan
                proses checkout.
            </p>

        </div>

    </div>


    {{-- =====================================================
         SHIPPING / DELIVERY
    ====================================================== --}}

    <div class="ibex-faq-category">

        <h2>SHIPPING / DELIVERY</h2>


        <div class="ibex-faq-item">

            <h3>
                Kapan pesanan dikirim?
            </h3>

            <p>
                Pesanan diproses setelah pembayaran berhasil
                dikonfirmasi. Waktu pengiriman dapat berbeda
                tergantung lokasi tujuan dan layanan pengiriman
                yang digunakan.
            </p>

        </div>


        <div class="ibex-faq-item">

            <h3>
                Apakah semua wilayah dapat menerima pengiriman?
            </h3>

            <p>
                Ketersediaan pengiriman bergantung pada layanan
                kurir dan wilayah tujuan.
            </p>

        </div>


        <div class="ibex-faq-item">

            <h3>
                Di mana saya dapat melihat informasi pengiriman?
            </h3>

            <p>
                Informasi mengenai proses, area, estimasi waktu,
                dan layanan pengiriman dapat dilihat pada halaman
                Shipping Information.
            </p>

            <a
                href="{{ route('shipping') }}"
                class="ibex-faq-link"
            >
                SHIPPING INFORMATION
            </a>

        </div>

    </div>


    {{-- =====================================================
         REFUND
    ====================================================== --}}

    <div class="ibex-faq-category">

        <h2>REFUND</h2>


        <div class="ibex-faq-item">

            <h3>
                Bagaimana cara mengajukan pengembalian?
            </h3>

            <p>
                Pelanggan dapat mengajukan pengembalian sesuai
                dengan ketentuan yang berlaku dengan memberikan
                nomor pesanan dan informasi mengenai permasalahan
                produk.
            </p>

        </div>


        <div class="ibex-faq-item">

            <h3>
                Kapan refund diterima?
            </h3>

            <p>
                Refund diproses setelah pengajuan disetujui dan
                pemeriksaan pengembalian selesai. Waktu masuknya
                dana dapat bergantung pada metode pembayaran yang
                digunakan.
            </p>

        </div>


        <div class="ibex-faq-item">

            <h3>
                Di mana saya dapat melihat ketentuan refund?
            </h3>

            <p>
                Informasi lengkap mengenai pembatalan, pengembalian,
                dan refund dapat dilihat pada halaman Return &
                Refund Policy.
            </p>

            <a
                href="{{ route('refund-policy') }}"
                class="ibex-faq-link"
            >
                RETURN &amp; REFUND POLICY
            </a>

        </div>

    </div>


    {{-- =====================================================
         OTHERS
    ====================================================== --}}

    <div class="ibex-faq-category">

        <h2>OTHERS</h2>


        <div class="ibex-faq-item">

            <h3>
                Bagaimana cara mendapatkan bantuan?
            </h3>

            <p>
                Pelanggan dapat membaca informasi yang tersedia
                pada halaman Shipping Information, Terms &
                Conditions, Privacy Policy, Return Policy,
                dan FAQ.
            </p>

        </div>


        <div class="ibex-faq-item">

            <h3>
                Di mana saya dapat menemukan informasi mengenai
                kebijakan IBEX Rainwear?
            </h3>

            <p>
                Informasi mengenai kebijakan IBEX Rainwear dapat
                dilihat melalui halaman Privacy Policy, Terms &
                Conditions, serta Return & Refund Policy.
            </p>

        </div>

    </div>


    {{-- =====================================================
         QUICK INFORMATION
    ====================================================== --}}

    <div class="ibex-contact-box">

        <h3>
            INFORMASI IBEX RAINWEAR
        </h3>

        <p>
            Silakan gunakan halaman informasi berikut untuk
            mengetahui ketentuan dan layanan IBEX Rainwear.
        </p>


        <div class="ibex-info-button">

            <a href="{{ route('shipping') }}">
                SHIPPING INFORMATION
            </a>

        </div>

    </div>

@endsection