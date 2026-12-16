
@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">

                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Sistem Event
                            </a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.participants.index') }}">
                                Peserta
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            Detail Peserta
                        </li>
                    </ol>
                </div>

                <h4 class="page-title">
                    Detail Peserta
                </h4>

            </div>
        </div>
    </div>

    <div class="row">

        {{-- IDENTITAS PESERTA --}}
        <div class="col-lg-6">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        Identitas Peserta
                    </h4>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <label class="text-muted">
                            Nama Lengkap
                        </label>

                        <h5>
                            {{ $peserta->user->name ?? '-' }}
                        </h5>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">
                            Email
                        </label>

                        <p>
                            {{ $peserta->user->email ?? '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">
                            Nomor HP
                        </label>

                        <p>
                            {{ $peserta->user->mobile_number ?? '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">
                            Kode Pendaftaran
                        </label>

                        <p class="fw-semibold">
                            {{ $peserta->registration_code }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">
                            Tanggal Pendaftaran
                        </label>

                        <p>
                            {{ $peserta->registered_at
                                ? $peserta->registered_at->format('d-m-Y H:i')
                                : '-' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

        {{-- INFORMASI EVENT --}}
        <div class="col-lg-6">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        Informasi Event
                    </h4>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <label class="text-muted">
                            Nama Event
                        </label>

                        <h5>
                            {{ $peserta->event->name ?? '-' }}
                        </h5>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">
                            Tanggal Event
                        </label>

                        <p>
                            {{ $peserta->event && $peserta->event->event_date
                                ? \Carbon\Carbon::parse($peserta->event->event_date)->format('d-m-Y')
                                : '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">
                            Lokasi Event
                        </label>

                        <p>
                            {{ $peserta->event->location ?? '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">
                            Jenis Tiket
                        </label>

                        <p>
                            Belum tersedia pada database saat ini.
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">
                            Kode Tiket
                        </label>

                        <p class="fw-semibold">
                            {{ $peserta->ticket->ticket_code ?? 'Tiket belum diterbitkan' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">
                            Status Tiket
                        </label>

                        @if ($peserta->ticket)

                            @if ($peserta->ticket->ticket_status === 'Active')
                                <span class="badge badge-soft-success">
                                    Aktif
                                </span>
                            @elseif ($peserta->ticket->ticket_status === 'Used')
                                <span class="badge badge-soft-info">
                                    Sudah Digunakan
                                </span>
                            @else
                                <span class="badge badge-soft-danger">
                                    Dibatalkan
                                </span>
                            @endif

                        @else

                            <span class="badge badge-soft-warning">
                                Belum Diterbitkan
                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row">

        {{-- INFORMASI PEMBAYARAN --}}
        <div class="col-lg-6">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        Informasi Pembayaran
                    </h4>
                </div>

                <div class="card-body">

                    @if ($peserta->payment)

                        <div class="mb-3">
                            <label class="text-muted">
                                Nominal Pembayaran
                            </label>

                            <h5>
                                Rp {{ number_format(
                                    $peserta->payment->amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </h5>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted">
                                Metode Pembayaran
                            </label>

                            <p>
                                {{ $peserta->payment->payment_method ?? '-' }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted">
                                Status Pembayaran
                            </label>

                            @if ($peserta->payment->payment_status === 'Approved')

                                <span class="badge badge-soft-success">
                                    Berhasil
                                </span>

                            @elseif ($peserta->payment->payment_status === 'Pending')

                                <span class="badge badge-soft-warning">
                                    Pending
                                </span>

                            @else

                                <span class="badge badge-soft-danger">
                                    Gagal / Ditolak
                                </span>

                            @endif

                        </div>

                        <div class="mb-3">
                            <label class="text-muted">
                                Tanggal Verifikasi
                            </label>

                            <p>
                                {{ $peserta->payment->verified_at
                                    ? $peserta->payment->verified_at->format('d-m-Y H:i')
                                    : '-' }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted">
                                Bukti Pembayaran
                            </label>

                            @if ($peserta->payment->proof)

                                <a
                                    href="{{ asset('storage/' . $peserta->payment->proof) }}"
                                    target="_blank"
                                    class="btn btn-sm btn-primary">

                                    <i class="ti ti-file"></i>
                                    Lihat Bukti Pembayaran

                                </a>

                            @else

                                <p class="text-muted">
                                    Belum ada bukti pembayaran.
                                </p>

                            @endif

                        </div>

                    @else

                        <div class="alert alert-info">
                            Belum terdapat data pembayaran
                            untuk pendaftaran ini.
                        </div>

                    @endif

                </div>

            </div>

        </div>

        {{-- INFORMASI KEHADIRAN --}}
        <div class="col-lg-6">

            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        Informasi Kehadiran
                    </h4>
                </div>

                <div class="card-body">

                    @if (
                        $peserta->attendance &&
                        $peserta->attendance->attendance_status === 'Present'
                    )

                        <div class="mb-3">
                            <label class="text-muted">
                                Status Kehadiran
                            </label>

                            <h5>
                                <span class="badge badge-soft-success">
                                    Hadir
                                </span>
                            </h5>
                        </div>

                    @else

                        <div class="mb-3">
                            <label class="text-muted">
                                Status Kehadiran
                            </label>

                            <h5>
                                <span class="badge badge-soft-warning">
                                    Belum Hadir
                                </span>
                            </h5>
                        </div>

                    @endif

                    <div class="mb-3">
                        <label class="text-muted">
                            Waktu Check-in
                        </label>

                        <p>
                            {{ $peserta->attendance &&
                               $peserta->attendance->checked_in_at
                                ? $peserta->attendance->checked_in_at->format('d-m-Y H:i:s')
                                : '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">
                            Petugas Check-in
                        </label>

                        <p>
                            {{ $peserta->attendance &&
                               $peserta->attendance->checkedInBy
                                ? $peserta->attendance->checkedInBy->name
                                : '-' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted">
                            Catatan
                        </label>

                        <p>
                            {{ $peserta->attendance->notes ?? '-' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="row mb-4">
        <div class="col-12">

            <a
                href="{{ route('admin.participants.index') }}"
                class="btn btn-secondary">

                <i class="ti ti-arrow-left"></i>
                Kembali ke Daftar Peserta

            </a>

        </div>
    </div>

</div>

@endsection
