@extends('landing.layouts.app')

@section('title', 'Kontak')

@section('content')

    @include('landing.layouts.breadcrumb', [
        'judul' => 'Kontak',
    ])

    <!-- Area utama -->
    <main>

        <!-- Area formulir kontak -->
        <section id="contact" class="pt-120 pb-120">
            <div class="container">

                <div class="row justify-content-center">
                    <div class="col-xl-8 col-lg-10">
                        <div class="section-title text-center mb-80">
                            <span>Hubungi Kami</span>
                            <h2>Sampaikan Pertanyaan atau Pesan Kamu</h2>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-12">

                        <div class="contact-wrapper">

                            <!-- Notifikasi berhasil -->
                            @if (session('success'))
                                <div class="alert alert-success mb-30">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <!-- Formulir kontak -->
                            <form action="{{ route('contact.store') }}" method="POST" id="contact-form">
                                @csrf

                                <div class="row">

                                    <!-- Nama -->
                                    <div class="col-lg-6 mb-30">
                                        <div class="contact-name c-icon">
                                            <i class="fas fa-user"></i>
                                            <input id="name" name="name" placeholder="Masukkan nama kamu :"
                                                type="text" value="{{ old('name') }}" required>
                                        </div>
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Email -->
                                    <div class="col-lg-6 mb-30">
                                        <div class="contact-email c-icon">
                                            <i class="fas fa-envelope"></i>
                                            <input id="email" name="email" placeholder="Masukkan alamat email :"
                                                type="email" value="{{ old('email') }}" required>
                                        </div>
                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Nomor telepon -->
                                    <div class="col-lg-6 mb-30">
                                        <div class="contact-phone c-icon">
                                            <i class="fas fa-phone"></i>
                                            <input id="phone" name="phone" placeholder="Masukkan nomor telepon :"
                                                type="text" value="{{ old('phone') }}">
                                        </div>
                                        @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Subjek -->
                                    <div class="col-lg-6 mb-30">
                                        <div class="contact-phone c-icon">
                                            <i class="fas fa-sticky-note"></i>
                                            <input id="subject" name="subject" placeholder="Masukkan subjek pesan :"
                                                type="text" value="{{ old('subject') }}" required>
                                        </div>
                                        @error('subject')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Isi pesan -->
                                    <div class="col-lg-12 mb-30">
                                        <div class="contact-message c-icon">
                                            <i class="fas fa-pencil-alt"></i>
                                            <textarea id="message" name="message" cols="30" rows="4" placeholder="Tulis pesan kamu di sini :" required>{{ old('message') }}</textarea>
                                        </div>
                                        @error('message')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Tombol kirim -->
                                    <div class="col-lg-12">
                                        <div class="contact-butoon text-center mt-20">
                                            <button class="btn" type="submit">
                                                Kirim Pesan
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </form>

                        </div>

                    </div>
                </div>

            </div>
        </section>
        <!-- Area formulir kontak selesai -->


        <!-- Area informasi kontak -->
        <div class="contact-area pt-120 pb-90"
            style="background-image:url({{ asset('landing/assets/img/map.png') }}); background-size: cover;">

            <div class="container">
                <div class="row">

                    <!-- Informasi kontak sebelah kiri -->
                    <div class="col-lg-6 col-sm-12">

                        <div class="about-title second-atitle">
                            <span class="wow fadeInUp animated" data-animation="fadeInUp animated" data-delay=".2s">
                                Informasi Kontak
                            </span>
                        </div>

                        <!-- Lokasi -->
                        <div class="feature-box text-left wow fadeInDown animated" data-animation="fadeInDown animated"
                            data-delay=".2s">

                            <div class="icon">
                                <i class="fal fa-map-marker-alt"></i>
                            </div>

                            <div class="content">
                                <h5>Lokasi</h5>
                                <p>
                                    Informasi lokasi penyelenggaraan event dapat dilihat pada halaman detail masing-masing
                                    event.
                                </p>
                            </div>
                        </div>

                        <!-- Informasi tiket -->
                        <div class="feature-box text-left wow fadeInDown animated" data-animation="fadeInDown animated"
                            data-delay=".2s">

                            <div class="icon">
                                <i class="far fa-ticket-alt"></i>
                            </div>

                            <div class="content">
                                <h5>Informasi Tiket</h5>
                                <p>
                                    Temukan informasi harga, kategori tiket,
                                    dan ketersediaan tiket melalui halaman detail event.
                                </p>
                            </div>
                        </div>

                        <!-- Layanan pelanggan -->
                        <div class="feature-box text-left wow fadeInDown animated" data-animation="fadeInDown animated"
                            data-delay=".2s">

                            <div class="icon">
                                <i class="far fa-phone"></i>
                            </div>

                            <div class="content">
                                <h5>Layanan Pelanggan</h5>
                                <p>
                                    Hubungi kami melalui formulir pesan untuk menyampaikan pertanyaan atau kendala.
                                </p>
                            </div>
                        </div>

                        <!-- Informasi event -->
                        <div class="feature-box text-left wow fadeInDown animated" data-animation="fadeInDown animated"
                            data-delay=".2s">

                            <div class="icon">
                                <i class="fal fa-home"></i>
                            </div>

                            <div class="content">
                                <h5>Informasi Event</h5>
                                <p>
                                    Dapatkan informasi mengenai seminar,
                                    workshop, konser, dan berbagai kegiatan menarik lainnya.
                                </p>
                            </div>
                        </div>

                        <!-- Website -->
                        <div class="feature-box text-left wow fadeInDown animated" data-animation="fadeInDown animated"
                            data-delay=".2s">

                            <div class="icon">
                                <i class="fal fa-globe"></i>
                            </div>

                            <div class="content">
                                <h5>Website Eventiva</h5>
                                <p>
                                    Jelajahi berbagai informasi dan temukan event menarik melalui website Eventiva.
                                </p>
                            </div>
                        </div>

                    </div>

                    <!-- Dekorasi sebelah kanan -->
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
        </div>
        <!-- Area informasi kontak selesai -->

    </main>
    <!-- Area utama selesai -->

@endsection
