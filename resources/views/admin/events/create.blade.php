@extends('admin.layouts.app')

@section('title', 'Tambah Event')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary btn-sm">
                        <i class="ti ti-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <h4 class="page-title">Tambah Event</h4>
            </div>
        </div>
    </div>

    {{-- Form Tambah Event --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Informasi Event</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            {{-- Kategori Utama (otomatis) --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori Utama</label>
                                <input type="text" class="form-control" value="{{ $parentCategory->name }}" readonly>

                                <input type="hidden" name="parent_category_id" value="{{ $parentCategory->id }}">
                            </div>

                            {{-- Subkategori --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subkategori</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Pilih Subkategori</option>

                                    @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}"
                                            {{ old('category_id') == $subcategory->id ? 'selected' : '' }}>
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('category_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Nama Event --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Event</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                    placeholder="Masukkan nama event" required>
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Deskripsi --}}
                            <div class="col-12 mb-3">
                                <label class="form-label">Deskripsi Event</label>
                                <textarea name="description" class="form-control" rows="4" placeholder="Masukkan deskripsi event">{{ old('description') }}</textarea>
                                @error('description')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Periode Pendaftaran --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Mulai Pendaftaran</label>
                                <input type="date" name="registration_start" class="form-control"
                                    value="{{ old('registration_start') }}" required>
                                @error('registration_start')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Penutupan Pendaftaran</label>
                                <input type="date" name="registration_end" class="form-control"
                                    value="{{ old('registration_end') }}" required>
                                @error('registration_end')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Tanggal dan Waktu Event --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tanggal Pelaksanaan</label>
                                <input type="date" name="event_date" class="form-control"
                                    value="{{ old('event_date') }}" required>
                                @error('event_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Waktu Mulai</label>
                                <input type="time" name="start_time" class="form-control"
                                    value="{{ old('start_time') }}" required>
                                @error('start_time')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Waktu Selesai</label>
                                <input type="time" name="end_time" class="form-control" value="{{ old('end_time') }}">
                                @error('end_time')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Lokasi --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lokasi Event</label>
                                <input type="text" name="location" class="form-control" value="{{ old('location') }}"
                                    placeholder="Masukkan lokasi event" required>
                                @error('location')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Penyelenggara --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Penyelenggara</label>
                                <input type="text" name="organizer" class="form-control" value="{{ old('organizer') }}"
                                    placeholder="Masukkan nama penyelenggara" required>
                                @error('organizer')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Harga Tiket --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga Tiket (Rp)</label>
                                <input type="number" name="price" class="form-control" value="{{ old('price', 0) }}"
                                    min="0" placeholder="0" required>
                                @error('price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Kuota --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kuota Peserta</label>
                                <input type="number" name="quota" class="form-control" value="{{ old('quota') }}"
                                    min="1" placeholder="Masukkan kuota" required>
                                @error('quota')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Poster --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Poster Event</label>
                                <input type="file" name="poster" class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp">
                                <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                                @error('poster')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status Event</label>
                                <select name="status" class="form-select" required>
                                    <option value="Draft" {{ old('status', 'Draft') == 'Draft' ? 'selected' : '' }}>
                                        Draft
                                    </option>
                                    <option value="Published" {{ old('status') == 'Published' ? 'selected' : '' }}>
                                        Published
                                    </option>
                                </select>
                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i> Simpan Event
                            </button>

                            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                                Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
