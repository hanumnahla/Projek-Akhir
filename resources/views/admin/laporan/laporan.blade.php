
@extends('admin.layouts.app')

@section('content')
        {{-- JUDUL --}}
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="float-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Laporan</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Laporan Event dan Transaksi</h4>
                </div>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Filter Laporan</h4>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('admin.laporan.index') }}">
                    <div class="row align-items-end">

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date"
                                   name="tanggal_mulai"
                                   class="form-control"
                                   value="{{ request('tanggal_mulai', $tanggalMulai->toDateString()) }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date"
                                   name="tanggal_akhir"
                                   class="form-control"
                                   value="{{ request('tanggal_akhir', $tanggalAkhir->toDateString()) }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Pilih Event</label>
                            <select name="event_id" class="form-select">
                                <option value="">Semua Event</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}"
                                        {{ (string) request('event_id') === (string) $event->id ? 'selected' : '' }}>
                                        {{ $event->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 mb-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="ti ti-filter me-1"></i> Terapkan
                            </button>

                            <a href="{{ route('admin.laporan.index') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>

                @if($errors->any())
                    <div class="alert alert-danger mb-0">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- PERIODE --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <div>
                <span class="text-muted">Periode laporan:</span>
                <strong>
                    {{ $tanggalMulai->format('d-m-Y') }}
                    sampai
                    {{ $tanggalAkhir->format('d-m-Y') }}
                </strong>
            </div>

            <div class="mt-2 mt-md-0">
                <a href="{{ route('admin.laporan.pdf', request()->query()) }}"
                   class="btn btn-danger btn-sm">
                    <i class="ti ti-file-type-pdf me-1"></i> Export PDF
                </a>

                <a href="{{ route('admin.laporan.excel', request()->query()) }}"
                   class="btn btn-success btn-sm">
                    <i class="ti ti-file-spreadsheet me-1"></i> Export Excel
                </a>
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="row">

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Total Event</p>
                                <h3 class="mb-0">{{ number_format($totalEvents) }}</h3>
                            </div>
                            <div class="align-self-center">
                                <i class="ti ti-calendar-event text-primary fs-1"></i>
                            </div>
                        </div>
                        <small class="text-muted">Event dalam periode terpilih</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Tiket Terjual</p>
                                <h3 class="mb-0">{{ number_format($totalTiket) }}</h3>
                            </div>
                            <div class="align-self-center">
                                <i class="ti ti-ticket text-success fs-1"></i>
                            </div>
                        </div>
                        <small class="text-muted">Tiket dari pesanan berhasil</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Total Peserta</p>
                                <h3 class="mb-0">{{ number_format($totalPeserta) }}</h3>
                            </div>
                            <div class="align-self-center">
                                <i class="ti ti-users text-info fs-1"></i>
                            </div>
                        </div>
                        <small class="text-muted">Peserta dengan pesanan berhasil</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Total Pendapatan</p>
                                <h3 class="mb-0" style="font-size: 21px;">
                                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                                </h3>
                            </div>
                            <div class="align-self-center">
                                <i class="ti ti-wallet text-warning fs-1"></i>
                            </div>
                        </div>
                        <small class="text-muted">Pembayaran yang berhasil</small>
                    </div>
                </div>
            </div>

        </div>

        {{-- GRAFIK --}}
        <div class="row">

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Grafik Penjualan Tiket</h4>
                    </div>
                    <div class="card-body">
                        <div style="height: 320px;">
                            <canvas id="grafikPenjualan"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Grafik Pendapatan</h4>
                    </div>
                    <div class="card-body">
                        <div style="height: 320px;">
                            <canvas id="grafikPendapatan"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- KEHADIRAN --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Rekap Kehadiran Peserta</h4>
            </div>

            <div class="card-body">
                <div class="row text-center">

                    <div class="col-md-3 mb-3">
                        <h3>{{ number_format($totalTerdata) }}</h3>
                        <p class="text-muted mb-0">Total Data Kehadiran</p>
                    </div>

                    <div class="col-md-3 mb-3">
                        <h3 class="text-success">{{ number_format($totalHadir) }}</h3>
                        <p class="text-muted mb-0">Hadir</p>
                    </div>

                    <div class="col-md-3 mb-3">
                        <h3 class="text-danger">{{ number_format($totalTidakHadir) }}</h3>
                        <p class="text-muted mb-0">Tidak Hadir</p>
                    </div>

                    <div class="col-md-3 mb-3">
                        <h3 class="text-primary">{{ $persentaseHadir }}%</h3>
                        <p class="text-muted mb-0">Persentase Kehadiran</p>
                    </div>

                </div>

                <div class="progress" style="height: 12px;">
                    <div class="progress-bar bg-success"
                         role="progressbar"
                         style="width: {{ $persentaseHadir }}%"
                         aria-valuenow="{{ $persentaseHadir }}"
                         aria-valuemin="0"
                         aria-valuemax="100">
                    </div>
                </div>
            </div>
        </div>

        {{-- REKAP TRANSAKSI --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Rekap Transaksi</h4>
                <p class="text-muted mb-0">
                    Data pesanan berdasarkan periode dan event yang dipilih.
                </p>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Pesanan</th>
                                <th>Nama Peserta</th>
                                <th>Event</th>
                                <th>Jumlah Tiket</th>
                                <th>Total Pembayaran</th>
                                <th>Status Pesanan</th>
                                <th>Status Pembayaran</th>
                                <th>Kehadiran</th>
                                <th>Tanggal Pesanan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($transaksi as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <span class="fw-semibold">
                                            {{ $item->registration_code }}
                                        </span>
                                    </td>

                                    <td>{{ $item->user->name ?? '-' }}</td>

                                    <td>{{ $item->event->name ?? '-' }}</td>

                                    <td>{{ $item->ticket ? 1 : 0 }}</td>

                                    <td>
                                        Rp {{ number_format($item->payment->amount ?? 0, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        @if($item->registration_status === 'Approved')
                                            <span class="badge badge-soft-success">Berhasil</span>
                                        @elseif($item->registration_status === 'Rejected')
                                            <span class="badge badge-soft-danger">Batal</span>
                                        @else
                                            <span class="badge badge-soft-warning">Pending</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if(!$item->payment)
                                            <span class="badge badge-soft-secondary">Belum ada</span>
                                        @elseif($item->payment->payment_status === 'Approved')
                                            <span class="badge badge-soft-success">Berhasil</span>
                                        @elseif($item->payment->payment_status === 'Rejected')
                                            <span class="badge badge-soft-danger">Gagal</span>
                                        @else
                                            <span class="badge badge-soft-warning">Pending</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if(!$item->attendance)
                                            <span class="badge badge-soft-secondary">Belum tercatat</span>
                                        @elseif($item->attendance->attendance_status === 'Present')
                                            <span class="badge badge-soft-success">Hadir</span>
                                        @else
                                            <span class="badge badge-soft-danger">Tidak hadir</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $item->registered_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        Belum ada transaksi pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const labelPenjualan = @json($penjualan->pluck('tanggal'));
    const dataPenjualan = @json($penjualan->pluck('total'));

    const labelPendapatan = @json($pendapatan->pluck('tanggal'));
    const dataPendapatan = @json($pendapatan->pluck('total'));

    new Chart(document.getElementById('grafikPenjualan'), {
        type: 'bar',
        data: {
            labels: labelPenjualan,
            datasets: [{
                label: 'Tiket Terjual',
                data: dataPenjualan,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('grafikPendapatan'), {
        type: 'line',
        data: {
            labels: labelPendapatan,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: dataPendapatan,
                borderWidth: 2,
                tension: 0.3,
                fill: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            }
        }
    });

});
</script>

@endsection
