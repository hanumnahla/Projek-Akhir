@extends('landing.layouts.app')

@section('title', 'Tiket Saya')

@section('content')

    <main>
        <!-- breadcrumb-area -->
        <section id="parallax" class="slider-area breadcrumb-area d-flex align-items-center justify-content-center fix"
            style="background-image:url(img/innerpage_bg_img.jpg);padding-top:120px;">
            <div class="slider-shape ss-one layer" data-depth="0.10"><img src="{{ asset('landing/assets/img/doddle_6.png') }}"
                    alt="shape"></div>
            <div class="slider-shape ss-three layer" data-depth="0.40"><img
                    src="{{ asset('landing/assets/img/doddle_9.png') }}" alt="shape"></div>
            <div class="slider-shape ss-four layer" data-depth="0.60"><img
                    src="{{ asset('landing/assets/img/doddle_7.png') }}" alt="shape"></div>
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2">
                        <div class="breadcrumb-wrap text-center">
                            <div class="breadcrumb-title mb-30">
                                <h2>Tiket Saya</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="pt-120 pb-120">
            <div class="container">

                <div class="section-title text-center mb-60">
                    <span>Riwayat</span>
                    <h2>Tiket dan Status Pendaftaran</h2>
                </div>

                @if (session('sukses'))
                    <div class="alert alert-success text-center mb-30">
                        {{ session('sukses') }}
                    </div>
                @endif

                @if ($tikets->isEmpty())
                    <div class="text-center">
                        <h4>Kamu belum punya tiket.</h4>
                        <p class="mb-30">Temukan event menarik dan daftar sekarang.</p>
                        <a href="{{ url('/events') }}" class="btn">
                            <i class="far fa-calendar-alt"></i> Jelajahi Event
                        </a>
                    </div>
                @else
                    <div style="overflow-x:auto;">
                        <table class="table table-bordered text-center align-middle">
                            <thead>
                                <tr>
                                    <th>Kode Pendaftaran</th>
                                    <th>Event</th>
                                    <th>Tanggal Event</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Kode Tiket</th>
                                    <th>QR Code</th>
                                    <th>Status Tiket</th>
                                    <th>Status Pendaftaran</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($tikets as $t)
                                    <tr>
                                        <td>
                                            <strong>{{ $t->registration_code }}</strong>
                                        </td>

                                        <td>
                                            {{ $t->nama_event ?? '-' }}<br>
                                            <small>{{ $t->lokasi ?? '-' }}</small>
                                        </td>

                                        <td>
                                            {{ $t->tanggal_event ? \Carbon\Carbon::parse($t->tanggal_event)->translatedFormat('d F Y') : '-' }}
                                        </td>

                                        <td>
                                            {{ $t->registered_at ? \Carbon\Carbon::parse($t->registered_at)->translatedFormat('d F Y') : '-' }}
                                        </td>

                                        <td>
                                            {{ $t->ticket_code ?? '-' }}
                                        </td>

                                        <td>
                                            @if ($t->qr_code)
                                                <img src="{{ asset('storage/' . $t->qr_code) }}" alt="QR Code Tiket"
                                                    width="120" height="120" style="object-fit:contain;">
                                            @else
                                                <span class="text-muted">Belum tersedia</span>
                                            @endif
                                        </td>

                                        <td>{{ $t->ticket_status ?? 'Belum diterbitkan' }}</td>

                                        <td>{{ $t->registration_status ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    </main>
    <!-- main-area-end -->
@endsection
