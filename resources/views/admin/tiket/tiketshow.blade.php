
@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    {{-- JUDUL HALAMAN --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Sistem Event</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.tickets.index') }}">Tiket</a>
                        </li>
                        <li class="breadcrumb-item active">Detail Tiket</li>
                    </ol>
                </div>

                <h4 class="page-title">Detail Tiket</h4>
            </div>
        </div>
    </div>

    {{-- INFORMASI TIKET --}}
    <div class="row">
        <div class="col-lg-8">

            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Informasi Jenis Tiket</h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered">

                            <tr>
                                <th width="35%">Nama Tiket</th>
                                <td>{{ $ticket->name }}</td>
                            </tr>

                            <tr>
                                <th>Nama Event</th>
                                <td>{{ $ticket->event->name ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Harga Tiket</th>
                                <td>
                                    @if ($ticket->price <= 0)
                                        <span class="badge badge-soft-success">Gratis</span>
                                    @else
                                        Rp {{ number_format($ticket->price, 0, ',', '.') }}
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th>Kuota Tiket</th>
                                <td>{{ number_format($ticket->quota, 0, ',', '.') }}</td>
                            </tr>

                            <tr>
                                <th>Tiket Terjual</th>
                                <td>{{ number_format($terjual, 0, ',', '.') }}</td>
                            </tr>

                            <tr>
                                <th>Tiket Tersedia</th>
                                <td>{{ number_format($tersedia, 0, ',', '.') }}</td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($tersedia <= 0)
                                        <span class="badge badge-soft-danger">Habis</span>
                                    @else
                                        <span class="badge badge-soft-success">Tersedia</span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $ticket->created_at?->format('d-m-Y H:i') ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Terakhir Diperbarui</th>
                                <td>{{ $ticket->updated_at?->format('d-m-Y H:i') ?? '-' }}</td>
                            </tr>

                        </table>
                    </div>

                    <div class="d-flex gap-2 mt-3">

                        <a href="{{ route('admin.tickets.index') }}"
                           class="btn btn-secondary">
                            <i class="ti ti-arrow-left"></i>
                            Kembali
                        </a>

                        <a href="{{ route('admin.tickets.edit', $ticket->id) }}"
                           class="btn btn-warning">
                            <i class="ti ti-edit"></i>
                            Edit Tiket
                        </a>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
