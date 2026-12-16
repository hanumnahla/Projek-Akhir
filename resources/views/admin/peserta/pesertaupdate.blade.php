
@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="page-title-box">
        <h4 class="page-title">Update Peserta</h4>
    </div>

    <div class="card">
        <div class="card-body text-center py-5">

            <i class="ti ti-info-circle fs-1 text-info"></i>

            <h4 class="mt-3">
                Pengelolaan Data Peserta
            </h4>

            <p class="text-muted">
                Data peserta terhubung dengan akun pengguna
                dan riwayat pendaftaran event.
            </p>

            <p class="text-muted">
                Pengubahan data identitas dilakukan melalui
                mekanisme pengelolaan akun yang sesuai,
                bukan dengan membuat ulang data peserta.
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
