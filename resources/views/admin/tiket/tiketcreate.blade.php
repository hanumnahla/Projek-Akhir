
@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    {{-- JUDUL --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Sistem Event</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.tickets.index') }}">Tiket</a>
                        </li>
                        <li class="breadcrumb-item active">Tambah Tiket</li>
                    </ol>
                </div>

                <h4 class="page-title">Tambah Tiket</h4>
            </div>
        </div>
    </div>

    {{-- FORM TAMBAH --}}
    <div class="row">
        <div class="col-lg-8">

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Tambah Jenis Tiket</h4>
                    <p class="text-muted mb-0">
                        Masukkan informasi jenis tiket untuk event.
                    </p>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.tickets.store') }}"
                          method="POST">

                        @csrf

                        {{-- EVENT --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Nama Event <span class="text-danger">*</span>
                            </label>

                            <select name="event_id"
                                    class="form-select @error('event_id') is-invalid @enderror"
                                    required>

                                <option value="">-- Pilih Event --</option>

                                @foreach ($events as $event)
                                    <option value="{{ $event->id }}"
                                        {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NAMA TIKET --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Nama Tiket <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: Regular, VIP, Early Bird"
                                   required>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- HARGA --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Harga Tiket (Rp) <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', 0) }}"
                                   min="0"
                                   step="1"
                                   placeholder="Masukkan harga tiket"
                                   required>

                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Isi 0 jika tiket gratis.
                            </small>
                        </div>

                        {{-- KUOTA --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Kuota Tiket <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="quota"
                                   class="form-control @error('quota') is-invalid @enderror"
                                   value="{{ old('quota') }}"
                                   min="1"
                                   placeholder="Masukkan jumlah kuota"
                                   required>

                            @error('quota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TOMBOL --}}
                        <div class="d-flex gap-2 mt-4">

                            <a href="{{ route('admin.tickets.index') }}"
                               class="btn btn-secondary">
                                <i class="ti ti-arrow-left"></i>
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy"></i>
                                Simpan Tiket
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
