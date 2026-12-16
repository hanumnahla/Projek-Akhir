
@extends('admin.layouts.app')

@section('content')

    {{-- PAGE TITLE --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="#">Sistem Event</a>
                        </li>
                        <li class="breadcrumb-item active">Panitia</li>
                    </ol>
                </div>
                <h4 class="page-title">Panitia</h4>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DAFTAR PANITIA --}}
    <div class="row">
        <div class="col-12">
            <div class="card">

                {{-- CARD HEADER --}}
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Daftar Panitia</h4>
                        </div>

                        <div class="col-auto">
                            <a href="{{ route('admin.panitia.assignments.create') }}"
                               class="btn btn-outline-primary btn-sm me-2">
                                <i class="ti ti-clipboard-check me-1"></i>
                                Tugaskan Panitia
                            </a>

                            <a href="{{ route('admin.panitia.create') }}"
                               class="btn btn-primary btn-sm">
                                <i class="ti ti-plus me-1"></i>
                                Tambah Panitia
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">

                    {{-- PENCARIAN --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <form action="{{ route('admin.panitia.index') }}" method="GET">
                                <div class="input-group" style="max-width: 400px;">
                                    <input type="search"
                                           name="search"
                                           class="form-control"
                                           placeholder="Cari nama, email, username, atau no. HP..."
                                           value="{{ request('search') }}">

                                    <button class="btn btn-primary" type="submit">
                                        <i class="ti ti-search"></i>
                                    </button>

                                    @if(request('search'))
                                        <a href="{{ route('admin.panitia.index') }}"
                                           class="btn btn-secondary">
                                            Reset
                                        </a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- TABEL PANITIA --}}
                    <div class="table-responsive browser_users">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Panitia</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Event yang Ditangani</th>
                                    <th>Status Akun</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($panitias as $key => $panitia)
                                    <tr>
                                        <td>{{ $panitias->firstItem() + $key }}</td>

                                        <td>
                                            <span class="fw-semibold">
                                                {{ $panitia->name }}
                                            </span>
                                            <br>
                                            <small class="text-muted">
                                                {{ '@' . $panitia->username }}
                                            </small>
                                        </td>

                                        <td>{{ $panitia->email }}</td>

                                        <td>{{ $panitia->mobile_number ?? '-' }}</td>

                                        <td>
                                            @forelse($panitia->committeeEvents as $event)
                                                <span class="badge badge-soft-primary mb-1">
                                                    {{ $event->name }}
                                                </span>
                                            @empty
                                                <span class="text-muted">
                                                    Belum ditugaskan
                                                </span>
                                            @endforelse
                                        </td>

                                        <td>
                                            @if($panitia->account_status === 'Aktif')
                                                <span class="badge badge-soft-success">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="badge badge-soft-secondary">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        {{-- AKSI --}}
                                        <td class="text-center">

                                            <a href="{{ route('admin.panitia.show', $panitia->id) }}"
                                               class="me-1"
                                               title="Detail">
                                                <i class="ti ti-eye text-info font-18"></i>
                                            </a>

                                            <a href="{{ route('admin.panitia.assignments.create', ['panitia_id' => $panitia->id]) }}"
                                               class="me-1"
                                               title="Tugaskan Event">
                                                <i class="ti ti-clipboard-check text-success font-18"></i>
                                            </a>

                                            <a href="{{ route('admin.panitia.edit', $panitia->id) }}"
                                               class="me-1"
                                               title="Edit">
                                                <i class="ti ti-edit text-warning font-18"></i>
                                            </a>

                                            <form action="{{ route('admin.panitia.destroy', $panitia->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus akun panitia ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-link p-0 border-0"
                                                        title="Hapus">
                                                    <i class="ti ti-trash text-danger font-18"></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="ti ti-users fs-1 text-muted"></i>
                                            <p class="text-muted mb-0">
                                                Data panitia belum tersedia.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    <div class="d-flex justify-content-end mt-3">
                        {{ $panitias->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
