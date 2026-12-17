@extends('footer.info-layout')

@section('page-title')
    FAQ
@endsection

@section('info-content')

    <style>
        .ibex-faq-category {
            width: 100%;
            max-width: 100%;
            overflow: hidden;
        }

        .ibex-faq-item {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            margin-bottom: 28px;
        }

        .ibex-faq-item h4 {
            margin-bottom: 12px;
            line-height: 1.6;
        }

        /* Kontainer jawaban FAQ */
        .ibex-faq-answer-content {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            overflow-wrap: anywhere;
            word-break: normal;
            line-height: 1.7;
        }

        /* Jarak antarparagraf jawaban */
        .ibex-faq-answer-content p {
            margin: 0 0 12px;
        }

        .ibex-faq-answer-content p:last-child {
            margin-bottom: 0;
        }

        /* Batasi gambar agar tidak memenuhi halaman */
        .ibex-faq-answer-content img {
            display: block;
            width: auto !important;
            height: auto !important;
            max-width: 100% !important;
            max-height: 320px !important;
            object-fit: contain;
            object-position: left center;
            margin: 12px 0;
        }

        /* Trix menyimpan gambar di dalam figure */
        .ibex-faq-answer-content figure {
            display: block;
            width: auto !important;
            max-width: 100% !important;
            margin: 12px 0;
            padding: 0;
        }

        .ibex-faq-answer-content figure img {
            width: auto !important;
            height: auto !important;
            max-width: 100% !important;
            max-height: 320px !important;
            object-fit: contain;
        }

        .ibex-faq-answer-content figure figcaption {
            font-size: 12px;
            margin-top: 6px;
            color: #777;
        }

        /* Elemen HTML lain tidak boleh melebar keluar kontainer */
        .ibex-faq-answer-content * {
            max-width: 100%;
            box-sizing: border-box;
        }

        .ibex-faq-answer-content ul,
        .ibex-faq-answer-content ol {
            padding-left: 24px;
            margin: 10px 0;
        }

        .ibex-faq-answer-content table {
            display: block;
            max-width: 100%;
            overflow-x: auto;
        }

        /* INFORMASI IBEX RAINWEAR */
        .ibex-contact-box {
            max-width: 100%;
            box-sizing: border-box;
            background: #f5f5f5;
            border: 0;
            border-left: 4px solid #d71920;
            padding: 30px 28px;
            color: #222222;
        }

        .ibex-contact-box h3 {
            color: #171717;
            font-size: 17px;
            font-weight: 750;
            margin: 0 0 14px;
        }

        .ibex-contact-box p {
            color: #444444;
            font-size: 13px;
            line-height: 1.8;
            margin: 0 0 24px;
        }

        /* Hilangkan kotak/background hitam di pembungkus tombol */
        .ibex-info-button {
            display: block;
            width: fit-content;
            max-width: 100%;
            margin: 0;
            padding: 0;
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
        }

        .ibex-info-button a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            max-width: 100%;
            padding: 13px 24px;
            box-sizing: border-box;
            background: #d71920;
            border: 1px solid #d71920;
            border-radius: 4px;
            color: #ffffff !important;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-decoration: none !important;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .ibex-info-button a:hover {
            background: #a90000;
            border-color: #a90000;
            color: #ffffff !important;
        }

        @media (max-width: 600px) {
            .ibex-contact-box {
                padding: 22px 18px;
            }

            .ibex-info-button a {
                width: 100%;
                text-align: center;
            }
        }
    </style>

    <h2>FREQUENTLY ASKED QUESTIONS</h2>

    <p>
        Berikut beberapa pertanyaan yang sering ditanyakan pelanggan
        mengenai IBEX Rainwear.
    </p>

    @php
        $categoryLabels = [
            'registration' => 'REGISTRATION',
            'order' => 'ORDER',
            'product' => 'PRODUCT',
            'payment' => 'PAYMENT',
            'shipping' => 'SHIPPING',
            'refund' => 'REFUND',
            'membership' => 'MEMBERSHIP',
            'others' => 'OTHERS',
        ];

        $groupedFaqs = $faqs->groupBy(function ($faq) {
            return $faq->category ?: 'others';
        });
    @endphp

    @if ($faqs->isEmpty())
        <p>Belum ada FAQ yang tersedia.</p>
    @else
        @foreach ($categoryLabels as $category => $label)
            @if ($groupedFaqs->has($category))
                <div class="ibex-faq-category">
                    <h3>{{ $label }}</h3>

                    @foreach ($groupedFaqs[$category] as $faq)
                        <div class="ibex-faq-item">
                            <h4>{{ $faq->question }}</h4>

                            <div class="ibex-faq-answer-content">
                                {!! $faq->answer !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endforeach
    @endif

    <div class="ibex-contact-box">
        <h3>INFORMASI IBEX RAINWEAR</h3>

        <p>
            Silakan gunakan halaman informasi berikut untuk mengetahui
            layanan IBEX Rainwear.
        </p>

        <div class="ibex-info-button">
            <a href="{{ route('shipping') }}">
                SHIPPING INFORMATION
            </a>
        </div>
    </div>

@endsection
