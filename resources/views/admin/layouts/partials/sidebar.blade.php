<!-- leftbar-tab-menu -->
<div class="left-sidebar">
    <!-- LOGO -->
    <div class="brand">
        <a href="{{ Auth::user()->role === 'Admin' ? route('admin.dashboard') : route('panitia.dashboard') }}"
            class="logo">
            <span>
                <img src="{{ asset('admin/assets/images/logo-sm.png') }}" alt="logo-small" class="logo-sm">
            </span>
            <span>
                <img src="{{ asset('admin/assets/images/logo.png') }}" alt="logo-large" class="logo-lg logo-light">
                <img src="{{ asset('admin/assets/images/logo-dark.png') }}" alt="logo-large" class="logo-lg logo-dark">
            </span>
        </a>
    </div>
    <div class="sidebar-user-pro media border-end">
        <div class="position-relative mx-auto">
            <img src="{{ asset('admin/assets/images/users/user-4.jpg') }}" alt="user"
                class="rounded-circle thumb-md">

            <span class="online-icon position-absolute end-0">
                <i class="mdi mdi-record text-success"></i>
            </span>
        </div>

        <div class="media-body ms-2 user-detail align-self-center">
            <h5 class="font-14 m-0 fw-bold">
                {{ Auth::user()->name }}
            </h5>

            <p class="opacity-50 mb-0">
                {{ Auth::user()->email }}
            </p>
        </div>
    </div>
    <div class="border-end">
        <ul class="nav nav-tabs menu-tab nav-justified" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#Main" role="tab"
                    aria-selected="true">M<span>ain</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#Extra" role="tab"
                    aria-selected="false">E<span>xtra</span></a>
            </li>
        </ul>
    </div>
    <!-- Tab panes -->

    <!--end logo-->
    <div class="menu-content h-100" data-simplebar>
        <div class="menu-body navbar-vertical">
            <div class="collapse show navbar-collapse tab-content" id="sidebarCollapse">
                <!-- Navigation -->
                <ul class="navbar-nav tab-pane active" id="Main" role="tabpanel">

                    <li class="menu-label mt-0 text-primary font-12 fw-semibold">
                        M<span>ain</span><br>
                        <span class="font-10 text-secondary fw-normal">Event Management</span>
                    </li>

                    {{-- Dashboard --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                            href="{{ route('admin.dashboard') }}">
                            <i class="ti ti-dashboard menu-icon"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    {{-- Kelola Events --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.events.index', 'admin.events.category') ? 'active' : '' }}"
                            href="#sidebarEvents" data-bs-toggle="collapse" role="button"
                            aria-expanded="{{ request()->routeIs('admin.events.*') ? 'true' : 'false' }}"
                            aria-controls="sidebarEvents">

                            <i class="ti ti-folders menu-icon"></i>
                            <span>Kelola Events</span>
                        </a>

                        <div class="collapse {{ request()->routeIs('admin.events.*') ? 'show' : '' }}"
                            id="sidebarEvents">

                            <ul class="nav flex-column">

                                {{-- Dashboard Kelola Events --}}
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.events.index') ? 'active' : '' }}"
                                        href="{{ route('admin.events.index') }}">
                                        Kelola Kategori
                                    </a>
                                </li>

                                {{-- Daftar Kategori --}}
                                @foreach ($sidebarCategories as $category)
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->routeIs('admin.events.category') && request()->route('category')?->id == $category->id ? 'active' : '' }}"
                                            href="{{ route('admin.events.category', $category->id) }}">
                                            {{ $category->name }}
                                        </a>
                                    </li>
                                @endforeach

                            </ul>
                        </div>
                    </li>
                    {{-- Kelola Artikel --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}"
                            href="{{ route('admin.articles.index') }}">
                            <i class="ti ti-news menu-icon"></i>
                            <span>Kelola Artikel</span>
                        </a>
                    </li>
                    {{-- Data Peserta --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.participants.index') }}">
                            <i class="ti ti-users menu-icon"></i>
                            <span>Data Peserta</span>
                        </a>
                    </li>

                     {{-- Data Tiket --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.tickets.index') }}">
                            <i class="ti ti-users menu-icon"></i>
                            <span>Data Tiket</span>
                        </a>
                    </li>

                    {{-- Data Panitia --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.panitia.index') }}">
                            <i class="ti ti-users menu-icon"></i>
                            <span>Panitia</span>
                        </a>
                    </li>


                    {{-- TRANSAKSI --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}"
                        href="#sidebarTransaksi"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="{{ request()->routeIs('admin.transaksi.*') ? 'true' : 'false' }}"
                        aria-controls="sidebarTransaksi">

                            <i class="ti ti-receipt menu-icon"></i>
                            <span>Transaksi</span>
                        </a>

                        <div class="collapse {{ request()->routeIs('admin.transaksi.*') ? 'show' : '' }}"
                            id="sidebarTransaksi">

                            <ul class="nav flex-column">

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.transaksi.pesanan*') ? 'active' : '' }}"
                                    href="{{ route('admin.transaksi.pesanan.index') }}">
                                        Pesanan
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.transaksi.pembayaran*') ? 'active' : '' }}"
                                    href="{{ route('admin.transaksi.pembayaran.index') }}">
                                        Pembayaran
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.transaksi.riwayat') ? 'active' : '' }}"
                                    href="{{ route('admin.transaksi.riwayat') }}">
                                        Riwayat Transaksi
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>


                    {{-- Laporan --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"
                        href="{{ route('admin.laporan.index') }}">
                            <i class="ti ti-report-analytics menu-icon"></i>
                            <span>Laporan</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"
                        href="{{ route('admin.pengguna.index') }}">
                            <i class="ti ti-users menu-icon"></i>
                            <span>Manajemen User</span>
                        </a>
                    </li>

                </ul><!--end Main navbar-nav-->

                <ul class="navbar-nav tab-pane" id="Extra" role="tabpanel">
                    <li>
                        <div class="update-msg text-center position-relative">
                            <button type="button" class="btn-close position-absolute end-0 me-2"
                                aria-label="Close"></button>

                            <img src="{{ asset('admin/assets/images/speaker-light.png') }}" alt=""
                                height="110">

                            <h5 class="mt-0">Mannat Themes</h5>

                            <p class="mb-3">
                                We Design and Develop Clean and High Quality Web Applications
                            </p>

                            <a href="javascript: void(0);" class="btn btn-outline-warning btn-sm">
                                Upgrade your plan
                            </a>
                        </div>
                    </li>
                </ul><!--end Extra navbar-nav-->

            </div><!--end sidebarCollapse--><!-- end left-sidenav-->
            <!-- end leftbar-menu-->
        </div><!--end sidebarCollapse-->
    </div><!--end menu-body-->
</div><!--end menu-content-->
