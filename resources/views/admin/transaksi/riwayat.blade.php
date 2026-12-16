
@extends('admin.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <h4 class="page-title">Riwayat Transaksi</h4>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4 class="card-title">Riwayat Pesanan dan Pembayaran</h4>
        <p class="text-muted mb-0">
            Menampilkan pesanan yang telah berhasil atau dibatalkan.
        </p>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('admin.transaksi.riwayat') }}">
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari kode pesanan atau nama pemesan"
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">
                        <i class="ti ti-search"></i> Cari
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('admin.transaksi.riwayat') }}"
                       class="btn btn-secondary w-100">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Pesanan</th>
                        <th>Nama Pemesan</th>
                        <th>Event</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayats as $riwayat)
                        <tr>
                            <td>{{ $riwayats->firstItem() + $loop->index }}</td>
                            <td>{{ $riwayat->registration_code }}</td>
                            <td>{{ $riwayat->user->name ?? '-' }}</td>
                            <td>{{ $riwayat->event->name ?? '-' }}</td>
                            <td>
                                Rp {{ number_format($riwayat->payment->amount ?? 0, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ $riwayat->registered_at?->format('d-m-Y H:i') ?? '-' }}
                            </td>
                            <td>
                                @if($riwayat->registration_status === 'Approved')
                                    <span class="badge badge-soft-success">Berhasil</span>
                                @else
                                    <span class="badge badge-soft-danger">Batal</span>
                                @endif
                            </td>
                            <td>
                                @if(!$riwayat->payment)
                                    <span class="badge badge-soft-secondary">Belum ada</span>
                                @elseif($riwayat->payment->payment_status === 'Approved')
                                    <span class="badge badge-soft-success">Berhasil</span>
                                @elseif($riwayat->payment->payment_status === 'Rejected')
                                    <span class="badge badge-soft-danger">Gagal</span>
                                @else
                                    <span class="badge badge-soft-warning">Pending</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.transaksi.pesanan.show', $riwayat->id) }}"
                                   class="btn btn-sm btn-info"
                                   title="Detail">
                                    <i class="ti ti-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            {{ $riwayats->links() }}
        </div>
    </div>
</div>

@endsection
