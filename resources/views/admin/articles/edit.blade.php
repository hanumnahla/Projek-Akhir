@extends('admin.layouts.app')

@section('title', 'Edit Artikel')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary btn-sm">
                        <i class="ti ti-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <h4 class="page-title">Edit Artikel</h4>
            </div>
        </div>
    </div>

    {{-- Form Edit Artikel --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Informasi Artikel</h4>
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

                    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- Judul Artikel --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Judul Artikel</label>
                                <input type="text" name="title" class="form-control"
                                    value="{{ old('title', $article->title) }}" placeholder="Masukkan judul artikel"
                                    required>
                                @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Kategori --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori Artikel</label>
                                <input type="text" name="category" class="form-control"
                                    value="{{ old('category', $article->category) }}"
                                    placeholder="Masukkan kategori artikel" required>
                                @error('category')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Tanggal Publikasi --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Publikasi</label>
                                <input type="datetime-local" name="published_at" class="form-control"
                                    value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}">
                                @error('published_at')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Ringkasan --}}
                            <div class="col-12 mb-3">
                                <label class="form-label">Ringkasan Artikel</label>
                                <textarea name="excerpt" class="form-control" rows="3" placeholder="Masukkan ringkasan singkat artikel">{{ old('excerpt', $article->excerpt) }}</textarea>
                                @error('excerpt')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Isi Artikel --}}
                            <div class="col-12 mb-3">
                                <label class="form-label">Isi Artikel</label>
                                <textarea name="content" class="form-control" rows="8" placeholder="Masukkan isi lengkap artikel" required>{{ old('content', $article->content) }}</textarea>
                                @error('content')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Gambar --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Gambar Artikel</label>

                                @if ($article->image)
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                            class="img-fluid rounded"
                                            style="width: 250px; height: 150px; object-fit: cover;">
                                    </div>
                                @endif

                                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">

                                <small class="text-muted">
                                    Kosongkan jika tidak ingin mengganti gambar. Format JPG, JPEG, PNG, atau WEBP. Maksimal
                                    2 MB.
                                </small>

                                @error('image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status Artikel</label>
                                <select name="status" class="form-select" required>
                                    <option value="Draft"
                                        {{ old('status', $article->status) == 'Draft' ? 'selected' : '' }}>
                                        Draft
                                    </option>
                                    <option value="Published"
                                        {{ old('status', $article->status) == 'Published' ? 'selected' : '' }}>
                                        Published
                                    </option>
                                </select>

                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <hr>

                        {{-- Tombol --}}
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i>
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">
                                Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
