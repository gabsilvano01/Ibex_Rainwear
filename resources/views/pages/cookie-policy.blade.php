@extends('footer.info-layout')

@section('page-title')
    Kebijakan Cookie
@endsection

@section('info-content')

@php
    $cookieHtml = $information->content ?? '';
@endphp

<style>
.ibex-cookie-document {
    width: 100%;
    color: #333;
    font-size: 14px;
    line-height: 1.9;
    overflow-wrap: anywhere;
}

.ibex-cookie-document h2 {
    margin: 0 0 18px;
    color: #171717;
    font-size: 24px;
    font-weight: 800;
    line-height: 1.4;
}

.ibex-cookie-document h3 {
    margin: 27px 0 9px;
    color: #171717;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.5;
}

.ibex-cookie-document p {
    margin: 0 0 15px;
    color: #555;
}

.ibex-cookie-document ul {
    padding-left: 24px;
    margin: 0 0 18px;
}

.ibex-cookie-document li {
    margin-bottom: 7px;
}

@media (max-width: 600px) {
    .ibex-cookie-document {
        font-size: 13px;
    }

    .ibex-cookie-document h2 {
        font-size: 21px;
    }

    .ibex-cookie-document h3 {
        font-size: 15px;
    }
}
</style>

<article class="ibex-cookie-document">

    @if (trim(strip_tags($cookieHtml)) !== '')

        {!! $cookieHtml !!}

    @else

        <h2>KEBIJAKAN COOKIE</h2>

        <p>
            IBEX Rainwear menggunakan cookie dan teknologi serupa
            untuk membantu website berfungsi dengan baik serta
            meningkatkan kenyamanan pelanggan saat berbelanja.
            Kebijakan ini menjelaskan pengertian, tujuan, dan
            pengelolaan cookie pada website IBEX Rainwear.
        </p>

        <h3>1. APA ITU COOKIE?</h3>

        <p>
            Cookie adalah file kecil yang disimpan pada perangkat
            pengunjung ketika mengakses website. Cookie membantu
            website mengingat informasi tertentu selama pengguna
            menjelajahi halaman.
        </p>

        <h3>2. JENIS DAN FUNGSI COOKIE</h3>

        <ul>
            <li>
                <strong>Cookie Esensial:</strong>
                Membantu fungsi dasar website seperti sesi login,
                keamanan, keranjang belanja, dan proses checkout.
            </li>
            <li>
                <strong>Cookie Preferensi:</strong>
                Membantu mengingat pilihan atau pengaturan pengguna
                apabila fitur tersebut tersedia.
            </li>
            <li>
                <strong>Cookie Analitik:</strong>
                Dapat digunakan untuk memahami penggunaan website
                dan meningkatkan kualitas layanan apabila layanan
                analitik diterapkan.
            </li>
            <li>
                <strong>Cookie Pemasaran:</strong>
                Dapat digunakan untuk mengukur efektivitas promosi
                apabila fitur pemasaran atau iklan diterapkan.
            </li>
        </ul>

        <h3>3. TUJUAN PENGGUNAAN COOKIE</h3>

        <p>
            Cookie dapat membantu IBEX Rainwear menjaga fungsi
            website, mendukung proses pemesanan, mengingat isi
            keranjang belanja, meningkatkan keamanan, dan
            memberikan pengalaman penggunaan yang lebih baik.
        </p>

        <h3>4. PENGELOLAAN COOKIE</h3>

        <p>
            Pengguna dapat mengatur, membatasi, atau menghapus
            cookie melalui pengaturan browser masing-masing.
            Pengguna perlu memahami bahwa pembatasan cookie
            tertentu dapat menyebabkan sebagian fungsi website
            tidak berjalan sebagaimana mestinya.
        </p>

        <h3>5. COOKIE PIHAK KETIGA</h3>

        <p>
            Beberapa layanan pihak ketiga yang digunakan pada
            website mungkin memiliki kebijakan cookie tersendiri.
            Penggunaan cookie pihak ketiga bergantung pada layanan
            yang benar-benar terintegrasi dan digunakan oleh
            IBEX Rainwear.
        </p>

        <h3>6. PERUBAHAN KEBIJAKAN</h3>

        <p>
            IBEX Rainwear dapat memperbarui Kebijakan Cookie ini
            apabila terdapat perubahan pada website, teknologi,
            atau ketentuan yang berlaku. Perubahan akan ditampilkan
            pada halaman ini.
        </p>

        <h3>7. HUBUNGI KAMI</h3>

        <p>
            Apabila memiliki pertanyaan mengenai Kebijakan Cookie,
            pelanggan dapat menghubungi tim IBEX Rainwear melalui
            formulir kontak yang tersedia pada website.
        </p>

    @endif

</article>

@endsection
