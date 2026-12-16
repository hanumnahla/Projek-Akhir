@extends('admin.layouts.app')

@section('title', 'Tambah Kategori')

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
                <h4 class="page-title">Tambah Kategori</h4>
            </div>
        </div>
    </div>

    {{-- Form Tambah Kategori --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Tambah Kategori</h4>
                </div>

                <div class="card-body">
                    <form id="formTambahKategori" action="{{ route('admin.categories.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            {{-- Bagian Form --}}
                            <div class="col-lg-7">

                                <div class="mb-3">
                                    <label class="form-label">Nama Kategori</label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                        placeholder="Masukkan nama kategori">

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
                                                {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('parent_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="text-muted">
                                        Kosongkan jika ingin membuat kategori utama.
                                        Pilih kategori induk jika ingin membuat subkategori.
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                                        placeholder="Masukkan deskripsi kategori">{{ old('description') }}</textarea>

                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            {{-- Bagian Banner --}}
                            <div class="col-lg-5">
                                <div class="mb-3">
                                    <label class="form-label">Poster Banner Kategori</label>

                                    <p class="text-muted">
                                        Upload poster banner kategori.
                                        Format JPG, JPEG, PNG, atau WEBP (maksimal 2 MB).
                                    </p>

                                    <div class="preview-box rounded shadow-sm bg-light d-flex align-items-center justify-content-center overflow-hidden"
                                        style="height: 280px; border: 1px dashed #ced4da;">
                                        <div class="text-center text-muted">
                                            <i class="ti ti-photo fs-1"></i>
                                            <p class="mb-0">Preview Banner</p>
                                        </div>
                                    </div>

                                    <input type="file" id="input-file" name="banner"
                                        accept="image/jpeg,image/png,image/webp" onchange="previewBanner(event)" hidden>

                                    <label class="btn btn-primary mt-3 w-100" for="input-file">
                                        <i class="ti ti-cloud-upload me-1"></i>
                                        Upload Poster Banner
                                    </label>

                                    @error('banner')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-light">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i>
                                Simpan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

{{-- Script Preview dan SweetAlert --}}
@push('scripts')
    <script>
        // Preview Banner
        function previewBanner(event) {
            const file = event.target.files[0];
            const previewBox = document.querySelector('.preview-box');

            if (!file) {
                previewBox.innerHTML = `
                    <div class="text-center text-muted">
                        <i class="ti ti-photo fs-1"></i>
                        <p class="mb-0">Preview Banner</p>
                    </div>
                `;
                return;
            }

            if (!file.type.startsWith('image/')) {
                event.target.value = '';
                previewBox.innerHTML = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                previewBox.innerHTML = `
                    <img src="${e.target.result}"
                        class="img-fluid rounded"
                        style="width: 100%; height: 100%; object-fit: contain;"
                        alt="Preview Poster Banner">
                `;
            };

            reader.readAsDataURL(file);
        }

        // SweetAlert Konfirmasi Simpan
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formTambahKategori');

            if (!form) return;

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Cek apakah SweetAlert2 tersedia
                if (typeof Swal === 'undefined') {
                    form.submit();
                    return;
                }

                Swal.fire({
                    title: 'Simpan Kategori?',
                    text: 'Pastikan data kategori sudah benar.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#22c55e',
                    cancelButtonColor: '#74788d'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
