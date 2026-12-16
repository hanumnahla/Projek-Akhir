@extends('admin.layouts.app')

@section('title', 'Kelola Artikel')

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary btn-sm">
                        <i class="ti ti-plus me-1"></i> Tambah Artikel
                    </a>
                </div>

                <h4 class="page-title">Kelola Artikel</h4>
            </div>
        </div>
    </div>

    {{-- Pesan Berhasil --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Daftar Artikel --}}
    <div class="row">
        @forelse ($articles as $article)
            <div class="col-lg-4 col-md-6">
                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">{{ $article->title }}</h4>
                    </div>

                    <div class="card-body">

                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                class="img-fluid rounded mb-3" style="width: 100%; height: 200px; object-fit: cover;">
                        @else
                            <div class="text-center mb-3">
                                <i class="ti ti-news font-36 text-primary"></i>
                            </div>
                        @endif

                        <p class="text-muted mb-2">
                            <i class="ti ti-category me-1"></i>
                            {{ $article->category }}
                        </p>

                        <p class="text-muted mb-2">
                            <i class="ti ti-user me-1"></i>
                            {{ $article->author?->name ?? 'Tidak diketahui' }}
                        </p>

                        <p class="text-muted mb-3">
                            {{ $article->excerpt ?? 'Belum ada ringkasan artikel.' }}
                        </p>

                        <p class="mb-3">
                            @if ($article->status === 'Published')
                                <span class="badge bg-success">Published</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </p>

                        <p class="text-muted mb-3">
                            <i class="ti ti-calendar me-1"></i>
                            {{ $article->published_at?->format('d M Y') ?? 'Belum dijadwalkan' }}
                        </p>

                        {{-- Tombol --}}
                        <div class="button-items">

                            <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-info btn-round">
                                <i class="ti ti-edit me-1"></i>
                                Edit
                            </a>

                            <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST"
                                class="d-inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">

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
                            Belum ada artikel.
                        </p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $articles->links() }}
    </div>

@endsection
