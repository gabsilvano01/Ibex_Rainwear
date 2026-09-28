@extends('layouts.app')

@section('title', 'IBEX Rainwear')

@section('content')

<div class="ibex-home-page">

    {{-- =========================================================
         TOP VIDEO BANNER
    ========================================================== --}}

    <section class="top-video-banner">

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

    </section>


    {{-- =========================================================
         MAIN HERO BANNER
    ========================================================== --}}

    @include('partials.hero')


    {{-- =========================================================
         NEW ARRIVALS
         DATA DARI config/new_arrivals.php
    ========================================================== --}}

    @include('partials.new-arrival')


    {{-- =========================================================
         SECOND HOME BANNER
    ========================================================== --}}

    <section class="home-banner">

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

    </section>


    {{-- =========================================================
         RECOMMENDED PRODUCTS
    ========================================================== --}}

    @include('partials.recommended')


    {{-- =========================================================
         MEMBERSHIP
    ========================================================== --}}

    @include('partials.membership')


    {{-- =========================================================
         MEMBER POPUP
         HANYA UNTUK USER YANG BELUM LOGIN
    ========================================================== --}}

    @guest

        <div
            id="memberPopup"
            class="member-popup"
            aria-hidden="true"
        >

            {{-- =================================================
                 POPUP OVERLAY
            ================================================== --}}

            <div
                class="member-popup-overlay"
                onclick="closeMemberPopup()"
            ></div>


            {{-- =================================================
                 POPUP CONTENT
            ================================================== --}}

            <div
                class="member-popup-content"
                role="dialog"
                aria-modal="true"
                aria-labelledby="memberPopupTitle"
            >

                {{-- CLOSE BUTTON --}}

                <button
                    type="button"
                    class="member-popup-close"
                    onclick="closeMemberPopup()"
                    aria-label="Tutup popup"
                >
                    &times;
                </button>


                {{-- =================================================
                     POPUP IMAGE
                ================================================== --}}

                <div class="member-popup-image">

                    <img
                        src="{{ asset('images/member-popup.jpg') }}"
                        alt="IBEX Rainwear Member"
                        loading="lazy"
                    >

                </div>


                {{-- =================================================
                     POPUP BODY
                ================================================== --}}

                <div class="member-popup-body">

                    <h3 id="memberPopupTitle">
                        Become a member to get exclusive offers
                    </h3>


                    {{-- MEMBER BENEFITS --}}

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


                    {{-- CREATE ACCOUNT --}}

                    <a
                        href="{{ route('register') }}"
                        class="member-popup-button"
                        onclick="markMemberPopupAsSeen()"
                    >
                        CREATE ACCOUNT
                    </a>

                </div>

            </div>

        </div>

    @endguest

</div>


{{-- =========================================================
     MEMBER POPUP SCRIPT
========================================================= --}}

@guest

<script>
document.addEventListener('DOMContentLoaded', function () {

    const popup = document.getElementById('memberPopup');

    if (!popup) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | CEK APAKAH POPUP SUDAH PERNAH DILIHAT
    |--------------------------------------------------------------------------
    */

    const popupAlreadySeen = localStorage.getItem(
        'ibex_member_popup_seen'
    );


    if (popupAlreadySeen === 'true') {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN POPUP
    |--------------------------------------------------------------------------
    */

    setTimeout(function () {

        popup.classList.add('active');

        popup.setAttribute(
            'aria-hidden',
            'false'
        );

        document.body.classList.add(
            'popup-open'
        );


        /*
        | Simpan status popup
        */

        localStorage.setItem(
            'ibex_member_popup_seen',
            'true'
        );

    }, 500);

});


/*
|--------------------------------------------------------------------------
| TUTUP POPUP
|--------------------------------------------------------------------------
*/

function closeMemberPopup() {

    const popup = document.getElementById(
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


/*
|--------------------------------------------------------------------------
| SIMPAN STATUS POPUP
|--------------------------------------------------------------------------
*/

function markMemberPopupAsSeen() {

    localStorage.setItem(
        'ibex_member_popup_seen',
        'true'
    );

}
</script>

@endguest

@endsection