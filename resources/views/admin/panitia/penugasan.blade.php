
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Penugasan Panitia</h4>
        <a href="{{ route('admin.panitia.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <strong>Form Penugasan Panitia ke Event</strong>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.panitia.assignments.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Panitia</label>
                    <select name="user_id" class="form-select" required>
                        <option value="">-- Pilih Panitia --</option>
                        @foreach ($panitias as $panitia)
                            <option value="{{ $panitia->id }}"
                                {{ old('user_id', $selectedPanitia) == $panitia->id ? 'selected' : '' }}>
                                {{ $panitia->name }} - {{ $panitia->email }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Event</label>
                    <select name="event_id" class="form-select" required>
                        <option value="">-- Pilih Event --</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->id }}"
                                {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Penugasan</label>
                    <input type="date"
                        name="assigned_at"
                        class="form-control"
                        value="{{ old('assigned_at', date('Y-m-d')) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jabatan / Posisi</label>
                    <input type="text"
                        name="position"
                        class="form-control"
                        value="{{ old('position') }}"
                        placeholder="Contoh: Koordinator, Registrasi, Dokumentasi">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Tugas</label>
                    <textarea name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan tugas dan tanggung jawab panitia">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Penugasan
                </button>

                <a href="{{ route('admin.panitia.index') }}" class="btn btn-light">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
