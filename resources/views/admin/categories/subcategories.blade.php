@extends('admin.layouts.app')

@section('title', 'Subkategori ' . $category->name)

@section('content')

    {{-- Page Title --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">
                        <i class="ti ti-arrow-left me-1"></i> Kembali
                    </a>
                    
                    <a href="{{ route('admin.categories.create', ['parent_id' => $category->id]) }}"
                        class="btn btn-primary btn-sm">
                        <i class="ti ti-plus me-1"></i> Tambah Subkategori
                    </a>
                </div>

                <h4 class="page-title">Subkategori {{ $category->name }}</h4>
            </div>
        </div>
    </div>

    {{-- Daftar Subkategori --}}
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">Data Subkategori {{ $category->name }}</h4>
                </div>

                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Subkategori</th>
                                    <th width="18%">Tanggal Dibuat</th>
                                    <th width="15%">Jumlah Event</th>
                                    <th width="18%">Total Pendapatan</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($categories as $subcategory)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <strong>{{ $subcategory->name }}</strong>
                                        </td>

                                        <td>
                                            {{ $subcategory->created_at->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            <span class="badge badge-soft-info">
                                                {{ $subcategory->events->count() }} Event
                                            </span>
                                        </td>

                                        <td>
                                            Rp {{ number_format($subcategory->total_pendapatan ?? 0, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('admin.categories.edit', $subcategory->id) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="ti ti-edit"></i>
                                                </a>

                                                <form action="{{ route('admin.categories.destroy', $subcategory->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus subkategori ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            Belum ada subkategori untuk {{ $category->name }}.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection