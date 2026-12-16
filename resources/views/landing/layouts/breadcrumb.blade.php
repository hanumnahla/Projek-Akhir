<section id="parallax" class="slider-area breadcrumb-area d-flex align-items-center justify-content-center fix pt-180"
    style="background-image:url({{ asset('landing/assets/img/innerpage_bg_img.jpg') }}); margin-top: -90px; padding-top: 140px;">

    <div class="slider-shape ss-one layer" data-depth="0.10">
        <img src="{{ asset('landing/assets/img/doddle_6.png') }}" alt="shape">
    </div>

    <div class="slider-shape ss-three layer" data-depth="0.40">
        <img src="{{ asset('landing/assets/img/doddle_9.png') }}" alt="shape">
    </div>

    <div class="slider-shape ss-four layer" data-depth="0.60">
        <img src="{{ asset('landing/assets/img/doddle_7.png') }}" alt="shape">
    </div>

    <div class="breadcrumb-wrap text-center">
        <h2
            style="
        color: #ffffff !important;
        font-weight: 900;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
    ">
            {{ $judul ?? 'Halaman' }}
        </h2>
    </div>

</section>
