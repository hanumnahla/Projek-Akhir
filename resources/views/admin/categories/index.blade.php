@extends('admin.layouts.app')

@section('title', 'Kelola Kategori')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
                        <i class="ti ti-plus me-1"></i> Tambah Kategori
                    </a>
                </div>

                <h4 class="page-title">Kelola Kategori</h4>
            </div>
        </div>
    </div>

    {{-- Daftar Kategori Utama --}}
    <div class="row">
        @forelse ($categories as $category)
            <div class="col-lg-4 col-md-6">
                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">{{ $category->name }}</h4>
                    </div>

                    <div class="card-body text-center">

                        @if ($category->banner)
                            <img src="{{ asset('storage/' . $category->banner) }}" alt="{{ $category->name }}"
                                class="img-fluid rounded mb-3">
                        @else
                            <i class="ti ti-folder font-36 text-primary mb-3"></i>
                        @endif

                        <p class="text-muted mb-3">
                            {{ $category->description ?? 'Belum ada deskripsi kategori.' }}
                        </p>

                        <p class="text-muted mb-3">
                            {{ $category->subcategories->count() }} Subkategori
                        </p>

                        {{-- Tombol --}}
                        <div class="button-items">

                            {{-- Lihat Subkategori --}}
                            <a href="{{ route('admin.categories.subcategories', $category->id) }}"
                                class="btn btn-primary btn-round">
                                <i class="ti ti-eye me-1"></i>
                                Lihat
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-info btn-round">
                                <i class="ti ti-edit me-1"></i>
                                Edit
                            </a>

                            {{-- Hapus --}}
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-secondary btn-round">
                                    <i class="ti ti-trash me-1"></i>
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        <p class="text-muted mb-0">
                            Belum ada kategori.
                        </p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: @json(session('success')),
                icon: 'success',
                confirmButtonText: 'OK'
            });
        </script>
    @endif

@endsection
