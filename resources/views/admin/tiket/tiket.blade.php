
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
                            Tiket
                        </li>
                    </ol>
                </div>

                <h4 class="page-title">Manajemen Tiket</h4>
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

    {{-- STATISTIK --}}
    <div class="row">

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Jenis Tiket</p>
                    <h3>{{ $totalJenisTiket }}</h3>
                    <i class="ti ti-ticket text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Tiket Terjual</p>
                    <h3 class="text-success">{{ $totalTerjual }}</h3>
                    <i class="ti ti-shopping-cart text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Tiket Tersedia</p>
                    <h3 class="text-warning">{{ $totalTersedia }}</h3>
                    <i class="ti ti-ticket-off text-warning"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR TIKET --}}
    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header">
                    <div class="row align-items-center">

                        <div class="col">
                            <h4 class="card-title">Daftar Jenis Tiket</h4>
                            <p class="text-muted mb-0">
                                Kelola jenis tiket, harga, kuota, dan penjualan setiap event.
                            </p>
                        </div>

                        <div class="col-auto">
                            <a href="{{ route('admin.tickets.create') }}"
                               class="btn btn-primary btn-sm">
                                <i class="ti ti-plus me-1"></i>
                                Tambah Tiket
                            </a>
                        </div>

                    </div>
                </div>

                <div class="card-body">

                    {{-- PENCARIAN DAN FILTER --}}
                    <form action="{{ route('admin.tickets.index') }}"
                          method="GET">

                        <div class="row mb-3">

                            <div class="col-md-4 mb-2">
                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Cari nama tiket atau event..."
                                    value="{{ request('search') }}">
                            </div>

                            <div class="col-md-4 mb-2">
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

                            <div class="col-md-2 mb-2">
                                <select name="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="Tersedia"
                                        {{ request('status') == 'Tersedia' ? 'selected' : '' }}>
                                        Tersedia
                                    </option>
                                    <option value="Habis"
                                        {{ request('status') == 'Habis' ? 'selected' : '' }}>
                                        Habis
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
                            <a href="{{ route('admin.tickets.index') }}"
                               class="btn btn-secondary btn-sm">
                                <i class="ti ti-refresh"></i>
                                Reset Filter
                            </a>
                        </div>

                    </form>

                    {{-- TABEL TIKET --}}
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Tiket</th>
                                    <th>Nama Event</th>
                                    <th>Harga</th>
                                    <th>Kuota</th>
                                    <th>Terjual</th>
                                    <th>Tersedia</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($ticketTypes as $ticket)

                                    @php
                                        $terjual = $ticket->terjual_count ?? 0;
                                        $tersedia = max(0, $ticket->quota - $terjual);
                                        $statusHabis = $tersedia <= 0;
                                    @endphp

                                    <tr>

                                        {{-- NOMOR --}}
                                        <td>
                                            {{ $ticketTypes->firstItem() + $loop->index }}
                                        </td>

                                        {{-- NAMA TIKET --}}
                                        <td class="fw-semibold text-dark">
                                            {{ $ticket->name }}
                                        </td>

                                        {{-- EVENT --}}
                                        <td>
                                            {{ $ticket->event->name ?? '-' }}
                                        </td>

                                        {{-- HARGA --}}
                                        <td>
                                            @if ($ticket->price <= 0)
                                                <span class="badge badge-soft-success">
                                                    Gratis
                                                </span>
                                            @else
                                                Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                            @endif
                                        </td>

                                        {{-- KUOTA --}}
                                        <td>
                                            {{ number_format($ticket->quota, 0, ',', '.') }}
                                        </td>

                                        {{-- TERJUAL --}}
                                        <td>
                                            {{ number_format($terjual, 0, ',', '.') }}
                                        </td>

                                        {{-- TERSEDIA --}}
                                        <td>
                                            {{ number_format($tersedia, 0, ',', '.') }}
                                        </td>

                                        {{-- STATUS --}}
                                        <td>
                                            @if ($statusHabis)
                                                <span class="badge badge-soft-danger">
                                                    Habis
                                                </span>
                                            @else
                                                <span class="badge badge-soft-success">
                                                    Tersedia
                                                </span>
                                            @endif
                                        </td>

                                        {{-- AKSI --}}
                                        <td>
                                            <div class="d-flex justify-content-center gap-1">

                                                {{-- EDIT --}}
                                                <a
                                                    href="{{ route('admin.tickets.edit', $ticket->id) }}"
                                                    class="btn btn-sm btn-warning"
                                                    title="Edit Tiket">
                                                    <i class="ti ti-edit"></i>
                                                </a>

                                                {{-- HAPUS --}}
                                                <form
                                                    action="{{ route('admin.tickets.destroy', $ticket->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus jenis tiket ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Hapus Tiket">
                                                        <i class="ti ti-trash"></i>
                                                    </button>

                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <i class="ti ti-ticket fs-1 text-muted"></i>

                                            <p class="mb-0">
                                                Belum ada jenis tiket yang tersedia.
                                            </p>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- PAGINATION --}}
                    <div class="d-flex justify-content-end mt-3">
                        {{ $ticketTypes->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
