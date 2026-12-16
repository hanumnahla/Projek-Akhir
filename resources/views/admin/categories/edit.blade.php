@extends('admin.layouts.app')

@section('title', 'Edit Kategori')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">
                        <i class="ti ti-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <h4 class="page-title">Edit Kategori</h4>
            </div>
        </div>
    </div>

    {{-- Form Edit Kategori --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Edit Kategori</h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- Kolom Kiri: Form --}}
                            <div class="col-lg-7">

                                <div class="mb-3">
                                    <label class="form-label">Nama Kategori</label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $category->name) }}" placeholder="Masukkan nama kategori">

                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kategori Induk</label>
                                    <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">

                                        <option value="">-- Kategori Utama --</option>

                                        @foreach ($parentCategories as $parent)
                                            <option value="{{ $parent->id }}"
                                                {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('parent_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="text-muted">
                                        Kosongkan jika ingin menjadikan kategori utama.
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                                        placeholder="Masukkan deskripsi kategori">{{ old('description', $category->description) }}</textarea>

                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            {{-- Kolom Kanan: Banner --}}
                            <div class="col-lg-5">
                                <div class="mb-3">
                                    <label class="form-label">Poster Banner Kategori</label>

                                    <p class="text-muted font-12">
                                        Upload banner baru jika ingin mengganti gambar lama.
                                        Format JPG, JPEG, PNG, WEBP (maksimal 2 MB).
                                    </p>

                                    <div class="preview-box rounded shadow-sm overflow-hidden bg-light p-2 text-center"
                                        style="height: 260px; display: flex; align-items: center; justify-content: center;">

                                        @if ($category->banner)
                                            <img src="{{ asset('storage/' . $category->banner) }}"
                                                class="img-fluid rounded"
                                                style="max-height: 245px; max-width: 100%; object-fit: contain;"
                                                alt="Banner {{ $category->name }}">
                                        @else
                                            <div class="text-muted">
                                                <i class="ti ti-photo font-36"></i>
                                                <p class="mb-0">Belum ada banner</p>
                                            </div>
                                        @endif

                                    </div>

                                    <input type="file" id="input-file" name="banner"
                                        accept="image/jpeg,image/png,image/webp" onchange="previewBanner(event)" hidden>

                                    <label class="btn btn-primary mt-3 w-100" for="input-file">
                                        <i class="ti ti-cloud-upload me-1"></i>
                                        Ganti Poster Banner
                                    </label>

                                    @error('banner')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        {{-- Tombol Aksi --}}
                        <hr>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-light">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i>
                                Perbarui
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- Preview Banner --}}
    <script>
        function previewBanner(event) {
            const file = event.target.files[0];
            const previewBox = document.querySelector('.preview-box');

            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                event.target.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                previewBox.innerHTML = `
                    <img src="${e.target.result}"
                        class="img-fluid rounded"
                        style="max-height: 245px; max-width: 100%; object-fit: contain;"
                        alt="Preview Poster Banner">
                `;
            };

            reader.readAsDataURL(file);
        }
    </script>

@endsection