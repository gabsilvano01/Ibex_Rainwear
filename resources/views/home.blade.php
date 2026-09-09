@extends('layouts.app')

@section('content')


{{-- ==================================================
     TOP VIDEO BANNER
================================================== --}}

<section class="top-video-banner">

    <video
        class="top-video"
        autoplay
        muted
        loop
        playsinline
        preload="auto"
    >

        <source
            src="{{ asset('videos/banner.mp4') }}"
            type="video/mp4"
        >

        Browser kamu tidak mendukung video.

    </video>

</section>



{{-- ==================================================
     BANNER UTAMA
================================================== --}}

@include('partials.hero')



{{-- ==================================================
     NEW ARRIVALS
================================================== --}}

@include('partials.new-arrival')



{{-- ==================================================
     BANNER 2
================================================== --}}

<section class="home-banner">

    <a
        href="{{ url('/shop') }}"
        class="home-banner-link"
    >

        <img
            src="{{ asset('images/banner/banner2.jpg') }}"
            alt="IBEX Rainwear"
            class="home-banner-image"
        >

    </a>

</section>



{{-- ==================================================
     RECOMMENDED PRODUCT
================================================== --}}

@include('partials.recommended')



{{-- ==================================================
     MEMBERSHIP
================================================== --}}

@include('partials.membership')



{{-- ==================================================
     MEMBER POPUP
     HANYA UNTUK USER YANG BELUM LOGIN
================================================== --}}

@guest

<div
    id="memberPopup"
    class="member-popup"
    aria-hidden="true"
>


    {{-- ==================================================
         POPUP OVERLAY
    ================================================== --}}

    <div
        class="member-popup-overlay"
        onclick="closeMemberPopup()"
    ></div>



    {{-- ==================================================
         POPUP CONTENT
    ================================================== --}}

    <div
        class="member-popup-content"
        role="dialog"
        aria-modal="true"
        aria-labelledby="memberPopupTitle"
    >


        {{-- ==================================================
             CLOSE BUTTON
        ================================================== --}}

        <button
            type="button"
            class="member-popup-close"
            onclick="closeMemberPopup()"
            aria-label="Close popup"
        >
            &times;
        </button>



        {{-- ==================================================
             POPUP IMAGE
        ================================================== --}}

        <div class="member-popup-image">

            <img
                src="{{ asset('images/member-popup.jpg') }}"
                alt="Become a Member"
            >

        </div>



        {{-- ==================================================
             POPUP BODY
        ================================================== --}}

        <div class="member-popup-body">


            <h3 id="memberPopupTitle">
                Become a member to get exclusive offers
            </h3>



            {{-- ==================================================
                 MEMBER BENEFITS
            ================================================== --}}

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



            {{-- ==================================================
                 CREATE ACCOUNT
            ================================================== --}}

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



{{-- ==================================================
     MEMBER POPUP SCRIPT
================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const popup = document.getElementById('memberPopup');

    /*
    |--------------------------------------------------------------------------
    | Jika popup tidak ditemukan
    |--------------------------------------------------------------------------
    */

    if (!popup) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | Cek apakah popup sudah pernah dilihat
    |--------------------------------------------------------------------------
    */

    const popupAlreadySeen =
        localStorage.getItem('ibex_member_popup_seen');


    /*
    |--------------------------------------------------------------------------
    | Jika sudah pernah dilihat
    | Jangan tampilkan lagi
    |--------------------------------------------------------------------------
    */

    if (popupAlreadySeen === 'true') {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | Tampilkan popup setelah 500ms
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
        |--------------------------------------------------------------------------
        | Tandai popup sudah pernah ditampilkan
        |--------------------------------------------------------------------------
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

    const popup =
        document.getElementById('memberPopup');


    if (!popup) {
        return;
    }


    popup.classList.remove('active');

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
| CREATE ACCOUNT
|--------------------------------------------------------------------------
|
| Tandai popup sudah pernah dilihat sebelum
| user masuk ke halaman register.
|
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