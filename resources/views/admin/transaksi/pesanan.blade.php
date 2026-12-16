
@extends('admin.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <h4 class="page-title">Pesanan Tiket</h4>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-header">
        <h4 class="card-title">Daftar Pesanan</h4>
        <p class="text-muted mb-0">
            Data pesanan berasal dari pendaftaran tiket peserta.
        </p>
    </div>

    <div class="card-body">

        <form method="GET" action="{{ route('admin.transaksi.pesanan.index') }}">
            <div class="row mb-3">
                <div class="col-md-4 mb-2">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari kode pesanan atau nama pemesan"
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3 mb-2">
                    <select name="event_id" class="form-select">
                        <option value="">Semua Event</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}"
                                {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Berhasil" {{ request('status') == 'Berhasil' ? 'selected' : '' }}>Berhasil</option>
                        <option value="Batal" {{ request('status') == 'Batal' ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>

                <div class="col-md-2 mb-2">
                    <button class="btn btn-primary w-100" type="submit">
                        <i class="ti ti-search"></i> Cari
                    </button>
                </div>
            </div>

            <a href="{{ route('admin.transaksi.pesanan.index') }}"
               class="btn btn-sm btn-secondary mb-3">
                Reset Filter
            </a>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Pesanan</th>
                        <th>Nama Pemesan</th>
                        <th>Event</th>
                        <th>Jumlah Tiket</th>
                        <th>Total Harga</th>
                        <th>Tanggal Pesanan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesanans as $pesanan)
                        <tr>
                            <td>{{ $pesanans->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">
                                {{ $pesanan->registration_code }}
                            </td>
                            <td>{{ $pesanan->user->name ?? '-' }}</td>
                            <td>{{ $pesanan->event->name ?? '-' }}</td>
                            <td>{{ $pesanan->ticket ? 1 : 0 }}</td>
                            <td>
                                Rp {{ number_format($pesanan->payment->amount ?? 0, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ $pesanan->registered_at?->format('d-m-Y H:i') ?? '-' }}
                            </td>
                            <td>
                                @if($pesanan->registration_status === 'Approved')
                                    <span class="badge badge-soft-success">Berhasil</span>
                                @elseif($pesanan->registration_status === 'Rejected')
                                    <span class="badge badge-soft-danger">Batal</span>
                                @else
                                    <span class="badge badge-soft-warning">Pending</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('admin.transaksi.pesanan.show', $pesanan->id) }}"
                                   class="btn btn-sm btn-info"
                                   title="Detail">
                                    <i class="ti ti-eye"></i>
                                </a>

                                @if($pesanan->registration_status === 'Pending')
                                    <form action="{{ route('admin.transaksi.pesanan.cancel', $pesanan->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-sm btn-danger" title="Batalkan">
                                            <i class="ti ti-x"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                Belum ada data pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            {{ $pesanans->links() }}
        </div>
    </div>
</div>

@endsection
