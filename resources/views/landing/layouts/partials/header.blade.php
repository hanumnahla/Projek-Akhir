<!-- header -->
<header id="home" class="header-area">
    <div id="header-sticky" class="menu-area">
        <div class="container">
            <div class="second-menu">
                <div class="row align-items-center">

                    <!-- Logo -->
                    <div class="col-xl-2 col-lg-2 col-md-3 col-6">
                        <div class="logo">
                            <a href="{{ url('/') }}">
                                <img src="{{ asset('landing/assets/img/logo/logo.png') }}" alt="logo">
                            </a>
                        </div>
                    </div>

                    <!-- Navbar -->
                    <div class="col-xl-8 col-lg-8 col-md-9 col-6 menu-container">
                        <div class="responsive">
                            <i class="icon dripicons-align-right"></i>
                        </div>

                        <div class="main-menu">
                            <nav id="mobile-menu">
                                <ul>
                                    <li><a href="{{ url('/') }}">Beranda</a></li>
                                    <li><a href="{{ route('events.index') }}">Jelajahi Event</a></li>

                                    <li class="has-sub">
                                        <a href="{{ url('/') }}#kategori">Kategori</a>
                                        <ul>
                                            <li><a href="{{ url('/events?kategori=Seminar') }}">Seminar</a></li>
                                            <li><a href="{{ url('/events?kategori=Workshop') }}">Workshop</a></li>
                                            <li><a href="{{ url('/events?kategori=Webinar') }}">Webinar</a></li>
                                            <li><a href="{{ url('/events?kategori=Kompetisi') }}">Kompetisi</a></li>
                                            <li><a href="{{ url('/events?kategori=Hiburan') }}">Hiburan</a></li>
                                            <li><a href="{{ url('/events?kategori=Gathering') }}">Gathering</a></li>
                                        </ul>
                                    </li>

                                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                                    <li><a href="{{ url('/blog') }}">Blog</a></li>
                                    <li><a href="{{ url('/kontak') }}">Kontak</a></li>

                                    {{-- Menu akun versi mobile/tablet (di layar besar ada di tombol Akun) --}}
                                    @auth
                                        <li class="d-xl-none"><a href="{{ route('tiket.index') }}">Tiket Saya</a></li>
                                        <li class="d-xl-none"><a href="#"
                                                onclick="event.preventDefault();document.getElementById('form-logout').submit();">Keluar</a>
                                        </li>
                                    @else
                                        <li class="d-xl-none">
                                            <a href="{{ url('/landing/auth/register') }}">Daftar</a>
                                        </li>
                                        <li class="d-xl-none">
                                            <a href="{{ url('login') }}">Masuk</a>
                                        </li>
                                    @endauth
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <!-- Tombol Akun (dropdown) -->
                    <div class="col-xl-2 text-right d-none d-xl-block">
                        <div class="header-btn second-header-btn">
                            <div class="dropdown" id="akun-dropdown" style="position:relative;display:inline-block;">
                                <a href="#" class="btn" id="akun-toggle" aria-haspopup="true"
                                    aria-expanded="false">
                                    <i class="far fa-user-circle"></i>
                                    @auth {{ \Illuminate\Support\Str::limit(auth()->user()->name, 10) }}
                                    @else
                                    Akun @endauth
                                    <i class="fas fa-chevron-down"></i>
                                </a>

                                {{-- Panel menu: posisi dikunci ke tepi kanan tombol supaya tidak terpotong --}}

                                <div class="dropdown-menu" id="akun-menu"
                                    style="position:absolute;top:100%;right:0;left:auto;margin-top:14px;width:300px;max-width:calc(100vw - 24px);padding:18px;border:0;border-radius:14px;background:#fff;box-shadow:0 10px 30px rgba(0,0,0,.18);text-align:left;z-index:9999;">

                                    @auth
                                        <div style="padding:4px 4px 12px;">
                                            <strong style="color:#222;">{{ auth()->user()->name }}</strong><br>
                                            <small style="color:#777;">{{ auth()->user()->email }}</small>
                                        </div>

                                        <div style="border-top:1px solid #eee;margin:4px 0 8px;"></div>

                                        <a href="{{ url('/tiket') }}"
                                            class="d-flex align-items-center justify-content-between"
                                            style="padding:12px 4px;color:#222;">
                                            <span><i class="far fa-ticket-alt" style="width:26px;"></i> Tiket Saya</span>
                                            <i class="fas fa-chevron-right" style="font-size:11px;color:#bbb;"></i>
                                        </a>

                                        <a href="{{ url('/status-pendaftaran') }}"
                                            class="d-flex align-items-center justify-content-between"
                                            style="padding:12px 4px;color:#222;">
                                            <span><i class="far fa-check-circle" style="width:26px;"></i> Status
                                                Pendaftaran</span>
                                            <i class="fas fa-chevron-right" style="font-size:11px;color:#bbb;"></i>
                                        </a>

                                        <a href="#"
                                            onclick="event.preventDefault();document.getElementById('form-logout').submit();"
                                            class="d-flex align-items-center justify-content-between"
                                            style="padding:12px 4px;color:#222;">
                                            <span><i class="far fa-sign-out" style="width:26px;"></i> Keluar</span>
                                            <i class="fas fa-chevron-right" style="font-size:11px;color:#bbb;"></i>
                                        </a>
                                    @else
                                        <a href="{{ url('/landing/auth/register') }}"
                                            style="display:block;text-align:center;padding:14px 0;margin-bottom:12px;border-radius:10px;font-weight:700;background:#fde7f0;color:#e5156b;">
                                            Daftar
                                        </a>

                                        <a href="{{ url('login') }}"
                                            style="display:block;text-align:center;padding:14px 0;border-radius:10px;font-weight:700;background:#e5156b;color:#fff;">
                                            Masuk
                                        </a>

                                        <div style="border-top:1px solid #eee;margin:18px 0 8px;"></div>

                                        <a href="{{ url('/bantuan') }}"
                                            class="d-flex align-items-center justify-content-between"
                                            style="padding:12px 4px;color:#222;">
                                            <span><i class="far fa-question-circle" style="width:26px;"></i> Pusat
                                                Bantuan</span>
                                            <i class="fas fa-chevron-right" style="font-size:11px;color:#bbb;"></i>
                                        </a>
                                    @endauth

                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>
</header>
<!-- header-end -->

@auth
    <form id="form-logout" action="{{ url('/logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
@endauth
