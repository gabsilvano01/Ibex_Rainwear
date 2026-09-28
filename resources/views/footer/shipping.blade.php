{{-- =========================================================
     IBEX RAINWEAR
     SHIPPING INFORMATION
     resources/views/footer/shipping.blade.php
========================================================= --}}

@extends('footer.info-layout')


@section('page-title')
    SHIPPING INFORMATION
@endsection


@section('info-content')

    <h2>INFORMASI PENGIRIMAN</h2>

    <p>
        Informasi mengenai proses, area, estimasi waktu, dan
        ketentuan pengiriman IBEX Rainwear.
    </p>


    {{-- =====================================================
         INFORMASI PENGIRIMAN
    ====================================================== --}}

    <div class="ibex-shipping-features">

        <div class="ibex-shipping-feature">

            <div class="ibex-shipping-icon">
                <i class="fa-solid fa-truck"></i>
            </div>

            <h3>PENGIRIMAN</h3>

            <h4>KE SELURUH INDONESIA</h4>

            <p>
                Pesanan dapat dikirim ke berbagai wilayah
                di Indonesia melalui layanan ekspedisi
                yang tersedia.
            </p>

        </div>


        <div class="ibex-shipping-feature">

            <div class="ibex-shipping-icon">
                <i class="fa-regular fa-clock"></i>
            </div>

            <h3>PROSES</h3>

            <h4>PESANAN</h4>

            <p>
                Pesanan diproses setelah pembayaran berhasil
                dikonfirmasi oleh sistem.
            </p>

        </div>


        <div class="ibex-shipping-feature">

            <div class="ibex-shipping-icon">
                <i class="fa-solid fa-box"></i>
            </div>

            <h3>PILIHAN</h3>

            <h4>KURIR</h4>

            <p>
                Pilihan layanan pengiriman akan disesuaikan
                dengan wilayah tujuan dan ketersediaan kurir.
            </p>

        </div>


        <div class="ibex-shipping-feature">

            <div class="ibex-shipping-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <h3>AMAN &amp;</h3>

            <h4>TERPERCAYA</h4>

            <p>
                Pesanan dikemas dengan aman sebelum diserahkan
                kepada pihak ekspedisi.
            </p>

        </div>

    </div>


    {{-- =====================================================
         ESTIMASI PENGIRIMAN
    ====================================================== --}}

    <div class="ibex-shipping-section">

        <div class="ibex-shipping-section-title">

            <span>
                DELIVERY INFORMATION
            </span>

            <h2>
                ESTIMASI WAKTU PENGIRIMAN
            </h2>

        </div>


        <div class="ibex-shipping-table-wrapper">

            <table class="ibex-shipping-table">

                <thead>

                    <tr>

                        <th>
                            JENIS LAYANAN
                        </th>

                        <th>
                            JABODETABEK
                        </th>

                        <th>
                            PULAU JAWA
                        </th>

                        <th>
                            LUAR PULAU JAWA
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <tr>

                        <td>
                            Reguler
                        </td>

                        <td>
                            2 - 4 hari
                        </td>

                        <td>
                            2 - 5 hari
                        </td>

                        <td>
                            3 - 7 hari
                        </td>

                    </tr>


                    <tr>

                        <td>
                            Ekonomi
                        </td>

                        <td>
                            3 - 6 hari
                        </td>

                        <td>
                            4 - 8 hari
                        </td>

                        <td>
                            5 - 14 hari
                        </td>

                    </tr>


                    <tr>

                        <td>
                            Next Day
                        </td>

                        <td>
                            1 - 2 hari
                        </td>

                        <td>
                            1 - 3 hari
                        </td>

                        <td>
                            -
                        </td>

                    </tr>


                    <tr>

                        <td>
                            Same Day
                        </td>

                        <td>
                            Sesuai ketentuan kurir
                        </td>

                        <td>
                            -
                        </td>

                        <td>
                            -
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>


    {{-- =====================================================
         AREA PENGIRIMAN
    ====================================================== --}}

    <div class="ibex-shipping-area">

        <div class="ibex-shipping-area-content">

            <span class="ibex-shipping-label">
                SHIPPING AREA
            </span>

            <h2>
                AREA PENGIRIMAN
            </h2>

            <p>
                IBEX Rainwear melayani pengiriman ke seluruh
                wilayah Indonesia sesuai dengan jangkauan
                layanan ekspedisi yang tersedia.
            </p>


            <div class="ibex-indonesia-map">

                <i class="fa-solid fa-map-location-dot"></i>

                <span>
                    INDONESIA
                </span>

            </div>

        </div>

    </div>


    {{-- =====================================================
         CATATAN PENTING
    ====================================================== --}}

    <div class="ibex-shipping-notice">

        <div class="ibex-shipping-notice-icon">

            <i class="fa-solid fa-exclamation"></i>

        </div>


        <div class="ibex-shipping-notice-content">

            <h2>
                CATATAN PENTING
            </h2>

            <ul>

                <li>
                    Estimasi waktu pengiriman dapat berbeda
                    tergantung lokasi tujuan dan layanan ekspedisi.
                </li>

                <li>
                    Pesanan tidak diproses pada hari Minggu
                    dan hari libur nasional.
                </li>

                <li>
                    Untuk wilayah tertentu, beberapa layanan
                    pengiriman mungkin tidak tersedia.
                </li>

                <li>
                    Pastikan alamat pengiriman diisi dengan lengkap
                    dan benar untuk menghindari keterlambatan.
                </li>

                <li>
                    Pada periode promo atau high season,
                    proses pengiriman dapat membutuhkan waktu
                    lebih lama.
                </li>

            </ul>

        </div>

    </div>


    {{-- =====================================================
         KURIR
    ====================================================== --}}

    <div class="ibex-courier-section">

        <div class="ibex-shipping-section-title">

            <span>
                DELIVERY PARTNERS
            </span>

            <h2>
                KURIR YANG DIDUKUNG
            </h2>

        </div>


        <div class="ibex-courier-list">

            <div class="ibex-courier-item">
                <span>JNE</span>
            </div>

            <div class="ibex-courier-item">
                <span>J&amp;T EXPRESS</span>
            </div>

            <div class="ibex-courier-item">
                <span>SiCepat</span>
            </div>

            <div class="ibex-courier-item">
                <span>AnterAja</span>
            </div>

            <div class="ibex-courier-item">
                <span>Ninja Xpress</span>
            </div>

            <div class="ibex-courier-item">
                <span>POS INDONESIA</span>
            </div>

        </div>

    </div>


    {{-- =====================================================
         FINAL
    ====================================================== --}}

    <div class="ibex-shipping-final">

        <h2>
            INFORMASI LEBIH LANJUT
        </h2>

        <p>
            Jika memiliki pertanyaan mengenai pengiriman,
            silakan lihat FAQ IBEX Rainwear untuk mendapatkan
            informasi lebih lanjut.
        </p>

        <a href="{{ route('faq') }}">
            LIHAT FAQ
        </a>

    </div>

@endsection