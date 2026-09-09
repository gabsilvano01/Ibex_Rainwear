<section class="membership-section">

    <div class="container">

        <h2 class="membership-title">
            ENJOY MEMBER EXCLUSIVE BENEFITS
        </h2>

        <div class="membership-grid">

            <div class="membership-card">
                <img
                    src="{{ asset('images/membership/member1.jpg') }}"
                    alt="Member 1">
            </div>

            <div class="membership-card">

                <img
                    src="{{ asset('images/membership/member2.jpg') }}"
                    alt="Member 2">

                @auth
                    @if(auth()->user()->isMember())

                        <a href="{{ route('premium.upgrade') }}"
                           class="membership-btn">
                            UPGRADE TO PREMIUM
                        </a>

                    @elseif(auth()->user()->isPremium())

                        <a href="{{ route('cuci-gudang') }}"
                           class="membership-btn">
                            OPEN CUCI GUDANG
                        </a>

                    @elseif(auth()->user()->isAgen())

                        <a href="{{ route('cuci-gudang') }}"
                           class="membership-btn">
                            OPEN CUCI GUDANG
                        </a>

                    @endif

                @else

                    <a href="{{ route('login', ['redirect' => url()->full()]) }}"
                       class="membership-btn">
                        LOGIN TO CONTINUE
                    </a>

                @endauth

            </div>

            <div class="membership-card">
                <img
                    src="{{ asset('images/membership/member3.jpg') }}"
                    alt="Member 3">
            </div>

        </div>

    </div>

</section>