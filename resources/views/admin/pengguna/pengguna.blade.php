
@extends('admin.layouts.app')
@section('content')
        {{-- JUDUL --}}
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="float-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Manajemen User</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Manajemen User</h4>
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

        {{-- RINGKASAN --}}
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-1">Total Admin</p>
                        <h3 class="mb-0">
                            {{ number_format($totalAdmin) }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-1">Total Panitia</p>
                        <h3 class="mb-0">
                            {{ number_format($totalPanitia) }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL USER --}}
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h4 class="card-title mb-1">Daftar Pengguna</h4>
                        <p class="text-muted mb-0">
                            Mengelola akun Admin dan Panitia.
                        </p>
                    </div>

                    <a href="{{ route('admin.pengguna.create') }}"
                       class="btn btn-primary">
                        <i class="ti ti-plus me-1"></i> Tambah Admin
                    </a>
                </div>
            </div>

            <div class="card-body">

                {{-- PENCARIAN DAN FILTER --}}
                <form action="{{ route('admin.pengguna.index') }}"
                      method="GET"
                      class="row align-items-end mb-4">

                    <div class="col-md-5 mb-2">
                        <label class="form-label">Cari Pengguna</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Nama, email, atau username..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-label">Filter Role</label>
                        <select name="role" class="form-select">
                            <option value="">Semua Role</option>
                            <option value="Admin" {{ request('role') == 'Admin' ? 'selected' : '' }}>
                                Admin
                            </option>
                            <option value="Panitia" {{ request('role') == 'Panitia' ? 'selected' : '' }}>
                                Panitia
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-search me-1"></i> Cari
                        </button>

                        <a href="{{ route('admin.pengguna.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>

                {{-- TABEL --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="thead-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($pengguna as $item)
                                <tr>
                                    <td>
                                        {{ $pengguna->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <strong>{{ $item->name }}</strong>
                                    </td>

                                    <td>{{ $item->email }}</td>

                                    <td>{{ $item->username }}</td>

                                    <td>
                                        @if($item->role === 'Admin')
                                            <span class="badge badge-soft-primary">Admin</span>
                                        @else
                                            <span class="badge badge-soft-info">Panitia</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($item->account_status === 'Aktif')
                                            <span class="badge badge-soft-success">Aktif</span>
                                        @else
                                            <span class="badge badge-soft-danger">Nonaktif</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center gap-2">

                                            {{-- EDIT --}}
                                            <a href="{{ route('admin.pengguna.edit', $item->id) }}"
                                               class="btn btn-sm btn-warning"
                                               title="Edit">
                                                <i class="ti ti-edit"></i>
                                            </a>

                                            {{-- AKTIF / NONAKTIF --}}
                                            @if($item->id !== auth()->id())
                                                <form action="{{ route('admin.pengguna.status', $item->id) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-sm {{ $item->account_status === 'Aktif' ? 'btn-secondary' : 'btn-success' }}"
                                                            title="{{ $item->account_status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                            onclick="return confirm('Yakin ingin mengubah status akun ini?')">
                                                        <i class="ti {{ $item->account_status === 'Aktif' ? 'ti-lock' : 'ti-lock-open' }}"></i>
                                                    </button>
                                                </form>

                                                {{-- HAPUS --}}
                                                <form action="{{ route('admin.pengguna.destroy', $item->id) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-danger"
                                                            title="Hapus"
                                                            onclick="return confirm('Yakin ingin menghapus akun {{ $item->name }}?')">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="ti ti-users fs-1 text-muted"></i>
                                        <p class="text-muted mb-0">
                                            Data pengguna tidak ditemukan.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="d-flex justify-content-end mt-3">
                    {{ $pengguna->links() }}
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
