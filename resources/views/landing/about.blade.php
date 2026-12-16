@extends('landing.layouts.app')

@section('title', 'About')

@section('content')

    @include('landing.layouts.breadcrumb', [
        'judul' => 'Tentang Kami',
    ])

    <!-- main-area -->
    <main>
        <!-- 2. SIAPA KAMI -->
        <section id="about" class="about-area about-p pt-120 pb-50 p-relative">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="about-content s-about-content pl-30">
                            <div class="about-title second-atitle">
                                <div class="text-outline">
                                    <span>About</span>
                                </div>

                                <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                    Siapa Kami?
                                </span>

                                <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                    Kenalan dengan Harkit.id
                                </h2>

                                <h5 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                    Satu ruang untuk menemukan berbagai pengalaman dan kegiatan menarik.
                                </h5>
                            </div>

                            <p>
                                Harkit.id merupakan platform manajemen event yang hadir untuk
                                memudahkan masyarakat dalam menemukan dan mengikuti berbagai
                                kegiatan menarik. Mulai dari seminar, workshop, pelatihan,
                                hingga kegiatan komunitas, semuanya dapat ditemukan dalam
                                satu platform.
                            </p>

                            <p>
                                Kami percaya bahwa setiap event memiliki kesempatan untuk
                                menghadirkan pengalaman baru, menambah wawasan, serta
                                mempertemukan orang-orang dengan minat yang sama.
                                Melalui Harkit.id, proses menemukan informasi hingga
                                melakukan pemesanan tiket menjadi lebih mudah dan praktis.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-6 pt-60">
                        <div class="feature-box text-left wow fadeInDown animated" data-animation="fadeInDown animated"
                            data-delay=".2s">
                            <div class="icon color1">
                                <i class="fal fa-calendar-alt"></i>
                            </div>
                            <div class="content">
                                <h5>Temukan Berbagai Event</h5>
                                <p>Jelajahi berbagai kegiatan menarik sesuai minat dan kebutuhanmu.</p>
                            </div>
                        </div>

                        <div class="feature-box text-left wow fadeInDown animated" data-animation="fadeInDown animated"
                            data-delay=".2s">
                            <div class="icon color2">
                                <i class="far fa-ticket-alt"></i>
                            </div>
                            <div class="content">
                                <h5>Pemesanan Lebih Mudah</h5>
                                <p>Temukan informasi tiket dan lakukan pemesanan secara praktis.</p>
                            </div>
                        </div>

                        <div class="feature-box text-left wow fadeInDown animated" data-animation="fadeInDown animated"
                            data-delay=".2s">
                            <div class="icon color3">
                                <i class="far fa-credit-card"></i>
                            </div>
                            <div class="content">
                                <h5>Informasi Terpusat</h5>
                                <p>Dapatkan informasi event dalam satu platform tanpa harus mencarinya di berbagai tempat.
                                </p>
                            </div>
                        </div>

                        <div class="feature-box text-left wow fadeInDown animated" data-animation="fadeInDown animated"
                            data-delay=".2s">
                            <div class="icon color4">
                                <i class="far fa-users"></i>
                            </div>
                            <div class="content">
                                <h5>Pengalaman Baru</h5>
                                <p>Perluas wawasan dan kesempatan bertemu orang-orang baru melalui event.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- SIAPA KAMI END -->

        <!-- 3. VISI DAN MISI -->
        <section class="sponsors services-bg fix">
            <div class="container">
                <div class="row wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                    <div class="col-12">
                        <div class="s-video-wrap"
                            style="background-image:url('{{ asset('landing/assets/img/visi.jpg') }}')">
                            <div class="s-video-content mb-80">
                                <h2>Visi & Misi Harkit.id</h2>
                                <p>
                                    Menjadi platform pilihan untuk menemukan dan mengikuti
                                    berbagai kegiatan yang inspiratif dan bermanfaat.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="feature-box text-left wow fadeInDown animated" data-animation="fadeInDown animated"
                            data-delay=".2s">
                            <div class="icon color1">
                                <i class="fal fa-eye"></i>
                            </div>
                            <div class="content">
                                <h5>Visi Kami</h5>
                                <p>
                                    Menjadi platform manajemen event yang memudahkan masyarakat
                                    dalam menemukan berbagai kegiatan serta menciptakan
                                    pengalaman yang berkesan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="feature-box text-left wow fadeInDown animated" data-animation="fadeInDown animated"
                            data-delay=".2s">
                            <div class="icon color2">
                                <i class="fal fa-bullseye"></i>
                            </div>
                            <div class="content">
                                <h5>Misi Kami</h5>
                                <p>
                                    Menyediakan informasi event yang mudah diakses,
                                    mempermudah proses pemesanan tiket, serta memberikan
                                    pengalaman penggunaan platform yang nyaman dan praktis.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- VISI DAN MISI END -->

        <!-- 4. KEUNGGULAN EVENTSPACE -->
        <section id="team" class="team-area p-relative pt-120 pb-120 fix">
            <div class="section-t team-t paroller" data-paroller-factor="0.15" data-paroller-factor-lg="0.15"
                data-paroller-factor-md="0.15" data-paroller-factor-sm="0.15" data-paroller-type="foreground"
                data-paroller-direction="horizontal">
                <h2>Features</h2>
            </div>

            <div class="circal1 item-zoom-inout"></div>
            <div class="circal2 item-zoom-inout"></div>
            <div class="circal3 item-zoom-inout"></div>
            <div class="circal4 item-zoom-inout"></div>

            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-8">
                        <div class="section-title text-center mb-80">
                            <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                Why Harkit.id?
                            </span>
                            <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".4s">
                                Keunggulan Harkit.id
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-3 col-md-6 wow fadeInDown animated" data-animation="fadeInUp animated"
                        data-delay=".2s">
                        <div class="single-team text-center pt-50 pb-50 mb-30">
                            <div class="team-thumb">
                                <img src="{{ asset('landing/assets/img/informasi.jpg') }}" alt="Informasi Event">
                            </div>
                            <div class="team-info">
                                <h5>Informasi Lengkap</h5>
                                <p>Detail Event</p>
                                <strong>Lebih Informatif</strong>
                                <span>Informasi jadwal, lokasi, dan detail kegiatan tersedia dengan jelas.</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 wow fadeInDown animated" data-animation="fadeInUp animated"
                        data-delay=".3s">
                        <div class="single-team text-center pt-50 pb-50 mb-30">
                            <div class="team-thumb">
                                <img src="{{ asset('landing/assets/img/tiket.png') }}" alt="Pemesanan Tiket">
                            </div>
                            <div class="team-info">
                                <h5>Pesan Tiket Mudah</h5>
                                <p>Pemesanan Online</p>
                                <strong>Lebih Praktis</strong>
                                <span>Proses pemesanan tiket dapat dilakukan dengan lebih mudah.</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 wow fadeInDown animated" data-animation="fadeInUp animated"
                        data-delay=".4s">
                        <div class="single-team text-center pt-30 pb-30 mb-30">
                            <div class="team-thumb">
                                <img src="{{ asset('landing/assets/img/kategori.jpg') }}" alt="Pilihan Event">
                            </div>
                            <div class="team-info">
                                <h5>Banyak Pilihan</h5>
                                <p>Beragam Kategori</p>
                                <strong>Sesuai Minat</strong>
                                <span>Berbagai jenis event dapat ditemukan sesuai kebutuhan pengguna.</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 wow fadeInDown animated" data-animation="fadeInUp animated"
                        data-delay=".5s">
                        <div class="single-team text-center pt-50 pb-50 mb-30">
                            <div class="team-thumb">
                                <img src="{{ asset('landing/assets/img/platform.jpg') }}" alt="Akses Event">
                            </div>
                            <div class="team-info">
                                <h5>Akses Fleksibel</h5>
                                <p>Platform Online</p>
                                <strong>Kapan Saja</strong>
                                <span>Jelajahi informasi kegiatan melalui satu platform secara online.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- KEUNGGULAN EVENTSPACE END -->

        <!-- 5. CALL TO ACTION -->
        <div class="counter-area pt-120 pb-120"
            style="background-image:url('{{ asset('landing/assets/img/counter_bg.jpg') }}');background-size: cover;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <div class="about-title second-atitle">
                            <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                Let's Explore!
                            </span>

                            <h2 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                Siap Menemukan Event Favoritmu?
                            </h2>

                            <h5 class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                Jangan lewatkan kesempatan untuk mendapatkan pengalaman baru.
                                Temukan berbagai event menarik dan jadilah bagian di dalamnya!
                            </h5>
                        </div>

                        <a href="{{ route('events.index') }}" class="btn mt-30">
                            Jelajahi Event
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- CALL TO ACTION END -->

    </main>
    <!-- main-area-end -->

@endsection
