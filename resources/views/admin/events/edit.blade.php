@extends('admin.layouts.app')

@section('title', 'Edit Event')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.events.index') }}">Event</a>
                        </li>
                        <li class="breadcrumb-item active">Edit Event</li>
                    </ol>
                </div>
                <h4 class="page-title">Edit Event</h4>
            </div>
        </div>
    </div>

    {{-- Form Edit Event --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Edit Event</h4>
                    <p class="text-muted mb-0">
                        Perbarui informasi event sesuai kebutuhan.
                    </p>
                </div>

                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.events.update', $event->id) }}" method="POST"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- Nama Event --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Nama Event</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $event->name) }}" placeholder="Masukkan nama event" required>
                            </div>

                            {{-- Kategori Induk --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="parent_category_id" id="parent_category_id" class="form-select" required>
                                    <option value="">Pilih Kategori</option>

                                    @foreach ($parentCategories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('parent_category_id', $parentCategory->id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Subkategori --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subkategori</label>
                                <select name="category_id" id="category_id" class="form-select" required>
                                    <option value="">Pilih Subkategori</option>

                                    @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}"
                                            {{ old('category_id', $event->category_id) == $subcategory->id ? 'selected' : '' }}>
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Deskripsi Event</label>
                                <textarea name="description" class="form-control" rows="4" placeholder="Masukkan deskripsi event">{{ old('description', $event->description) }}</textarea>
                            </div>

                            {{-- Tanggal Pendaftaran --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Mulai Pendaftaran</label>
                                <input type="date" name="registration_start" class="form-control"
                                    value="{{ old('registration_start', $event->registration_start) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Penutupan Pendaftaran</label>
                                <input type="date" name="registration_end" class="form-control"
                                    value="{{ old('registration_end', $event->registration_end) }}" required>
                            </div>

                            {{-- Tanggal Pelaksanaan --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Pelaksanaan</label>
                                <input type="date" name="event_date" class="form-control"
                                    value="{{ old('event_date', $event->event_date) }}" required>
                            </div>

                            {{-- Jam Pelaksanaan --}}
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Jam Mulai</label>
                                <input type="time" name="start_time" class="form-control"
                                    value="{{ old('start_time', $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '') }}"
                                    required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Jam Selesai</label>
                                <input type="time" name="end_time" class="form-control"
                                    value="{{ old('end_time', $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('H:i') : '') }}">
                            </div>

                            {{-- Lokasi --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lokasi</label>
                                <input type="text" name="location" class="form-control"
                                    value="{{ old('location', $event->location) }}" placeholder="Masukkan lokasi event"
                                    required>
                            </div>

                            {{-- Penyelenggara --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Penyelenggara</label>
                                <input type="text" name="organizer" class="form-control"
                                    value="{{ old('organizer', $event->organizer) }}"
                                    placeholder="Masukkan nama penyelenggara" required>
                            </div>

                            {{-- Harga --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga Pendaftaran (Rp)</label>
                                <input type="number" name="price" class="form-control"
                                    value="{{ old('price', $event->price) }}" min="0" placeholder="0" required>
                            </div>

                            {{-- Kuota --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kuota Peserta</label>
                                <input type="number" name="quota" class="form-control"
                                    value="{{ old('quota', $event->quota) }}" min="1"
                                    placeholder="Masukkan kuota peserta" required>
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status Event</label>
                                <select name="status" class="form-select" required>
                                    <option value="Draft"
                                        {{ old('status', $event->status) == 'Draft' ? 'selected' : '' }}>
                                        Draft
                                    </option>
                                    <option value="Published"
                                        {{ old('status', $event->status) == 'Published' ? 'selected' : '' }}>
                                        Published
                                    </option>
                                </select>
                            </div>

                            {{-- Poster --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Poster Event</label>

                                @if ($event->poster)
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/categories' . $event->poster) }}" alt="{{ $event->name }}"
                                            class="img-fluid rounded" style="max-width: 250px;">
                                    </div>
                                @endif

                                <input type="file" name="poster" class="form-control" accept="image/*">

                                <small class="text-muted">
                                    Kosongkan jika tidak ingin mengganti poster.
                                </small>
                            </div>

                        </div>

                        <hr>

                        {{-- Tombol --}}
                        <div class="text-end">
                            <a href="{{ route('admin.events.category', $parentCategory->id) }}"
                                class="btn btn-secondary">
                                <i class="ti ti-arrow-left me-1"></i>
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i>
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
