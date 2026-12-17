@php
    $memberSlider = \App\Models\MemberSlider::query()
        ->where('is_active', true)
        ->with('images')
        ->latest('id')
        ->first();
@endphp

@if ($memberSlider && $memberSlider->images->count() >= 3)
<section class="ibex-member-slider" aria-label="Member Exclusive Benefits">
    <div class="ibex-member-slider__inner">

        <h2 class="ibex-member-slider__heading">
            ENJOY MEMBER EXCLUSIVE BENEFITS
        </h2>

        <div class="ibex-member-slider__viewport">
            <div class="ibex-member-slider__track">
                @foreach ($memberSlider->images as $image)
                    <div class="ibex-member-slider__slide">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->image) }}"
                            alt="Member Exclusive Benefits {{ $loop->iteration }}"
                            loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                        >
                    </div>
                @endforeach
            </div>

        <div class="ibex-member-slider__dots" aria-label="Navigasi gambar"></div>

        {{-- UPGRADE PREMIUM UNTUK PENGGUNA NON-PREMIUM --}}
@if (
    !auth()->check()
    || (
        !auth()->user()->isPremium()
        && !auth()->user()->isAgen()
    )
)
    <div class="ibex-member-slider__upgrade">
        <p>
            Nikmati keuntungan eksklusif, harga spesial, dan promo khusus
            dengan menjadi member Premium IBEX.
        </p>

        <a
            href="{{ auth()->check() ? route('premium.upgrade') : route('login') }}"
            class="ibex-member-slider__upgrade-btn"
        >
            Upgrade ke Premium
        </a>
    </div>
@endif

    </div>
</section>

<style>
.ibex-member-slider__upgrade {
    text-align: center;
    margin-top: 28px;
}

.ibex-member-slider__upgrade p {
    margin: 0 0 16px;
    color: #555;
    font-size: 14px;
    line-height: 1.7;
}

.ibex-member-slider__upgrade-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 13px 28px;
    background: #d71920;
    color: #fff;
    border: 1px solid #d71920;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: .4px;
    transition: background .2s ease, color .2s ease;
}

.ibex-member-slider__upgrade-btn:hover {
    background: #fff;
    color: #d71920;
}

.ibex-member-slider {
    width: 100%;
    padding: 48px 20px 55px;
    background: #fff;
    box-sizing: border-box;
}

.ibex-member-slider *,
.ibex-member-slider *::before,
.ibex-member-slider *::after {
    box-sizing: border-box;
}

.ibex-member-slider__inner {
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
}

.ibex-member-slider__heading {
    margin: 0 0 28px;
    text-align: center;
    color: #171717;
    font-family: Montserrat, Arial, sans-serif;
    font-size: clamp(20px, 2.2vw, 32px);
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: 1.2px;
}

.ibex-member-slider__viewport {
    position: relative;
    width: 100%;
    overflow: hidden;
    background: #f5f5f5;
    border-radius: 3px;
}

.ibex-member-slider__track {
    display: flex;
    width: 100%;
    transition: transform .55s ease;
    will-change: transform;
}

.ibex-member-slider__slide {
    flex: 0 0 100%;
    width: 100%;
    min-width: 100%;
}

.ibex-member-slider__slide img {
    display: block;
    width: 100%;
    height: auto;
    aspect-ratio: 1920 / 650;
    object-fit: cover;
}

 {
    position: absolute;
    z-index: 2;
    top: 50%;
    transform: translateY(-50%);
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, .92);
    color: #171717;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 2px 12px rgba(0, 0, 0, .12);
    transition: background .2s ease, color .2s ease;
}


.ibex-member-slider__dots {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 9px;
    margin-top: 20px;
}

.ibex-member-slider__dot {
    width: 9px;
    height: 9px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: #d2d2d2;
    cursor: pointer;
    transition: width .2s ease, background .2s ease;
}

.ibex-member-slider__dot.is-active {
    width: 25px;
    border-radius: 8px;
    background: #d71920;
}

@media (max-width: 768px) {
    .ibex-member-slider {
        padding: 32px 12px 38px;
    }

    .ibex-member-slider__slide img {
        aspect-ratio: 4 / 3;
        object-fit: contain;
        background: #f5f5f5;
    }

}

@media (prefers-reduced-motion: reduce) {
    .ibex-member-slider__track {
        transition: none;
    }
}
</style>

<script>
(function () {
    function initMemberSlider() {
        document.querySelectorAll('.ibex-member-slider').forEach(function (root) {
            if (root.dataset.sliderInitialized === 'true') {
                return;
            }

            root.dataset.sliderInitialized = 'true';

            const track = root.querySelector('.ibex-member-slider__track');
            const slides = Array.from(
                root.querySelectorAll('.ibex-member-slider__slide')
            );
            const dotsContainer = root.querySelector(
                '.ibex-member-slider__dots'
            );

            if (!track || slides.length < 2) {
                return;
            }

            let currentIndex = 0;
            let timer = null;
            const interval = 3000;

            // Buat titik navigasi otomatis.
            if (dotsContainer) {
                dotsContainer.innerHTML = '';

                slides.forEach(function (_, index) {
                    const dot = document.createElement('button');

                    dot.type = 'button';
                    dot.className = 'ibex-member-slider__dot';
                    dot.setAttribute(
                        'aria-label',
                        'Gambar ' + (index + 1)
                    );

                    dot.addEventListener('click', function () {
                        showSlide(index);
                        restartTimer();
                    });

                    dotsContainer.appendChild(dot);
                });
            }

            const dots = dotsContainer
                ? Array.from(
                    dotsContainer.querySelectorAll(
                        '.ibex-member-slider__dot'
                    )
                )
                : [];

            function showSlide(index) {
                currentIndex = (index + slides.length) % slides.length;

                track.style.transform =
                    'translate3d(-' + (currentIndex * 100) + '%, 0, 0)';

                dots.forEach(function (dot, dotIndex) {
                    const active = dotIndex === currentIndex;

                    dot.classList.toggle('is-active', active);
                    dot.setAttribute(
                        'aria-current',
                        active ? 'true' : 'false'
                    );
                });
            }

            function stopTimer() {
                if (timer !== null) {
                    window.clearInterval(timer);
                    timer = null;
                }
            }

            function startTimer() {
                stopTimer();

                // Mulai otomatis tanpa perlu interaksi pengguna.
                timer = window.setInterval(function () {
                    showSlide(currentIndex + 1);
                }, interval);
            }

            function restartTimer() {
                startTimer();
            }

            // Tampilkan slide pertama dan langsung aktifkan timer.
            showSlide(0);
            startTimer();

            // Jangan hentikan timer saat kursor berada di atas slider.
            document.addEventListener('visibilitychange', function () {
                if (document.hidden) {
                    stopTimer();
                } else {
                    startTimer();
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initMemberSlider
        );
    } else {
        initMemberSlider();
    }
})();
</script>
@endif