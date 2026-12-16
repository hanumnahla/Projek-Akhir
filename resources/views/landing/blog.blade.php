@extends('landing.layouts.app')

@section('title', 'Blog')

@section('content')

    @include('landing.layouts.breadcrumb', [
        'judul' => 'Blog',
    ])

    <main>
        <!-- inner-blog -->
        <section class="inner-blog pt-120 pb-140">
            <div class="container">
                <div class="row">

                    <!-- Kolom artikel -->
                    <div class="col-lg-8">

                        @if ($artikelUnggulan)

                            <!-- Artikel unggulan -->
                            <div class="bsingle__post mb-50 wow fadeInUp animated" data-animation="fadeInUp animated"
                                data-delay=".2s">

                                <div class="bsingle__post-thumb">
                                    <img src="{{ $artikelUnggulan['gambar'] }}" alt="{{ $artikelUnggulan['judul'] }}">
                                </div>

                                <div class="bsingle__content">
                                    <div class="meta-info">
                                        <ul>
                                            <li>
                                                <a href="#">
                                                    <i class="far fa-user"></i>
                                                    {{ $artikelUnggulan['penulis'] }}
                                                </a>
                                            </li>
                                            <li>
                                                <i class="far fa-calendar-alt"></i>
                                                {{ $artikelUnggulan['tanggal'] }}
                                            </li>
                                            <li>
                                                <i class="far fa-clock"></i>
                                                {{ $artikelUnggulan['durasi'] }}
                                            </li>
                                        </ul>
                                    </div>

                                    <span>{{ $artikelUnggulan['kategori'] }}</span>

                                    <h2>
                                        <a href="{{ route('blog.detail', $artikelUnggulan['slug']) }}">
                                            {{ $artikelUnggulan['judul'] }}
                                        </a>
                                    </h2>

                                    <p>{{ $artikelUnggulan['deskripsi'] }}</p>

                                    <div class="blog__btn">
                                        <a href="{{ route('blog.detail', $artikelUnggulan['slug']) }}" class="btn">
                                            Baca Selengkapnya
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Artikel terbaru -->
                            @foreach ($artikelTerbaru as $item)
                                <div class="bsingle__post mb-50 wow fadeInUp animated" data-animation="fadeInUp animated"
                                    data-delay=".2s">

                                    <div class="bsingle__post-thumb">
                                        <img src="{{ $item['gambar'] }}" alt="{{ $item['judul'] }}">
                                    </div>

                                    <div class="bsingle__content">
                                        <div class="meta-info">
                                            <ul>
                                                <li>
                                                    <a href="#">
                                                        <i class="far fa-user"></i>
                                                        {{ $item['penulis'] }}
                                                    </a>
                                                </li>
                                                <li>
                                                    <i class="far fa-calendar-alt"></i>
                                                    {{ $item['tanggal'] }}
                                                </li>
                                                <li>
                                                    <i class="far fa-clock"></i>
                                                    {{ $item['durasi'] }}
                                                </li>
                                            </ul>
                                        </div>

                                        <span>{{ $item['kategori'] }}</span>

                                        <h2>
                                            <a href="{{ route('blog.detail', $item['slug']) }}">
                                                {{ $item['judul'] }}
                                            </a>
                                        </h2>

                                        <p>{{ $item['deskripsi'] }}</p>

                                        <div class="blog__btn">
                                            <a href="{{ route('blog.detail', $item['slug']) }}" class="btn">
                                                Baca Selengkapnya
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="bsingle__content">
                                <h3>Belum Ada Artikel</h3>
                                <p>Artikel terbaru akan ditampilkan di halaman ini.</p>
                            </div>
                        @endif

                        <!-- Pagination -->
                        <div class="pagination-wrap mb-50">
                            {{ $artikelPaginator->links() }}
                        </div>

                    </div>
                    <!-- Sidebar -->
                    <div class="col-lg-4">
                        <aside>

                            <!-- Pencarian -->
                            <div class="widget mb-40">
                                <div class="widget-title text-center">
                                    <h4>Cari Artikel</h4>
                                </div>

                                <div class="slidebar__form">
                                    <form action="{{ route('blog.index') }}" method="GET">
                                        <input type="text" name="search" value="{{ request('search') }}"
                                            placeholder="Cari artikel...">

                                        <button type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Kategori -->
                            <div class="widget mb-40">
                                <div class="widget-title text-center">
                                    <h4>Kategori Artikel</h4>
                                </div>

                                <ul class="cat__list">
                                    @foreach ($kategoriArtikel as $kategori)
                                        <li>
                                            <a href="#">
                                                {{ $kategori['nama'] }}
                                                <span>({{ $kategori['jumlah'] }})</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <!-- Artikel terbaru di sidebar -->
                            <div class="widget mb-40">
                                <div class="widget-title text-center">
                                    <h4>Artikel Terbaru</h4>
                                </div>

                                <div class="widget__post">
                                    <ul>
                                        @foreach ($artikelSidebar as $item)
                                            <li>
                                                <div class="widget__post-thumb">
                                                    <img src="{{ $item['gambar'] }}" alt="{{ $item['judul'] }}">
                                                </div>

                                                <div class="widget__post-content">
                                                    <h6>
                                                        <a href="{{ route('blog.detail', $item['slug']) }}">
                                                            {{ $item['judul'] }}
                                                        </a>
                                                    </h6>
                                                    <span>
                                                        <i class="far fa-calendar-alt"></i>
                                                        {{ $item['tanggal'] }}
                                                    </span>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            <!-- Tags -->
                            <div class="widget mb-40">
                                <div class="widget-title text-center">
                                    <h4>Tags</h4>
                                </div>

                                <div class="widget__tag">
                                    <ul>
                                        <li><a href="#">Seminar</a></li>
                                        <li><a href="#">Workshop</a></li>
                                        <li><a href="#">Teknologi</a></li>
                                        <li><a href="#">Edukasi</a></li>
                                        <li><a href="#">Networking</a></li>
                                        <li><a href="#">Karier</a></li>
                                        <li><a href="#">Event</a></li>
                                        <li><a href="#">Tips</a></li>
                                    </ul>
                                </div>
                            </div>

                        </aside>
                    </div>
                    <!-- Sidebar selesai -->

                </div>
            </div>
        </section>
        <!-- inner-blog-end -->
    </main>

@endsection
