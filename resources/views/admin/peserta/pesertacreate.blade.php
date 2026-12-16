
@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="page-title-box">
        <h4 class="page-title">Tambah Peserta</h4>
    </div>

    <div class="card">
        <div class="card-body text-center py-5">

            <i class="ti ti-user-plus fs-1 text-primary"></i>

            <h4 class="mt-3">
                Peserta Dibuat Melalui Pendaftaran
            </h4>

            <p class="text-muted">
                Data peserta tidak dapat ditambahkan secara manual
                melalui halaman admin.
            </p>

            <p class="text-muted">
                Peserta akan otomatis muncul ketika pengguna
                melakukan registrasi atau pemesanan tiket event
                melalui sistem.
            </p>

            <a href="{{ route('admin.participants.index') }}"
               class="btn btn-primary mt-3">

                <i class="ti ti-arrow-left"></i>
                Kembali ke Daftar Peserta

            </a>

        </div>
    </div>

</div>

@endsection
