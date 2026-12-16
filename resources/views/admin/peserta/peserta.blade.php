
@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    {{-- JUDUL HALAMAN --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Sistem Event
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            Peserta
                        </li>
                    </ol>
                </div>

                <h4 class="page-title">Manajemen Peserta</h4>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- STATISTIK PESERTA --}}
    <div class="row">

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Peserta</p>
                    <h3>{{ $totalPeserta }}</h3>
                    <i class="ti ti-users text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Peserta Hadir</p>
                    <h3 class="text-success">{{ $totalHadir }}</h3>
                    <i class="ti ti-user-check text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Belum Hadir</p>
                    <h3 class="text-warning">{{ $totalBelumHadir }}</h3>
                    <i class="ti ti-user-x text-warning"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR PESERTA --}}
    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">Daftar Peserta Event</h4>
                    <p class="text-muted mb-0">
                        Data peserta berasal dari pendaftaran
                        dan pemesanan tiket event.
                    </p>
                </div>

                <div class="card-body">

                    {{-- PENCARIAN DAN FILTER --}}
                    <form action="{{ route('admin.participants.index') }}"
                          method="GET">

                        <div class="row mb-3">

                            <div class="col-md-4 mb-2">
                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Cari nama, email, HP, kode tiket..."
                                    value="{{ request('search') }}">
                            </div>

                            <div class="col-md-3 mb-2">
                                <select name="event_id" class="form-select">
                                    <option value="">Semua Event</option>

                                    @foreach ($events as $event)
                                        <option
                                            value="{{ $event->id }}"
                                            {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                            {{ $event->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-2">
                                <select name="attendance" class="form-select">
                                    <option value="">Semua Kehadiran</option>

                                    <option
                                        value="Hadir"
                                        {{ request('attendance') == 'Hadir' ? 'selected' : '' }}>
                                        Hadir
                                    </option>

                                    <option
                                        value="Belum Hadir"
                                        {{ request('attendance') == 'Belum Hadir' ? 'selected' : '' }}>
                                        Belum Hadir
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2 mb-2">
                                <button type="submit"
                                        class="btn btn-primary w-100">
                                    <i class="ti ti-search"></i>
                                    Cari
                                </button>
                            </div>

                        </div>

                        <div class="mb-3">
                            <a
                                href="{{ route('admin.participants.index') }}"
                                class="btn btn-sm btn-secondary">
                                <i class="ti ti-refresh"></i>
                                Reset Filter
                            </a>
                        </div>

                    </form>

                    {{-- TABEL PESERTA --}}
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Peserta</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Nama Event</th>
                                    <th>Jenis Tiket</th>
                                    <th>Status Kehadiran</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($pesertas as $peserta)

                                    @php
                                        $statusHadir = $peserta->attendance
                                            && $peserta->attendance->attendance_status === 'Present';
                                    @endphp

                                    <tr>

                                        {{-- NOMOR --}}
                                        <td>
                                            {{ $pesertas->firstItem() + $loop->index }}
                                        </td>

                                        {{-- NAMA --}}
                                        <td class="fw-semibold">
                                            {{ $peserta->user->name ?? '-' }}
                                        </td>

                                        {{-- EMAIL --}}
                                        <td>
                                            {{ $peserta->user->email ?? '-' }}
                                        </td>

                                        {{-- NOMOR HP --}}
                                        <td>
                                            {{ $peserta->user->mobile_number ?? '-' }}
                                        </td>

                                        {{-- EVENT --}}
                                        <td>
                                            {{ $peserta->event->name ?? '-' }}
                                        </td>

                                        {{-- JENIS TIKET --}}
                                        <td>
                                            <span class="badge badge-soft-info">
                                                Belum tersedia
                                            </span>
                                        </td>

                                        {{-- STATUS KEHADIRAN --}}
                                        <td>
                                            @if ($statusHadir)
                                                <span class="badge badge-soft-success">
                                                    Hadir
                                                </span>
                                            @else
                                                <span class="badge badge-soft-warning">
                                                    Belum Hadir
                                                </span>
                                            @endif
                                        </td>

                                        {{-- AKSI --}}
                                        <td>
                                            <div class="d-flex justify-content-center gap-1">

                                                {{-- DETAIL --}}
                                                <a
                                                    href="{{ route('admin.participants.show', $peserta->id) }}"
                                                    class="btn btn-sm btn-info"
                                                    title="Lihat Detail">
                                                    <i class="ti ti-eye"></i>
                                                </a>

                                                {{-- HAPUS --}}
                                                <form
                                                    action="{{ route('admin.participants.destroy', $peserta->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data peserta ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Hapus Peserta">
                                                        <i class="ti ti-trash"></i>
                                                    </button>

                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center py-4">

                                            <i class="ti ti-users fs-1 text-muted"></i>

                                            <p class="mb-0">
                                                Belum ada peserta yang terdaftar.
                                            </p>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- PAGINATION --}}
                    <div class="d-flex justify-content-end mt-3">
                        {{ $pesertas->links() }}
                    </div>

                </div>

            </div>

        </div>
    </div>

</div>

@endsection
