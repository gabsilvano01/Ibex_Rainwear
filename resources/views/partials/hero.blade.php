{{-- ============================================================= --}}
{{-- IBEX HERO BANNER --}}
{{-- DATA DIAMBIL DARI ADMIN BACKEND --}}
{{-- ============================================================= --}}

<section class="hero-banner">

    @if(isset($heroBanners) && $heroBanners->count())

        <div class="hero-banner-slider">

            @foreach($heroBanners as $index => $banner)

                <a
                    href="{{ $banner->link ?: '#' }}"
                    class="hero-banner-link {{ $index === 0 ? 'active' : '' }}"
                    aria-label="{{ $banner->title ?? 'IBEX Rainwear' }}"
                >

                    @if($banner->image)

                        <img
                            src="{{ asset('storage/' . $banner->image) }}"
                            alt="{{ $banner->title ?? 'IBEX Rainwear' }}"
                            class="hero-banner-image"
                            loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                        >

                    @endif

                    @if(
                        $banner->subtitle ||
                        $banner->title ||
                        $banner->description ||
                        $banner->button_text
                    )

                        <div class="hero-banner-content">

                            @if($banner->subtitle)

                                <span class="hero-banner-subtitle">
                                    {{ $banner->subtitle }}
                                </span>

                            @endif


                            @if($banner->title)

                                @php
    $titleWords = preg_split('/\s+/', trim((string) $banner->title));

    $formattedTitle = implode("\n", array_map(
        fn ($words) => implode(' ', $words),
        array_chunk($titleWords, 2)
    ));
@endphp

<h1 class="hero-banner-title">
    {{ $formattedTitle }}
</h1>
                            @endif


                            @if($banner->description)

                                <p class="hero-banner-description">
                                    {{ $banner->description }}
                                </p>

                            @endif


                            @if($banner->button_text)

                                <span class="hero-banner-button">
                                    {{ $banner->button_text }}
                                </span>

                            @endif

                        </div>

                    @endif

                </a>

            @endforeach

        </div>


        {{-- DOT NAVIGATION --}}

        @if($heroBanners->count() > 1)

            <div class="hero-banner-dots">

                @foreach($heroBanners as $index => $banner)

                    <button
                        type="button"
                        class="hero-banner-dot {{ $index === 0 ? 'active' : '' }}"
                        data-slide="{{ $index }}"
                        aria-label="Banner {{ $index + 1 }}"
                    ></button>

                @endforeach

            </div>

        @endif

    @else

        {{-- FALLBACK JIKA BELUM ADA BANNER DARI ADMIN --}}

        <a
            href="{{ route('new') }}"
            class="hero-banner-link active"
            aria-label="IBEX Rainwear"
        >

            <img
                src="{{ asset('images/banner/banner.jpg') }}"
                alt="IBEX Rainwear"
                class="hero-banner-image"
            >

        </a>

    @endif

</section>


{{-- ============================================================= --}}
{{-- HERO BANNER STYLE --}}
{{-- ============================================================= --}}

<style>

.hero-banner {
    position: relative;
    width: 100%;
    overflow: hidden;
    background: #111;
}

.hero-banner-slider {
    position: relative;
    width: 100%;
}

.hero-banner-link {
    position: relative;

    display: none;

    width: 100%;
    height: auto;

    overflow: hidden;

    text-decoration: none;
}

.hero-banner-link.active {
    display: block;
}

.hero-banner-image {
    display: block;

    width: 100%;
    height: auto;

    min-height: 350px;

    object-fit: cover;
    object-position: center center;
}

.hero-banner-content {
    position: absolute;
    left: 7%;
    top: 50%;
    transform: translateY(-50%);

    width: 86%;
    max-width: 650px;

    color: #fff;
    z-index: 5;
    text-align: left;
}

.hero-banner-subtitle {
    display: block;
    margin-bottom: 12px;

    font-size: clamp(10px, 1vw, 12px);
    font-weight: 700;
    letter-spacing: 4px;
    text-transform: uppercase;
}

.hero-banner-title {
    margin: 0 0 15px;

    color: #fff;
    font-size: clamp(24px, 4.2vw, 58px);
    font-weight: 800;
    line-height: 1.05;

    text-transform: uppercase;
    white-space: pre-line;
    overflow-wrap: normal;
    word-break: normal;
}

.hero-banner-description {
    max-width: 500px;
    margin: 0 0 20px;

    color: #fff;
    font-size: clamp(12px, 1.2vw, 15px);
    line-height: 1.6;
}

@media (max-width: 768px) {
    .hero-banner-content {
        left: 6%;
        width: 88%;
        max-width: none;
    }

    .hero-banner-title {
        font-size: clamp(22px, 5vw, 32px);
        line-height: 1.08;
    }

    .hero-banner-subtitle {
        font-size: 10px;
        letter-spacing: 3px;
    }

    .hero-banner-description {
        font-size: 12px;
    }
}

@media (max-width: 380px) {
    .hero-banner-title {
        font-size: 21px;
    }
}
.hero-banner-button {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    min-height: 42px;

    padding: 0 22px;

    background: #fff;
    color: #111;

    border-radius: 24px;

    font-size: 13px;
    font-weight: 700;

    text-transform: uppercase;
}

.hero-banner-dots {
    position: absolute;

    left: 50%;
    bottom: 20px;

    transform: translateX(-50%);

    display: flex;
    align-items: center;

    gap: 8px;

    z-index: 20;
}

.hero-banner-dot {
    width: 8px;
    height: 8px;

    padding: 0;

    border: none;

    border-radius: 50%;

    background: rgba(255,255,255,0.55);

    cursor: pointer;
}

.hero-banner-dot.active {
    width: 24px;

    border-radius: 10px;

    background: #fff;
}

@media (max-width: 768px) {

    .hero-banner-image {
        min-height: 300px;
    }

    .hero-banner-content {
        left: 6%;
        right: 6%;

        max-width: 90%;
    }

    .hero-banner-title {
        font-size: 32px;
    }

    .hero-banner-description {
        font-size: 12px;
    }

}

</style>


{{-- ============================================================= --}}
{{-- HERO SLIDER SCRIPT --}}
{{-- ============================================================= --}}

@if(isset($heroBanners) && $heroBanners->count() > 1)

<script>

document.addEventListener('DOMContentLoaded', function () {

    const slides = document.querySelectorAll('.hero-banner-link');
    const dots = document.querySelectorAll('.hero-banner-dot');

    if (!slides.length) {
        return;
    }

    let currentSlide = 0;
    let slideInterval;


    function showSlide(index) {

        slides.forEach(function (slide, i) {

            slide.classList.toggle(
                'active',
                i === index
            );

        });


        dots.forEach(function (dot, i) {

            dot.classList.toggle(
                'active',
                i === index
            );

        });

        currentSlide = index;
    }


    function nextSlide() {

        let next = currentSlide + 1;

        if (next >= slides.length) {
            next = 0;
        }

        showSlide(next);
    }


    function startSlider() {

        slideInterval = setInterval(
            nextSlide,
            5000
        );

    }


    dots.forEach(function (dot) {

        dot.addEventListener('click', function () {

            const index = parseInt(
                dot.dataset.slide,
                10
            );

            clearInterval(slideInterval);

            showSlide(index);

            startSlider();

        });

    });


    showSlide(0);

    startSlider();

});

</script>

@endif