@extends('footer.info-layout')

@section('page-title')
    {{ $information->title ?? 'Syarat dan Ketentuan' }}
@endsection

@section('info-content')

@php
    $termsSections = [
        'Ketentuan Umum' => 'Dengan menggunakan website IBEX Rainwear, pengguna dianggap telah membaca dan menyetujui ketentuan yang berlaku.',
        'Penggunaan Website' => 'Pengguna wajib memberikan informasi yang benar dan tidak menggunakan website untuk aktivitas yang melanggar hukum.',
        'Produk dan Harga' => 'Informasi produk, harga, stok, promosi, dan ketersediaan dapat berubah sesuai kondisi yang berlaku.',
        'Pemesanan dan Pembayaran' => 'Pesanan diproses sesuai ketersediaan produk dan status pembayaran.',
        'Membership dan Promosi' => 'Fasilitas membership dan promosi mengikuti ketentuan yang ditetapkan IBEX Rainwear.',
        'Perubahan Ketentuan' => 'IBEX Rainwear dapat memperbarui ketentuan penggunaan apabila diperlukan.',
        'Hubungi Kami' => 'Untuk pertanyaan mengenai ketentuan ini, silakan hubungi IBEX Rainwear melalui halaman kontak.',
    ];

    $termsHtml = $information->content ?? '';
@endphp

<style>
.ibex-terms-document {
    width: 100%;
    min-width: 0;
    color: #333;
    font-size: 14px;
    line-height: 1.9;
    overflow-wrap: anywhere;
}

.ibex-terms-document h2 {
    margin: 0 0 18px;
    color: #171717;
    font-size: 24px;
    font-weight: 800;
    line-height: 1.4;
}

.ibex-terms-document h3 {
    margin: 28px 0 10px;
    color: #171717;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.5;
}

.ibex-terms-document p {
    margin: 0 0 16px;
    color: #555;
}

.ibex-terms-document ul,
.ibex-terms-document ol {
    padding-left: 24px;
    margin-bottom: 18px;
}

.ibex-terms-document img {
    max-width: 100%;
    height: auto;
}

.ibex-terms-document a {
    color: #b5121b;
    text-underline-offset: 3px;
}

.ibex-terms-document .ibex-contact-box {
    margin-top: 30px;
    padding: 20px;
    border: 1px solid #e2e2e2;
    border-left: 4px solid #d71920;
    border-radius: 6px;
    background: #fafafa;
}

.ibex-terms-document .ibex-contact-box h3 {
    margin-top: 0;
}

@media (max-width: 600px) {
    .ibex-terms-document {
        font-size: 13px;
    }

    .ibex-terms-document h2 {
        font-size: 21px;
    }

    .ibex-terms-document h3 {
        font-size: 15px;
    }
}
</style>

<article class="ibex-terms-document">

    @if (trim(strip_tags($termsHtml)) !== '')

        {!! $termsHtml !!}

    @else

        <h2>SYARAT DAN KETENTUAN</h2>

        <p>
            Dengan mengakses dan menggunakan website IBEX Rainwear,
            pelanggan dianggap telah membaca, memahami, dan menyetujui
            syarat dan ketentuan yang berlaku.
        </p>

        @foreach ($termsSections as $heading => $paragraph)
            <section>
                <h3>{{ $loop->iteration }}. {{ $heading }}</h3>
                <p>{{ $paragraph }}</p>
            </section>
        @endforeach

    @endif

</article>

@endsection
