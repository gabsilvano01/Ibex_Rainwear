<section class="membership-section">

    <div class="container">

        {{-- ==================================================
             JUDUL MEMBERSHIP
        ================================================== --}}

        <h2 class="membership-title">
            ENJOY MEMBER EXCLUSIVE BENEFITS
        </h2>


        {{-- ==================================================
             MEMBERSHIP GRID
        ================================================== --}}

        <div class="membership-grid">


            {{-- ==================================================
                 MEMBER CARD 1
            ================================================== --}}

            <div class="membership-card">

                <img
                    src="{{ asset('images/membership/member1.jpg') }}"
                    alt="Member 1"
                    loading="lazy"
                >

            </div>


            {{-- ==================================================
                 MEMBER CARD 2
            ================================================== --}}

            <div class="membership-card">

                <img
                    src="{{ asset('images/membership/member2.jpg') }}"
                    alt="Member 2"
                    loading="lazy"
                >


                {{-- ==================================================
                     USER LOGIN
                ================================================== --}}

                @auth

                    {{-- ==================================================
                         PREMIUM
                         HARUS DICEK SEBELUM MEMBER
                    ================================================== --}}

                    @if(auth()->user()->isPremium())

                        <a
                            href="{{ route('cuci-gudang') }}"
                            class="membership-btn premium-membership-btn"
                        >
                            ⭐ OPEN CUCI GUDANG
                        </a>


                    {{-- ==================================================
                             MITRA
                    ================================================== --}}

                    @elseif(auth()->user()->isAgen())

                        <a
                            href="{{ route('cuci-gudang') }}"
                            class="membership-btn agent-membership-btn"
                        >
                            🤝 OPEN CUCI GUDANG
                        </a>


                    {{-- ==================================================
                         MEMBER BIASA
                    ================================================== --}}

                    @elseif(auth()->user()->isMember())

                        <a
                            href="{{ route('login') }}"
                            class="membership-btn"
                        >
                            UPGRADE TO PREMIUM
                        </a>


                    {{-- ==================================================
                         ROLE TIDAK DIKENAL
                    ================================================== --}}

                    @else

                        <a
                            href="{{ url('/') }}"
                            class="membership-btn"
                        >
                            OPEN HOME
                        </a>

                    @endif


                {{-- ==================================================
                     BELUM LOGIN
                ================================================== --}}

                @else

                    <a
                        href="{{ route('login', ['redirect' => url()->full()]) }}"
                        class="membership-btn"
                    >
                        LOGIN TO CONTINUE
                    </a>

                @endauth

            </div>


            {{-- ==================================================
                 MEMBER CARD 3
            ================================================== --}}

            <div class="membership-card">

                <img
                    src="{{ asset('images/membership/member3.jpg') }}"
                    alt="Member 3"
                    loading="lazy"
                >

            </div>

        </div>

    </div>

</section>