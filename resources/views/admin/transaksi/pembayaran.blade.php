
@extends('admin.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <h4 class="page-title">Pembayaran</h4>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

{{-- RINGKASAN --}}
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-1">Total Pembayaran</p>
                <h4>Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-1">Pembayaran Berhasil</p>
                <h4 class="text-success">
                    Rp {{ number_format($pembayaranBerhasil, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-1">Pembayaran Pending</p>
                <h4 class="text-warning">
                    Rp {{ number_format($pembayaranPending, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-1">Pembayaran Gagal</p>
                <h4 class="text-danger">
                    Rp {{ number_format($pembayaranGagal, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>
</div>

{{-- TABEL --}}
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Daftar Pembayaran</h4>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('admin.transaksi.pembayaran.index') }}">
            <div class="row mb-3">
                <div class="col-md-5 mb-2">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari ID, kode pesanan, atau nama..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-4 mb-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Berhasil" {{ request('status') == 'Berhasil' ? 'selected' : '' }}>Berhasil</option>
                        <option value="Gagal" {{ request('status') == 'Gagal' ? 'selected' : '' }}>Gagal</option>
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <button class="btn btn-primary w-100">
                        <i class="ti ti-search"></i> Cari
                    </button>
                </div>
            </div>

            <a href="{{ route('admin.transaksi.pembayaran.index') }}"
               class="btn btn-sm btn-secondary mb-3">
                Reset Filter
            </a>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>ID Pembayaran</th>
                        <th>Kode Pesanan</th>
                        <th>Nama Pemesan</th>
                        <th>Metode</th>
                        <th>Total Pembayaran</th>
                        <th>Tanggal Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pembayarans as $pembayaran)
                        <tr>
                            <td>{{ $pembayarans->firstItem() + $loop->index }}</td>
                            <td>{{ $pembayaran->id }}</td>
                            <td>{{ $pembayaran->registration->registration_code ?? '-' }}</td>
                            <td>{{ $pembayaran->registration->user->name ?? '-' }}</td>
                            <td>{{ $pembayaran->payment_method ?? '-' }}</td>
                            <td>Rp {{ number_format($pembayaran->amount, 0, ',', '.') }}</td>
                            <td>{{ $pembayaran->created_at?->format('d-m-Y H:i') ?? '-' }}</td>
                            <td>
                                @if($pembayaran->payment_status === 'Approved')
                                    <span class="badge badge-soft-success">Berhasil</span>
                                @elseif($pembayaran->payment_status === 'Rejected')
                                    <span class="badge badge-soft-danger">Gagal</span>
                                @else
                                    <span class="badge badge-soft-warning">Pending</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.transaksi.pembayaran.show', $pembayaran->id) }}"
                                   class="btn btn-sm btn-info"
                                   title="Detail">
                                    <i class="ti ti-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                Belum ada data pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            {{ $pembayarans->links() }}
        </div>
    </div>
</div>

@endsection
