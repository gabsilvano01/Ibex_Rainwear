{{-- resources/views/pages/faq.blade.php --}}
@extends('footer.info-layout')

@section('page-title', 'Pertanyaan Umum')

@section('info-content')
<div class="ibex-public-faq">
    <header class="ibex-public-faq__intro">
        <span class="ibex-public-faq__eyebrow">IBEX RAINWEAR</span>
        <h2>Pertanyaan Umum</h2>
        <p>Temukan jawaban atas pertanyaan yang sering diajukan seputar akun, produk, pesanan, pembayaran, dan layanan IBEX Rainwear.</p>
    </header>

    @if(isset($faqs) && $faqs->isNotEmpty())
        @php
            $categoryLabels = [
                'registration' => 'Akun & Registrasi',
                'order' => 'Pesanan',
                'product' => 'Produk',
                'payment' => 'Pembayaran',
                'shipping' => 'Pengiriman',
                'refund' => 'Pengembalian',
                'membership' => 'Membership',
                'others' => 'Lainnya',
            ];
            $groupedFaqs = $faqs->groupBy('category');
        @endphp

        @foreach($groupedFaqs as $category => $items)
            <section class="ibex-public-faq__group">
                <h3>{{ $categoryLabels[$category] ?? ucfirst(str_replace('_', ' ', $category ?? 'Lainnya')) }}</h3>
                <div class="ibex-public-faq__list">
                    @foreach($items as $faq)
                        <details class="ibex-public-faq__item">
                            <summary>{{ $faq->question }}</summary>
                            <div class="ibex-public-faq__answer">{!! $faq->answer !!}</div>
                        </details>
                    @endforeach
                </div>
            </section>
        @endforeach
    @else
        <div class="ibex-public-faq__empty">
            <h3>FAQ Belum Tersedia</h3>
            <p>Informasi pertanyaan umum sedang disiapkan. Silakan hubungi tim IBEX Rainwear jika membutuhkan bantuan.</p>
            <a href="{{ route('contact') }}">Hubungi Kami</a>
        </div>
    @endif
</div>

<style>
.ibex-public-faq{width:100%;min-width:0;color:#242424;line-height:1.8}
.ibex-public-faq *{box-sizing:border-box}
.ibex-public-faq__intro{padding-bottom:25px;margin-bottom:26px;border-bottom:1px solid #e8e8e8}
.ibex-public-faq__eyebrow{display:inline-block;margin-bottom:8px;color:#ed1c24;font-size:11px;font-weight:800;letter-spacing:2px}
.ibex-public-faq__intro h2{margin:0 0 10px;color:#111;font-size:clamp(23px,3vw,32px);font-weight:800;line-height:1.3}
.ibex-public-faq__intro p,.ibex-public-faq__answer{color:#555;font-size:14px;line-height:1.9}
.ibex-public-faq__intro p{margin:0}
.ibex-public-faq__group{padding:20px 0;border-bottom:1px solid #ededed}
.ibex-public-faq__group h3{margin:0 0 14px;color:#171717;font-size:18px;font-weight:800}
.ibex-public-faq__item{margin:0 0 10px;border:1px solid #e7e7e7;border-radius:5px;background:#fff}
.ibex-public-faq__item summary{position:relative;padding:15px 42px 15px 16px;color:#222;font-size:14px;font-weight:700;cursor:pointer;list-style:none}
.ibex-public-faq__item summary::-webkit-details-marker{display:none}
.ibex-public-faq__item summary::after{content:'+';position:absolute;right:16px;top:50%;transform:translateY(-50%);color:#ed1c24;font-size:22px;font-weight:500}
.ibex-public-faq__item[open] summary::after{content:'−'}
.ibex-public-faq__answer{padding:0 16px 16px;overflow-wrap:anywhere}
.ibex-public-faq__answer>:first-child{margin-top:0}
.ibex-public-faq__answer>:last-child{margin-bottom:0}
.ibex-public-faq__answer img{max-width:100%;height:auto}
.ibex-public-faq__answer a{color:#c81726;text-decoration:underline;text-underline-offset:3px}
.ibex-public-faq__empty{padding:25px;background:#f7f7f7;border-left:4px solid #ed1c24}
.ibex-public-faq__empty h3{margin:0 0 8px;color:#171717;font-size:18px}
.ibex-public-faq__empty p{margin:0 0 14px;color:#555;font-size:14px}
.ibex-public-faq__empty a{display:inline-block;padding:10px 16px;background:#ed1c24;color:#fff;border-radius:4px;font-size:13px;font-weight:700;text-decoration:none}
@media(max-width:600px){.ibex-public-faq__group{padding:17px 0}.ibex-public-faq__item summary{padding:13px 38px 13px 13px;font-size:13px}.ibex-public-faq__answer{padding:0 13px 13px}}
</style>
@endsection
