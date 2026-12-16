@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Unikit</a>
                        </li><!--end nav-item-->
                        <li class="breadcrumb-item"><a href="#">Dashboard</a>
                        </li><!--end nav-item-->
                        <li class="breadcrumb-item active">Analytics</li>
                    </ol>
                </div>
                <h4 class="page-title">Analytics</h4>
            </div><!--end page-title-box-->
        </div><!--end col-->
    </div>
    <!-- end page title end breadcrumb -->

    <div class="row">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-lg">
                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="row d-flex">
                                <div class="col-3">
                                    <i class="ti ti-calendar font-36 align-self-center text-dark"></i>
                                </div><!--end col-->
                                <div class="col-12 ms-auto align-self-center">
                                    <div id="dash_spark_1" class="mb-3"></div>
                                </div><!--end col-->
                                <div class="col-12 ms-auto align-self-center">
                                    <h3 class="text-dark my-0 font-22 fw-bold">{{ number_format($totalEvents) }}</h3>
                                    <p class="text-muted mb-0 fw-semibold">Total Event</p>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div> <!--end col-->
                <div class="col-lg">
                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="row d-flex">
                                <div class="col-3">
                                    <i class="ti ti-user font-36 align-self-center text-dark"></i>
                                </div><!--end col-->
                                <div class="col-auto ms-auto align-self-center">
                                    <span class="badge badge-soft-success px-2 py-1 font-11">Active</span>
                                </div><!--end col-->
                                <div class="col-12 ms-auto align-self-center">
                                    <div id="dash_spark_2" class="mb-3"></div>
                                </div><!--end col-->
                                <div class="col-12 ms-auto align-self-center">
                                    <h3 class="text-dark my-0 font-22 fw-bold">{{ number_format($totalParticipants) }}</h3>
                                    <p class="text-muted mb-0 fw-semibold">Total Peserta</p>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div> <!--end col-->
                <div class="col-lg">
                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="row d-flex">
                                <div class="col-3">
                                    <i class="ti ti-clipboard-list font-36 align-self-center text-dark"></i>
                                </div><!--end col-->
                                <div class="col-12 ms-auto align-self-center">
                                    <div id="dash_spark_3" class="mb-3"></div>
                                </div><!--end col-->
                                <div class="col-12 ms-auto align-self-center">
                                    <h3 class="text-dark my-0 font-22 fw-bold">{{ number_format($totalRegistrations) }}</h3>
                                    <p class="text-muted mb-0 fw-semibold">Total Pendaftaran</p>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div> <!--end col-->

                <div class="col-lg">
                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="row d-flex">
                                <div class="col-3">
                                    <i class="ti ti-currency-dollar font-36 align-self-center text-dark"></i>
                                </div><!--end col-->
                                <div class="col-auto ms-auto align-self-center">
                                    <span class="badge badge-soft-danger px-2 py-1 font-11">-2%</span>
                                </div><!--end col-->
                                <div class="col-12 ms-auto align-self-center">
                                    <div id="dash_spark_4" class="mb-3"></div>
                                </div><!--end col-->
                                <div class="col-12 ms-auto align-self-center">
                                    <h3 class="text-dark my-0 font-22 fw-bold">Rp
                                        {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                                    <p class="text-muted mb-0 fw-semibold">Total Pendapatan</p>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div> <!--end col-->
                <div class="col-lg">
                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="row d-flex">
                                <div class="col-3">
                                    <i class="ti ti-users font-36 align-self-center text-dark"></i>
                                </div><!--end col-->
                                <div class="col-auto ms-auto align-self-center">
                                    <span class="badge badge-soft-success px-2 py-1 font-11">Active</span>
                                </div><!--end col-->
                                <div class="col-12 ms-auto align-self-center">
                                    <div id="dash_spark_5" class="mb-3"></div>
                                </div><!--end col-->
                                <div class="col-12 ms-auto align-self-center">
                                    <h3 class="text-dark my-0 font-22 fw-bold">{{ number_format($totalAttendance) }}</h3>
                                    <p class="text-muted mb-0 fw-semibold">Total Kehadiran</p>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div>
            </div><!--end row-->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h4 class="card-title">Statistik Event dan Pendaftaran</h4>
                                </div><!--end col-->
                                <div class="col-auto">
                                    <div class="dropdown">
                                        <a href="#" class="btn btn-sm btn-outline-light dropdown-toggle"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            This Year<i class="las la-angle-down ms-1"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item" href="#">Today</a>
                                            <a class="dropdown-item" href="#">Last Week</a>
                                            <a class="dropdown-item" href="#">Last Month</a>
                                            <a class="dropdown-item" href="#">This Year</a>
                                        </div>
                                    </div>
                                </div><!--end col-->
                            </div> <!--end row-->
                        </div><!--end card-header-->
                        <div class="card-body">
                            <div class="">
                                <div id="ana_dash_1" class="apex-charts"></div>
                            </div>
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div>
            </div>
        </div><!--end col-->
    </div><!--end row-->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Performa Pendapatan Event</h4>
                        </div><!--end col-->
                    </div> <!--end row-->
                </div><!--end card-header-->
                <div class="card-body">
                    <div class="table-responsive browser_users">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th class="border-top-0">Nama Event</th>
                                    <th class="border-top-0">Kategori</th>
                                    <th class="border-top-0">Pendaftar</th>
                                    <th class="border-top-0">Total Pendapatan</th>
                                </tr><!--end tr-->
                            </thead>
                            <tbody>
                                @forelse ($popularEvents as $event)
                                    <tr>
                                        <td>{{ $event->name }}</td>
                                        <td>{{ $event->category->name ?? '-' }}</td>
                                        <td>{{ number_format($event->registrations_count) }}</td>
                                        <td class="fw-bold">
                                            Rp {{ number_format($event->total_revenue, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">
                                            Belum ada data event.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table> <!--end table-->
                    </div><!--end /div-->
                </div><!--end card-body-->
            </div><!--end card-->
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Ringkasan Transaksi Pembayaran</h4>
                        </div><!--end col-->
                    </div> <!--end row-->
                </div><!--end card-header-->
                <div class="card-body">
                    <div class="table-responsive browser_users">
                        <table class="table mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Status Pembayaran</th>
                                    <th>Jumlah Transaksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Disetujui</td>
                                    <td>{{ number_format($paymentSummary['approved']) }}</td>
                                </tr>
                                <tr>
                                    <td>Menunggu Verifikasi</td>
                                    <td>{{ number_format($paymentSummary['pending']) }}</td>
                                </tr>
                                <tr>
                                    <td>Ditolak</td>
                                    <td>{{ number_format($paymentSummary['rejected']) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div><!--end /div-->
                </div><!--end card-body-->
            </div><!--end card-->
        </div> <!--end col-->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Distribusi Pendapatan per Kategori</h4>
                        </div><!--end col-->
                        <div class="col-auto">
                            <div class="dropdown">
                                <a href="#" class="btn btn-sm btn-outline-light dropdown-toggle"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    All<i class="las la-angle-down ms-1"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="#">Purchases</a>
                                    <a class="dropdown-item" href="#">Emails</a>
                                </div>
                            </div>
                        </div><!--end col-->
                    </div> <!--end row-->
                </div><!--end card-header-->
                <div class="card-body">
                    <div class="text-center">
                        <div id="ana_device" class="apex-charts"></div>
                        <h6 class="bg-light-alt py-3 px-2 mb-0">
                            <i data-feather="calendar" class="align-self-center icon-xs me-1"></i>
                            Distribusi berdasarkan pembayaran yang disetujui
                        </h6>
                    </div>
                    <div class="table-responsive mt-2">
                        <table class="table border-dashed mb-0">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th class="text-end">Jumlah Event</th>
                                    <th class="text-end">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($revenueByCategory as $category)
                                    <tr>
                                        <td>{{ $category->category_name }}</td>
                                        <td class="text-end">{{ $category->total_events }}</td>
                                        <td class="text-end">
                                            Rp {{ number_format($category->total_revenue, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            Belum ada data pendapatan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div><!--end card-body-->
            </div><!--end card-->
        </div> <!--end col-->

    @endsection
