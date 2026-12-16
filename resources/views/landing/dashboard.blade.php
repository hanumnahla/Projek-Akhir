
@extends('landing.layouts.app')

@section('title', 'Dashboard Landing')

@section('content')

    <!-- main-area -->
    <main>

        <!-- HERO -->
        <section id="parallax"
            class="slider-area slider-bg second-slider-bg d-flex align-items-center justify-content-center fix bg-header">

            <div class="slider-shape ss-one layer" data-depth="0.10">
                <img src="{{ asset('landing/assets/img/shape/slider_shape01.png') }}" alt="shape">
            </div>

            <div class="slider-shape ss-two layer" data-depth="0.30">
                <img src="{{ asset('landing/assets/img/shape/slider_shape02.png') }}" alt="shape">
            </div>

            <div class="slider-shape ss-three layer" data-depth="0.40">
                <img src="{{ asset('landing/assets/img/shape/slider_shape03.png') }}" alt="shape">
            </div>

            <div class="slider-shape ss-four layer" data-depth="0.60">
                <img src="{{ asset('landing/assets/img/shape/slider_shape04.png') }}" alt="shape">
            </div>

            <div class="slider-shape ss-five layer" data-depth="0.20">
                <img src="{{ asset('landing/assets/img/shape/slider_shape05.png') }}" alt="shape">
            </div>

            <div class="slider-shape ss-six layer" data-depth="0.15">
                <img src="{{ asset('landing/assets/img/shape/slider_shape06.png') }}" alt="shape">
            </div>

            <div class="slider-shape ss-eight layer" data-depth="0.50">
                <img src="{{ asset('landing/assets/img/icon.png') }}" alt="shape">
            </div>

            <div class="slider-active">
                <div class="single-slider">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="slider-content second-slider-content">

                                    <ul class="gaya-31">
                                        <li><i class="fas fa-calendar-alt"></i> Temukan Event Favoritmu</li>
                                        <li><i class="fas fa-ticket-alt"></i> Tiket Digital dengan QR Code</li>
                                    </ul>

                                    <h2 class="gaya-31">
                                        <span class="title-white">Temukan Event</span>
                                        <span>Menarik di Sekitarmu</span>
                                    </h2>

                                    <p class="mt-20">
                                        Seminar, workshop, kompetisi, hingga hiburan. Cari event favoritmu,
                                        daftar dengan mudah, dan simpan tiketmu secara online.
                                    </p>

                                    <a href="{{ url('/events') }}" class="btn mt-30">
                                        <i class="far fa-calendar-alt"></i> Jelajahi Event
                                    </a>

                                    <a href="{{ url('/register') }}" class="btn mt-30">
                                        <i class="far fa-user"></i> Daftar Sekarang
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- BLOK EVENT -->
        @foreach ($blokEvent as [$id, $label, $judul, $daftar, $link])

            @if (count($daftar))
                <section id="{{ $id }}" class="shop-area pt-60 pb-30 p-relative">
                    <div class="container">

                        <div class="row">
                            <div class="col-xl-8 col-lg-8 col-md-8 col-7">
                                <div class="section-title mb-60">
                                    <span>{{ $label }}</span>
                                    <h4>{{ $judul }}</h4>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-4 col-md-4 col-5 text-right">
                                <a href="{{ url($link) }}" class="btn">Lihat Semua</a>
                            </div>
                        </div>

                        <div class="row">
                            @foreach ($daftar as $e)
                                @include('landing.kartu-event', ['e' => $e])
                            @endforeach
                        </div>

                    </div>
                </section>
            @endif


            <!-- KATEGORI EVENT -->
            @if ($id === 'gratis')
                <section id="kategori-event" class="shop-area pt-60 pb-30">
                    <div class="container">

                        <div class="row">
                            <div class="col-12">
                                <div class="section-title mb-60">
                                </div>
                            </div>
                        </div>

                        <div class="row flex-nowrap overflow-auto text-center">

                            @foreach ($kategori as $kat)
                                <a href="{{ url('/events') }}?kategori={{ urlencode($kat['judul']) }}"
                                    class="col-2 flex-shrink-0 text-center text-dark text-decoration-none">

                                    <img src="{{ asset('storage/categories/' . $kat['img']) }}"
                                        alt="{{ $kat['judul'] }}"
                                        width="62"
                                        height="62"
                                        class="rounded">

                                    <h6 class="mt-2">{{ $kat['judul'] }}</h6>

                                </a>
                            @endforeach

                        </div>

                    </div>
                </section>
            @endif

        @endforeach


        <!-- COUNTER AREA / KEUNGGULAN -->
        <section id="keunggulan" class="contact-area pt-120 pb-90 mt-60"
            style="background-image: url('{{ asset('landing/assets/img/map.png') }}'); background-size: cover;">

            <div class="container">
                <div class="row">

                    <div class="col-lg-6 col-sm-12">

                        <div class="about-title second-atitle">
                            <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                Keunggulan
                            </span>

                            <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                Mengapa Memilih Harkit.id?
                            </h2>
                        </div>

                        <div class="feature-box text-left wow fadeInDown animated"
                            data-animation="fadeInDown animated" data-delay=".2s">

                            <div class="icon">
                                <i class="far fa-ticket-alt"></i>
                            </div>

                            <div class="content">
                                <h5>Pendaftaran Event Mudah</h5>
                                <p>Daftar hanya dalam beberapa langkah, tanpa antri.</p>
                            </div>
                        </div>


                        <div class="feature-box text-left wow fadeInDown animated"
                            data-animation="fadeInDown animated" data-delay=".3s">

                            <div class="icon">
                                <i class="fal fa-map-marker-alt"></i>
                            </div>

                            <div class="content">
                                <h5>Informasi Event Lengkap</h5>
                                <p>Tanggal, lokasi, harga, dan detail acara dalam satu halaman.</p>
                            </div>
                        </div>


                        <div class="feature-box text-left wow fadeInDown animated"
                            data-animation="fadeInDown animated" data-delay=".4s">

                            <div class="icon">
                                <i class="fal fa-globe"></i>
                            </div>

                            <div class="content">
                                <h5>Tiket Digital</h5>
                                <p>Tiket dengan kode QR tersimpan di akunmu dan siap untuk check-in.</p>
                            </div>
                        </div>


                        <div class="feature-box text-left wow fadeInDown animated"
                            data-animation="fadeInDown animated" data-delay=".5s">

                            <div class="icon">
                                <i class="fal fa-home"></i>
                            </div>

                            <div class="content">
                                <h5>Riwayat Pendaftaran Tersimpan</h5>
                                <p>Pantau status pendaftaran dan semua event yang pernah kamu ikuti.</p>
                            </div>
                        </div>

                    </div>


                    <div class="col-lg-6 col-sm-12">
                        <div class="contact-circal">
                            <div class="in-circal1 item-zoom-inout"></div>
                            <div class="in-circal2 item-zoom-inout"></div>
                            <div class="in-circal3 item-zoom-inout"></div>
                            <div class="in-circal4 item-zoom-inout"></div>
                            <div class="in-circal5 item-zoom-inout"></div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- counter-area-end -->


        <!-- CTA -->
        <section class="pt-120 pb-120">
            <div class="container">
                <div class="section-title text-center">
                    <span>Mulai Sekarang</span>

                    <h2>Temukan Acara Serumu dan Daftar Hari Ini</h2>

                    <p class="mb-30">
                        Buat akun, daftar event, dan dapatkan tiketmu secara online.
                    </p>

                    <a href="{{ url('/events') }}" class="btn">
                        <i class="far fa-calendar-alt"></i> Jelajahi Event
                    </a>

                    <a href="{{ url('/register') }}" class="btn">
                        <i class="far fa-user"></i> Daftar Sekarang
                    </a>
                </div>
            </div>
        </section>

    </main>
    <!-- main-area-end -->

@endsection
