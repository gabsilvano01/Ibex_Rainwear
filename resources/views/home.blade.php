@extends('layouts.app')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | HOMEPAGE SETTINGS
    |--------------------------------------------------------------------------
    */

    $homepageSections = $homepageSections ?? collect();


    $topVideoSection = $homepageSections->get('top_video');

    $heroSection = $homepageSections->get('hero');

    $newArrivalsSection = $homepageSections->get('new_arrivals');

    $homeBannerSection = $homepageSections->get('home_banner');

    $recommendedSection = $homepageSections->get('recommended');

    $membershipSection = $homepageSections->get('membership');

    $popupSection = $homepageSections->get('member_popup');


    /*
    |--------------------------------------------------------------------------
    | HERO BANNERS
    |--------------------------------------------------------------------------
    */

    $heroBanners = $heroBanners ?? collect();


    /*
    |--------------------------------------------------------------------------
    | PROMO BANNERS
    |--------------------------------------------------------------------------
    */

    $promoBanners = $promoBanners ?? collect();

@endphp


<div class="ibex-home-page">


    {{-- ============================================================= --}}
    {{-- TOP VIDEO BANNER --}}
    {{-- ============================================================= --}}

    @if(
        !$topVideoSection ||
        $topVideoSection->is_active
    )

        <section class="top-video-banner">

            @if(
                $topVideoSection &&
                $topVideoSection->video
            )

                <video
                    class="top-video"
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="auto"
                    aria-label="IBEX Rainwear promotional video"
                >

                    <source
                        src="{{ asset('storage/' . $topVideoSection->video) }}"
                        type="video/mp4"
                    >

                    Browser kamu tidak mendukung video.

                </video>

            @else

                <video
                    class="top-video"
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="auto"
                    aria-label="IBEX Rainwear promotional video"
                >

                    <source
                        src="{{ asset('videos/banner.mp4') }}"
                        type="video/mp4"
                    >

                    Browser kamu tidak mendukung video.

                </video>

            @endif


            @if(
                $topVideoSection &&
                $topVideoSection->button_text
            )

                <div class="top-video-content">

                    <a
                        href="{{ $topVideoSection->button_link ?: '#' }}"
                        class="top-video-button"
                    >
                        {{ $topVideoSection->button_text }}
                    </a>

                </div>

            @endif

        </section>

    @endif


    {{-- ============================================================= --}}
    {{-- HERO BANNER --}}
    {{-- ============================================================= --}}

    @if(
        !$heroSection ||
        $heroSection->is_active
    )

        @include('partials.hero', [

            'heroBanners' => $heroBanners

        ])

    @endif


    {{-- ============================================================= --}}
    {{-- NEW ARRIVALS --}}
    {{-- ============================================================= --}}

    @if(
        !$newArrivalsSection ||
        $newArrivalsSection->is_active
    )

        @include('partials.new-arrival', [
    'homepageSection' => $newArrivalsSection,
    'newArrivalProducts' => $newArrivalProducts ?? collect(),
])

    @endif


    {{-- ============================================================= --}}
    {{-- HOME BANNER --}}
    {{-- ============================================================= --}}

    @if(
        !$homeBannerSection ||
        $homeBannerSection->is_active
    )

        <section class="home-banner">

            @if($promoBanners->count())

                @foreach($promoBanners as $banner)

                    <a
                        href="{{ $banner->link ?? route('new') }}"
                        class="home-banner-link"
                        aria-label="{{ $banner->title ?? 'IBEX Rainwear' }}"
                    >

                        @if($banner->image)

                            <img
                                src="{{ asset('storage/' . $banner->image) }}"
                                alt="{{ $banner->title ?? 'IBEX Rainwear' }}"
                                class="home-banner-image"
                                loading="lazy"
                            >

                        @endif

                    </a>

                @endforeach

            @else

                <a
                    href="{{ route('new') }}"
                    class="home-banner-link"
                    aria-label="Lihat koleksi terbaru IBEX Rainwear"
                >

                    <img
                        src="{{ asset('images/banner/banner2.jpg') }}"
                        alt="IBEX Rainwear - Koleksi Terbaru"
                        class="home-banner-image"
                        loading="lazy"
                    >

                </a>

            @endif

        </section>

    @endif


    {{-- ============================================================= --}}
    {{-- RECOMMENDED --}}
    {{-- ============================================================= --}}

    @if(
        !$recommendedSection ||
        $recommendedSection->is_active
    )

        @include('partials.recommended', [
            'homepageSection' => $recommendedSection,
            'recommendedProducts' => $recommendedProducts ?? collect(),
        ])

    @endif


    {{-- ============================================================= --}}
    {{-- MEMBERSHIP --}}
    {{-- ============================================================= --}}

    @if(
        !$membershipSection ||
        $membershipSection->is_active
    )

        @include('partials.member-slider', [
            'homepageSection' => $membershipSection,
        ])

    @endif


    {{-- ============================================================= --}}
    {{-- MEMBER POPUP --}}
    {{-- ============================================================= --}}

    @guest

        @if(
            !$popupSection ||
            $popupSection->is_active
        )

            <div
                id="memberPopup"
                class="member-popup"
                aria-hidden="true"
            >

                <div
                    class="member-popup-overlay"
                    onclick="closeMemberPopup()"
                ></div>


                <div
                    class="member-popup-content"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="memberPopupTitle"
                >

                    <button
                        type="button"
                        class="member-popup-close"
                        onclick="closeMemberPopup()"
                        aria-label="Tutup popup"
                    >
                        &times;
                    </button>


                    {{-- IMAGE --}}

                    <div class="member-popup-image">

                        @if(
                            $popupSection &&
                            $popupSection->image
                        )

                            <img
                                src="{{ asset('storage/' . $popupSection->image) }}"
                                alt="IBEX Rainwear Member"
                                loading="lazy"
                            >

                        @else

                            <img
                                src="{{ asset('images/member-popup.jpg') }}"
                                alt="IBEX Rainwear Member"
                                loading="lazy"
                            >

                        @endif

                    </div>


                    {{-- BODY --}}

                    <div class="member-popup-body">

                        <h3 id="memberPopupTitle">

                            {{ $popupSection->title ?? 'Become a member to get exclusive offers' }}

                        </h3>


                        @if(
                            $popupSection &&
                            $popupSection->description
                        )

                            <div class="member-benefits">

                                {!! nl2br(e($popupSection->description)) !!}

                            </div>

                        @else

                            <div class="member-benefits">

                                <p>
                                    Exclusive benefit for all members
                                </p>

                                <p>
                                    Free shipping
                                </p>

                                <p>
                                    News on new collections
                                </p>

                            </div>

                        @endif


                        <a
                            href="{{ $popupSection->button_link ?? route('register') }}"
                            class="member-popup-button"
                            onclick="markMemberPopupAsSeen()"
                        >

                            {{ $popupSection->button_text ?? 'CREATE ACCOUNT' }}

                        </a>

                    </div>

                </div>

            </div>

        @endif

    @endguest


</div>


{{-- ============================================================= --}}
{{-- MEMBER POPUP JAVASCRIPT --}}
{{-- ============================================================= --}}

@guest

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const popup =
            document.getElementById(
                'memberPopup'
            );


        if (!popup) {

            return;

        }


        const popupAlreadySeen =
            localStorage.getItem(
                'ibex_member_popup_seen'
            );


        if (
            popupAlreadySeen === 'true'
        ) {

            return;

        }


        setTimeout(
            function () {

                popup.classList.add(
                    'active'
                );


                popup.setAttribute(
                    'aria-hidden',
                    'false'
                );


                document.body.classList.add(
                    'popup-open'
                );


                localStorage.setItem(
                    'ibex_member_popup_seen',
                    'true'
                );

            },
            500
        );

    }
);


function closeMemberPopup() {

    const popup =
        document.getElementById(
            'memberPopup'
        );


    if (!popup) {

        return;

    }


    popup.classList.remove(
        'active'
    );


    popup.setAttribute(
        'aria-hidden',
        'true'
    );


    document.body.classList.remove(
        'popup-open'
    );

}


function markMemberPopupAsSeen() {

    localStorage.setItem(
        'ibex_member_popup_seen',
        'true'
    );

}

</script>

@endguest

@endsection