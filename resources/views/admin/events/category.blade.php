@extends('admin.layouts.app')

@section('title', 'Event ' . $category->name)

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <a href="{{ route('admin.events.create', ['category_id' => $category->id]) }}"
                        class="btn btn-primary btn-sm">
                        <i class="ti ti-plus me-1"></i> Tambah Event
                    </a>
                </div>

                <h4 class="page-title">Event {{ $category->name }}</h4>
            </div>
        </div>
    </div>


    {{-- Daftar Event --}}
    <div class="row">

        <div class="col-12">

            @forelse ($events as $event)
                <div class="card">
                    <div class="card-body">

                        <div class="row align-items-center">

                            {{-- Banner Event --}}
                            <div class="col-md-3">
                                @if ($event->poster)
                                    <img src="{{ asset('storage/' . $event->poster) }}" alt="{{ $event->name }}"
                                        class="img-fluid rounded">
                                @else
                                    <p class="text-muted">Tidak ada poster</p>
                                @endif
                            </div>

                            {{-- Informasi Event --}}
                            <div class="col-md-9">

                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h4 class="fw-bold text-dark mb-1">
                                            {{ $event->name }}
                                        </h4>

                                        <p class="text-muted mb-0 font-13">
                                            {{ $category->name }}
                                        </p>
                                    </div>

                                    @if ($event->status === 'Published')
                                        <span class="badge badge-soft-success">
                                            Published
                                        </span>
                                    @else
                                        <span class="badge badge-soft-secondary">
                                            Draft
                                        </span>
                                    @endif
                                </div>

                                {{-- Deskripsi --}}
                                <p class="text-muted mt-3 mb-3">
                                    {{ \Illuminate\Support\Str::limit($event->description, 180) }}
                                </p>

                                {{-- Detail Event --}}
                                <div class="row">

                                    <div class="col-lg-6">
                                        <h6 class="fw-semibold">
                                            <i class="ti ti-calendar text-primary me-1"></i>
                                            Tanggal Event :
                                            <span class="text-muted fw-normal">
                                                {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d M Y') }}
                                            </span>
                                        </h6>

                                        <h6 class="fw-semibold">
                                            <i class="ti ti-map-pin text-primary me-1"></i>
                                            Lokasi :
                                            <span class="text-muted fw-normal">
                                                {{ $event->location }}
                                            </span>
                                        </h6>

                                        <h6 class="fw-semibold">
                                            <i class="ti ti-user text-primary me-1"></i>
                                            Penyelenggara :
                                            <span class="text-muted fw-normal">
                                                {{ $event->organizer }}
                                            </span>
                                        </h6>
                                    </div>

                                    <div class="col-lg-6">
                                        <h6 class="fw-semibold">
                                            <i class="ti ti-clock text-primary me-1"></i>
                                            Batas Pendaftaran :
                                            <span class="text-muted fw-normal">
                                                {{ \Carbon\Carbon::parse($event->registration_deadline)->translatedFormat('d M Y') }}
                                            </span>
                                        </h6>

                                        <h6 class="fw-semibold">
                                            <i class="ti ti-wallet text-primary me-1"></i>
                                            Harga :
                                            <span class="text-muted fw-normal">
                                                {{ $event->price > 0 ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis' }}
                                            </span>
                                        </h6>

                                        <h6 class="fw-semibold">
                                            <i class="ti ti-users text-primary me-1"></i>
                                            Kuota :
                                            <span class="text-muted fw-normal">
                                                {{ $event->quota }} Peserta
                                            </span>
                                        </h6>
                                    </div>

                                </div>

                                <hr>

                                {{-- Tombol Aksi --}}
                                <div class="text-end">

                                    <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-warning btn-sm">
                                        <i class="ti ti-edit me-1"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus event ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="ti ti-trash me-1"></i> Hapus
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>

            @empty

                <div class="card">
                    <div class="card-body text-center">
                        <i class="ti ti-calendar-off font-40 text-muted"></i>
                        <h5 class="mt-2">Belum Ada Event</h5>
                        <p class="text-muted mb-0">
                            Belum ada event pada kategori {{ $category->name }}.
                        </p>
                    </div>
                </div>
            @endforelse

        </div>

    </div>


@endsection
