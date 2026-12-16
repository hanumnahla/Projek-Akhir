@extends('admin.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <h4 class="page-title">Informasi Transaksi</h4>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body text-center py-5">
        <i class="ti ti-info-circle fs-1 text-info"></i>

        <h4 class="mt-3">Pengelolaan melalui proses checkout</h4>

        <p class="text-muted">
            Data pesanan dan pembayaran dibuat melalui proses pemesanan
            tiket peserta. Admin dapat memeriksa dan memverifikasi
            transaksi melalui menu Transaksi.
        </p>

        <a href="{{ route('admin.transaksi.pesanan.index') }}"
           class="btn btn-primary">
            Kembali ke Pesanan
        </a>
    </div>
</div>

@endsection