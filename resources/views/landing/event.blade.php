@extends('landing.layouts.app')

@section('title', 'Events')

@section('content')

    @include('landing.layouts.breadcrumb', [
        'judul' => 'Events',
    ])

    <main>

        <!-- pencarian + kategori ikon -->
        <section class="pt-70 pb-30" style="background:#ffffff;border-bottom:1px solid #f1f5f9;">
            <div class="container">

                <!-- Search Bar Minimalis dengan Ikon di Kanan -->
                <form action="{{ url('/events') }}" method="GET">
                    @foreach (['kategori' => $kategori, 'jenis' => $jenis, 'kota' => $kota, 'urut' => $urut] as $nama => $nilai)
                        @if ($nilai !== '')
                            <input type="hidden" name="{{ $nama }}" value="{{ $nilai }}">
                        @endif
                    @endforeach

                    <div class="aesthetic-search-box">
                        <input name="q" type="text" placeholder="Cari event, seminar, konser, atau workshop..."
                            value="{{ request('q') }}">
                        <button class="aesthetic-search-btn" type="submit" aria-label="Cari">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </button>
                    </div>
                </form>

              
                <!-- Baris Kategori Visual Estetik -->
                <div class="cat-visual-strip">
                    @foreach ($daftarKategori as $item)
                        @php
                            $isAktif = $kategori === $item['kode'];
                            $targetUrl = $link(['kategori' => $item['kode'] === '' ? null : $item['kode']]);
                        @endphp

                        <a href="{{ $targetUrl }}" class="cat-visual-item {{ $isAktif ? 'active' : '' }}">
                            <div class="cat-icon-tile" style="background: {{ $item['bg'] }};">
                                @if (!empty($item['img']))
                                    <img src="{{ asset('storage/' . $item['img']) }}"
                                        alt="{{ $item['label'] }}"
                                        onerror="this.style.display='none';this.nextElementSibling.style.display='inline-block';">
                                @endif

                                <i class="{{ $item['ikon'] }}"
                                    style="{{ !empty($item['img']) ? 'display:none;' : '' }}"></i>
                            </div>

                            <span class="cat-visual-label">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- hasil & filter sekunder -->
        <section class="shop-area pt-50 pb-120 p-relative">
            <div class="container">

                <div class="d-flex flex-wrap align-items-center justify-content-between mb-40" style="gap:16px;">
                    <!-- Filter Jenis Event (Pill Ringkas) -->
                    <div class="jenis-filter-bar">
                        <span class="mr-2 font-weight-bold" style="font-size:13px;color:#64748b;">Filter:</span>
                        <a href="{{ $link(['jenis' => null]) }}"
                            class="jenis-pill {{ $jenis === '' ? 'active' : '' }}">Semua</a>
                        @foreach ($daftarJenis as $kode => $nama)
                            <a href="{{ $link(['jenis' => $kode]) }}"
                                class="jenis-pill {{ $jenis === $kode ? 'active' : '' }}">{{ $nama }}</a>
                        @endforeach
                    </div>

                    <!-- Dropdown Lokasi & Urutan -->
                    <div class="d-flex align-items-center" style="gap:10px;">
                        <select class="clean-select" aria-label="Lokasi" onchange="window.location=this.value">
                            <option value="{{ $link(['kota' => null]) }}">Semua Lokasi</option>
                            @foreach ($daftarKota as $k)
                                <option value="{{ $link(['kota' => $k]) }}" {{ $kota === $k ? 'selected' : '' }}>
                                    {{ $k }}</option>
                            @endforeach
                        </select>
                        <select class="clean-select" aria-label="Urutkan" onchange="window.location=this.value">
                            @foreach ($daftarUrut as $kode => $nama)
                                <option value="{{ $link(['urut' => $kode]) }}" {{ $urut === $kode ? 'selected' : '' }}>
                                    {{ $nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <p class="mb-25" style="font-size:14px;color:#64748b;">
                    Menampilkan <strong>{{ count($hasil) }}</strong> event
                    @if ($kategori !== '')
                        dalam kategori <strong>{{ $kategori }}</strong>
                    @endif
                </p>

                <div class="row">
                    @forelse ($hasil as $e)
                        @include('landing.kartu-event', ['e' => $e])
                    @empty
                        <div class="col-lg-12 text-center pt-60 pb-60">
                            <h4>Event tidak ditemukan</h4>
                            <p class="mb-30">Coba ubah kata kunci atau filter pencarianmu.</p>
                            <a href="{{ url('/events') }}" class="btn">Reset Filter</a>
                        </div>
                    @endforelse
                </div>

            </div>
        </section>
    </main>
    <!-- main-area-end -->


@endsection
