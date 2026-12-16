@extends('landing.layouts.app')

@section('title', 'Detail Event')

@section('content')

    @include('landing.layouts.breadcrumb', [
        'judul' => 'Detail Event',
    ])
    <!-- main-area -->
    <main>
        <!-- detail event -->
        <section class="shop-banner-area pt-120 pb-90">
            <div class="container">
                <div class="row">

                    <!-- KIRI: DESKRIPSI, TIKET, SYARAT DAN KETENTUAN -->
                    <div class="col-lg-8">
                        <div class="product-desc-area">
                            <div class="bakix-details-tab">
                                <ul class="nav text-center justify-content-start pb-30 mb-50" id="myTab" role="tablist">

                                    <li class="nav-item">
                                        <a class="nav-link active" id="desc-tab" data-toggle="tab" href="#id-desc"
                                            role="tab" aria-selected="true">
                                            Deskripsi
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" id="ticket-tab" data-toggle="tab" href="#id-ticket"
                                            role="tab" aria-selected="false">
                                            Tiket
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" id="terms-tab" data-toggle="tab" href="#id-terms" role="tab"
                                            aria-selected="false">
                                            Syarat dan Ketentuan
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <div class="tab-content" id="myTabContent">

                                <!-- DESKRIPSI EVENT -->
                                <div class="tab-pane fade show active" id="id-desc" role="tabpanel"
                                    aria-labelledby="desc-tab">

                                    <div class="event-text mb-40">
                                        <h3>{{ $event['judul'] }}</h3>

                                        <p class="mt-20">
                                            {!! nl2br(e($event['deskripsi'] ?? 'Belum ada deskripsi event.')) !!}
                                        </p>
                                    </div>
                                </div>

                                <!-- TIKET -->
                                <div class="tab-pane fade" id="id-ticket" role="tabpanel" aria-labelledby="ticket-tab">

                                    <div class="event-text mb-40">
                                        <h3 class="mb-30">
                                            <i class="far fa-ticket-alt"></i>
                                            Tiket Event
                                        </h3>

                                        <div class="card shadow-sm">
                                            <div class="card-header bg-white">
                                                <h5 class="mb-1">Loket Platform</h5>

                                                <p class="text-muted mb-0">
                                                    1 kategori tiket - Harga mulai dari
                                                    {{ $event['harga'] == 0 ? 'Gratis' : 'Rp ' . number_format($event['harga'], 0, ',', '.') }}
                                                </p>
                                            </div>

                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-md-3">
                                                        <h5 class="mb-0">
                                                            {{ $event['harga'] == 0 ? 'Gratis' : 'Rp ' . number_format($event['harga'], 0, ',', '.') }}
                                                        </h5>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <h5 class="mb-1">
                                                            {{ $event['judul'] }}
                                                        </h5>

                                                        <small class="text-muted">
                                                            Penjualan berakhir {{ $event['tanggal'] }}
                                                        </small>
                                                    </div>

                                                    <div class="col-md-3 text-md-right">
                                                        @if ($sisa > 0)
                                                            <span class="badge badge-success">Available</span>
                                                        @else
                                                            <span class="badge badge-danger">Sold Out</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <p class="mt-20">
                                            Sisa kuota tiket: {{ $sisa }}
                                        </p>
                                    </div>
                                </div>

                                <!-- SYARAT DAN KETENTUAN -->
                                <div class="tab-pane fade" id="id-terms" role="tabpanel" aria-labelledby="terms-tab">

                                    <div class="event-text mb-40">
                                        <h3 class="mb-30">
                                            Syarat dan Ketentuan
                                        </h3>

                                        @if (!empty($event['syarat_ketentuan']))
                                            {!! nl2br(e($event['syarat_ketentuan'])) !!}
                                        @else
                                            <p>1. Peserta wajib melakukan pendaftaran melalui halaman event ini.</p>
                                            <p>2. Peserta wajib mengisi data pendaftaran dengan benar.</p>
                                            <p>3. Peserta diharapkan hadir sesuai jadwal yang telah ditentukan.</p>
                                            <p>4. Tiket yang sudah dibeli tidak dapat dialihkan tanpa persetujuan
                                                penyelenggara.</p>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- KANAN: POSTER DAN INFORMASI EVENT -->
                    <div class="col-lg-4">
                        <div class="product-details mb-30">

                            <!-- POSTER -->
                            <div class="product-large-img mb-30">
                                <img src="{{ asset($event['gambar'] ?? 'landing/assets/img/event-default.png') }}"
                                    alt="{{ $event['judul'] }}" class="img-fluid">
                            </div>

                            <!-- HARGA DAN TOMBOL BELI TIKET -->
                            <div class="product-details-title mb-15">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-0" style="line-height: 1.2;">
                                            Harga mulai dari
                                        </p>

                                        <h6 class="mb-0 mt-1" style="line-height: 1.2;">
                                            {{ $event['harga'] == 0 ? 'Gratis' : 'Rp ' . number_format($event['harga'], 0, ',', '.') }}
                                        </h6>
                                    </div>

                                    <a href="{{ url('/beli-tiket/' . $event['id']) }}" class="btn btn-primary btn-sm px-3">
                                        <i class="far fa-ticket-alt"></i>
                                        {{ $event['harga'] == 0 ? 'Daftar Event' : 'Beli Tiket' }}
                                    </a>
                                </div>
                            </div>

                            <!-- INFORMASI EVENT -->
                            <div class="product-details">
                                <div class="product-details-title">
                                    <h5>{{ $event['judul'] }}</h5>
                                </div>

                                <p class="mb-3">
                                    <i class="fal fa-map-marker-alt"></i>
                                    {{ $event['lokasi'] }}
                                </p>

                                <p class="mb-3">
                                    <i class="far fa-calendar-alt"></i>
                                    {{ \Carbon\Carbon::parse($event['tanggal'])->translatedFormat('d M Y') }},
                                    {{ $event['jam'] }} WIB
                                </p>

                                <p class="mb-3">
                                    <i class="far fa-ticket-alt"></i>
                                    {{ $event['kategori'] }}
                                </p>

                                <div class="product-cat mt-30">
                                    <span>Diselenggarakan oleh:</span>
                                    <h5>{{ $event['penyelenggara'] }}</h5>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- EVENT LAINNYA -->
        <section class="product-desc-area pb-80">
            <div class="container">

                <div class="row">
                    <div class="col-12">
                        <h5>Event yang Mungkin Kamu Suka</h5>
                    </div>
                </div>

                <div class="row">
                    @foreach ($lainnya as $e)
                        @include('landing.kartu-event', ['e' => $e])
                    @endforeach
                </div>

            </div>
        </section>

    </main>
    <!-- main-area-end -->
@endsection
