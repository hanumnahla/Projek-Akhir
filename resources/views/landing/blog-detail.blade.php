@extends('landing.layouts.app')

@section('title', 'Detail Blog')

@section('content')

    @include('landing.layouts.breadcrumb', [
        'judul' => 'Detail Blog',
    ])

    <main>
        <!-- inner-blog -->
        <section class="inner-blog b-details-p pt-120 pb-140 wow fadeInUp animated" data-animation="fadeInUp animated"
            data-delay=".2s">

            <div class="container">
                <div class="row">

                    <!-- Konten detail artikel -->
                    <div class="col-lg-8">
                        <div class="blog-details-wrap">

                            <div class="meta__info">
                                <ul>
                                    <li>
                                        <a href="#">
                                            <i class="far fa-user"></i>
                                            {{ $artikel->author?->name ?? 'Admin' }}
                                        </a>
                                    </li>
                                    <li>
                                        <i class="far fa-calendar-alt"></i>
                                        {{ $artikel->published_at->translatedFormat('d F Y') }}
                                    </li>
                                    <li>
                                        <i class="far fa-clock"></i>
                                        {{ max(1, ceil(str_word_count(strip_tags($artikel->content)) / 200)) }} menit
                                        membaca
                                    </li>
                                </ul>
                            </div>

                            <div class="details__content pb-50">

                                <h2>{{ $artikel->title }}</h2>

                                <p>{{ $artikel->excerpt }}</p>

                                <div class="details__content-img">
                                    <img src="{{ $artikel->image ? asset('storage/' . $artikel->image) : asset('landing/assets/img/blog/inner_b1.jpg') }}"
                                        alt="{{ $artikel->title }}">
                                </div>

                                <div>
                                    {!! nl2br(e($artikel->content)) !!}
                                </div>

                                <blockquote>
                                    Temukan pengalaman, wawasan, dan inspirasi baru melalui berbagai event yang sesuai
                                    dengan minatmu.
                                    <footer>- Eventiva</footer>
                                </blockquote>

                                <div class="row">
                                    <div class="col-xl-6 col-md-7">
                                        <div class="post__tag">
                                            <h5>Tag Terkait</h5>
                                            <ul>
                                                <li><a href="#">{{ $artikel->category }}</a></li>
                                                <li><a href="#">Event</a></li>
                                                <li><a href="#">Inspirasi</a></li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-md-5">
                                        <div class="post__share text-right">
                                            <h5>Bagikan</h5>
                                            <ul>
                                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Navigasi artikel -->
                            <div class="posts_navigation pt-35 pb-35">
                                <div class="row align-items-center">

                                    <div class="col-xl-4 col-md-5">
                                        @if ($sebelumnya)
                                            <div class="prev-link">
                                                <span>Artikel Sebelumnya</span>
                                                <h4>
                                                    <a href="{{ route('blog.detail', $sebelumnya->slug) }}">
                                                        {{ $sebelumnya->title }}
                                                    </a>
                                                </h4>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-xl-4 col-md-2 text-left text-md-center">
                                        <a href="{{ route('blog.index') }}" class="blog-filter">
                                            <img src="{{ asset('landing/assets/img/icon/c_d01.png') }}"
                                                alt="Kembali ke blog">
                                        </a>
                                    </div>

                                    <div class="col-xl-4 col-md-5">
                                        @if ($berikutnya)
                                            <div class="next-link text-left text-md-right">
                                                <span>Artikel Selanjutnya</span>
                                                <h4>
                                                    <a href="{{ route('blog.detail', $berikutnya->slug) }}">
                                                        {{ $berikutnya->title }}
                                                    </a>
                                                </h4>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>

                            <!-- Artikel terkait -->
                            <div class="related__post mt-45 mb-85">
                                <div class="post-title">
                                    <h4>Artikel Terkait</h4>
                                </div>

                                <div class="row">
                                    @foreach ($artikelTerkait as $item)
                                        <div class="col-md-6">
                                            <div class="related-post-wrap mb-30">
                                                <div class="post-thumb">
                                                    <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('landing/assets/img/blog/inner_b1.jpg') }}"
                                                        alt="{{ $item->title }}">
                                                </div>

                                                <div class="rp__content">
                                                    <h3>
                                                        <a href="{{ route('blog.detail', $item->slug) }}">
                                                            {{ $item->title }}
                                                        </a>
                                                    </h3>
                                                    <p>{{ $item->excerpt }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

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
                                        <input type="text" name="search" placeholder="Cari artikel...">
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
                                            <a href="{{ route('blog.index', ['search' => $kategori->category]) }}">
                                                {{ $kategori->category }}
                                                <span>({{ $kategori->jumlah }})</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <!-- Artikel terbaru -->
                            <div class="widget mb-40">
                                <div class="widget-title text-center">
                                    <h4>Artikel Terbaru</h4>
                                </div>

                                <div class="widget__post">
                                    <ul>
                                        @foreach ($artikelSidebar as $item)
                                            <li>
                                                <div class="widget__post-thumb">
                                                    <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('landing/assets/img/blog/inner_b1.jpg') }}"
                                                        alt="{{ $item->title }}">
                                                </div>

                                                <div class="widget__post-content">
                                                    <h6>
                                                        <a href="{{ route('blog.detail', $item->slug) }}">
                                                            {{ $item->title }}
                                                        </a>
                                                    </h6>
                                                    <span>
                                                        <i class="far fa-calendar-alt"></i>
                                                        {{ $item->published_at->translatedFormat('d F Y') }}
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
