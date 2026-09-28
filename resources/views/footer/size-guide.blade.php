{{-- =========================================================
     IBEX RAINWEAR - SIZE GUIDE
     resources/views/footer/size-guide.blade.php
========================================================= --}}

@extends('footer.info-layout')

@section('page-title')
    SIZE GUIDE
@endsection


@section('info-content')

    {{-- =====================================================
         JUDUL
    ====================================================== --}}
    <section class="ibex-size-section">

        <h2>PANDUAN UKURAN</h2>

        <p>
            Mantol IBEX Rainwear menggunakan ukuran <strong>All Size</strong>
            yang dirancang dengan model longgar agar nyaman digunakan untuk
            berbagai bentuk tubuh.
        </p>

    </section>


    {{-- =====================================================
         UKURAN PRODUK
    ====================================================== --}}
    <section class="ibex-size-section">

        <h3>UKURAN MANTOL</h3>

        <div class="ibex-size-table-wrapper">

            <table class="ibex-size-table">

                <thead>
                    <tr>
                        <th>UKURAN</th>
                        <th>REKOMENDASI BERAT BADAN</th>
                        <th>KETERANGAN</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>
                            <strong>ALL SIZE</strong>
                        </td>

                        <td>
                            Hingga ±80 kg
                        </td>

                        <td>
                            Model longgar dan nyaman digunakan untuk
                            aktivitas sehari-hari maupun saat hujan.
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </section>


    {{-- =====================================================
         REKOMENDASI
    ====================================================== --}}
    <section class="ibex-size-section">

        <h3>REKOMENDASI PENGGUNA</h3>

        <p>
            Ukuran All Size cocok untuk pengguna dengan berat badan
            hingga sekitar <strong>80 kg</strong>.
        </p>

        <p>
            Karena model mantol dibuat lebih longgar dibandingkan
            pakaian biasa, produk tetap memberikan ruang gerak yang
            nyaman ketika digunakan bersama pakaian di dalamnya.
        </p>

    </section>


    {{-- =====================================================
         CARA MENENTUKAN UKURAN
    ====================================================== --}}
    <section class="ibex-size-section">

        <h3>CARA MENENTUKAN UKURAN</h3>

        <div class="ibex-measure-list">


            {{-- STEP 1 --}}
            <div class="ibex-measure-item">

                <div class="ibex-measure-number">
                    01
                </div>

                <div>

                    <h4>CEK BERAT BADAN</h4>

                    <p>
                        Mantol All Size direkomendasikan untuk pengguna
                        dengan berat badan hingga ±80 kg.
                    </p>

                </div>

            </div>


            {{-- STEP 2 --}}
            <div class="ibex-measure-item">

                <div class="ibex-measure-number">
                    02
                </div>

                <div>

                    <h4>PERHATIKAN TINGGI BADAN</h4>

                    <p>
                        Pastikan panjang mantol dapat menutupi bagian tubuh
                        dengan baik dan tetap memberikan ruang gerak yang
                        nyaman saat digunakan.
                    </p>

                </div>

            </div>


            {{-- STEP 3 --}}
            <div class="ibex-measure-item">

                <div class="ibex-measure-number">
                    03
                </div>

                <div>

                    <h4>PERHATIKAN RUANG GERAK</h4>

                    <p>
                        Model mantol dibuat longgar sehingga dapat digunakan
                        di atas pakaian atau jaket tanpa terasa terlalu sempit.
                    </p>

                </div>

            </div>


            {{-- STEP 4 --}}
            <div class="ibex-measure-item">

                <div class="ibex-measure-number">
                    04
                </div>

                <div>

                    <h4>PASTIKAN SESUAI KEBUTUHAN</h4>

                    <p>
                        Jika digunakan untuk aktivitas outdoor, pastikan
                        ukuran dan panjang mantol memberikan perlindungan
                        yang cukup sesuai kebutuhan penggunaan.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         GAMBAR KETERANGAN
    ====================================================== --}}
    <section class="ibex-size-section">

        <h3>GAMBAR KETERANGAN</h3>

        <p>
            Lihat gambar berikut untuk mengetahui bagian dan ukuran
            mantol secara lebih jelas.
        </p>


        <div class="ibex-size-guide-image">

            <img
                src="{{ asset('images/size-guide/size-guide.png') }}"
                alt="Panduan ukuran Mantol IBEX Rainwear"
                loading="lazy"
            >

        </div>

    </section>


    {{-- =====================================================
         CATATAN
    ====================================================== --}}
    <section class="ibex-size-section">

        <h3>CATATAN</h3>

        <div class="ibex-contact-box">

            <p>
                <strong>Ukuran produk: All Size</strong>
            </p>

            <p>
                Rekomendasi berat badan hingga ±80 kg.
            </p>

            <p>
                Untuk kenyamanan terbaik, perhatikan juga tinggi badan,
                bentuk tubuh, serta pakaian yang digunakan di dalam mantol.
            </p>

        </div>

    </section>

@endsection