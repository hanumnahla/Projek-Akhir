
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Detail Panitia</h4>
        <div>
            <a href="{{ route('admin.panitia.edit', $panitia->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.panitia.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header"><strong>Informasi Panitia</strong></div>
        <div class="card-body">
            <table class="table">
                <tr><th width="200">Nama</th><td>{{ $panitia->name }}</td></tr>
                <tr><th>Username</th><td>{{ $panitia->username }}</td></tr>
                <tr><th>Email</th><td>{{ $panitia->email }}</td></tr>
                <tr><th>Nomor Telepon</th><td>{{ $panitia->mobile_number ?? '-' }}</td></tr>
                <tr><th>Role</th><td>{{ $panitia->role }}</td></tr>
                <tr>
                    <th>Status Akun</th>
                    <td>
                        <span class="badge {{ $panitia->account_status == 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $panitia->account_status }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Event yang Ditangani</strong>
            <a href="{{ route('admin.panitia.assignments.create', ['panitia_id' => $panitia->id]) }}"
                class="btn btn-primary btn-sm">Tambah Penugasan</a>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Event</th>
                        <th>Jabatan / Posisi</th>
                        <th>Tanggal Penugasan</th>
                        <th>Deskripsi Tugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($panitia->committeeEvents as $index => $event)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $event->name }}</td>
                            <td>{{ $event->pivot->position ?? '-' }}</td>
                            <td>
                                {{ $event->pivot->assigned_at
                                    ? \Carbon\Carbon::parse($event->pivot->assigned_at)->format('d-m-Y')
                                    : '-' }}
                            </td>
                            <td>{{ $event->pivot->description ?? '-' }}</td>
                            <td>
                                <form action="{{ route('admin.panitia.assignments.destroy', [$panitia->id, $event->id]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus penugasan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada event yang ditugaskan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
