
@extends('admin.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <h4 class="page-title">Detail Pesanan</h4>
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
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="card-title mb-0">Informasi Pesanan</h4>
        <a href="{{ route('admin.transaksi.pesanan.index') }}"
           class="btn btn-secondary btn-sm">
            Kembali
        </a>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted">Kode Pesanan</label>
                <h5>{{ $pesanan->registration_code }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Tanggal Pemesanan</label>
                <h5>{{ $pesanan->registered_at?->format('d-m-Y H:i') ?? '-' }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Nama Pemesan</label>
                <h5>{{ $pesanan->user->name ?? '-' }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Email</label>
                <h5>{{ $pesanan->user->email ?? '-' }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Nomor HP</label>
                <h5>{{ $pesanan->user->mobile_number ?? '-' }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Event</label>
                <h5>{{ $pesanan->event->name ?? '-' }}</h5>
            </div>
        </div>

        <hr>

        <h5 class="mb-3">Informasi Tiket</h5>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Status Tiket</th>
                        <th>Tanggal Terbit</th>
                    </tr>
                </thead>
                <tbody>
                    @if($pesanan->ticket)
                        <tr>
                            <td>{{ $pesanan->ticket->ticket_code }}</td>
                            <td>{{ $pesanan->ticket->ticket_status }}</td>
                            <td>{{ $pesanan->ticket->issued_at?->format('d-m-Y H:i') ?? '-' }}</td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="3" class="text-center">
                                Tiket belum diterbitkan.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <hr>

        <h5 class="mb-3">Informasi Pembayaran</h5>

        @if($pesanan->payment)
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted">ID Pembayaran</label>
                    <h5>{{ $pesanan->payment->id }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Metode Pembayaran</label>
                    <h5>{{ $pesanan->payment->payment_method ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Nominal</label>
                    <h5>Rp {{ number_format($pesanan->payment->amount, 0, ',', '.') }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Status Pembayaran</label>
                    <h5>{{ $pesanan->payment->payment_status }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Tanggal Verifikasi</label>
                    <h5>{{ $pesanan->payment->verified_at?->format('d-m-Y H:i') ?? '-' }}</h5>
                </div>
            </div>

            @if($pesanan->payment->proof)
                <div class="mt-3">
                    <label class="text-muted d-block mb-2">Bukti Pembayaran</label>
                    <a href="{{ asset('storage/' . $pesanan->payment->proof) }}"
                       target="_blank"
                       rel="noopener">
                        <img src="{{ asset('storage/' . $pesanan->payment->proof) }}"
                             alt="Bukti pembayaran"
                             class="img-thumbnail"
                             style="max-width:300px;">
                    </a>
                </div>
            @else
                <p class="text-muted">Belum ada bukti pembayaran yang diunggah.</p>
            @endif
        @else
            <p class="text-muted">Belum ada data pembayaran untuk pesanan ini.</p>
        @endif

        <hr>

        <div class="row">
            <div class="col-md-6">
                <label class="text-muted">Status Pesanan</label>
                <h4>
                    @if($pesanan->registration_status === 'Approved')
                        <span class="badge badge-soft-success">Berhasil</span>
                    @elseif($pesanan->registration_status === 'Rejected')
                        <span class="badge badge-soft-danger">Batal</span>
                    @else
                        <span class="badge badge-soft-warning">Pending</span>
                    @endif
                </h4>
            </div>

            <div class="col-md-6 text-md-end">
                <label class="text-muted">Total Harga</label>
                <h3>
                    Rp {{ number_format($pesanan->payment->amount ?? 0, 0, ',', '.') }}
                </h3>
            </div>
        </div>
    </div>
</div>

@endsection
