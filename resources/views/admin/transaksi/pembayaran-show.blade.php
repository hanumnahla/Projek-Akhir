
@extends('admin.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <h4 class="page-title">Detail Pembayaran</h4>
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
        <h4 class="card-title mb-0">Informasi Pembayaran</h4>
        <a href="{{ route('admin.transaksi.pembayaran.index') }}"
           class="btn btn-secondary btn-sm">
            Kembali
        </a>
    </div>

    <div class="card-body">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted">ID Pembayaran</label>
                <h5>{{ $pembayaran->id }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Kode Pesanan</label>
                <h5>{{ $pembayaran->registration->registration_code ?? '-' }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Nama Pemesan</label>
                <h5>{{ $pembayaran->registration->user->name ?? '-' }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Email</label>
                <h5>{{ $pembayaran->registration->user->email ?? '-' }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Event</label>
                <h5>{{ $pembayaran->registration->event->name ?? '-' }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Metode Pembayaran</label>
                <h5>{{ $pembayaran->payment_method ?? '-' }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Nominal Pembayaran</label>
                <h4>
                    Rp {{ number_format($pembayaran->amount, 0, ',', '.') }}
                </h4>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Tanggal Pembayaran</label>
                <h5>{{ $pembayaran->created_at?->format('d-m-Y H:i') ?? '-' }}</h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Status Pembayaran</label>
                <h5>
                    @if($pembayaran->payment_status === 'Approved')
                        <span class="badge badge-soft-success">Berhasil</span>
                    @elseif($pembayaran->payment_status === 'Rejected')
                        <span class="badge badge-soft-danger">Gagal</span>
                    @else
                        <span class="badge badge-soft-warning">Pending</span>
                    @endif
                </h5>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Tanggal Verifikasi</label>
                <h5>{{ $pembayaran->verified_at?->format('d-m-Y H:i') ?? '-' }}</h5>
            </div>
        </div>

        <hr>

        <h5 class="mb-3">Bukti Pembayaran</h5>

        @if($pembayaran->proof)
            <a href="{{ asset('storage/' . $pembayaran->proof) }}"
               target="_blank"
               rel="noopener">
                <img src="{{ asset('storage/' . $pembayaran->proof) }}"
                     alt="Bukti pembayaran"
                     class="img-thumbnail"
                     style="max-width:300px;">
            </a>
        @else
            <p class="text-muted">
                Tidak ada bukti pembayaran yang tersedia.
            </p>
        @endif

    </div>
</div>

@endsection
