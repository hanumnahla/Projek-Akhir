 @extends('admin.auth.layout')

@section('title', 'Registrasi Peserta')

@section('content')

<div class="container-md">
    <div class="row min-vh-100 d-flex justify-content-center align-items-center py-4">
        <div class="col-12">
            <div class="card-body">
                <div class="row justify-content-center">
                    <div class="col-xl-7 col-lg-8 col-md-10">
                        <div class="card shadow">

                            {{-- Header --}}
                            <div class="card-body auth-header-box">
                                <div class="text-center p-3">
                                    <a href="{{ route('login') }}" class="logo logo-admin">
                                        <img
                                            src="{{ asset('admin/assets/images/logo-sm.png') }}"
                                            height="50"
                                            alt="Logo Unikit"
                                            class="auth-logo"
                                        >
                                    </a>

                                    <h4 class="mt-3 mb-1 fw-semibold text-white font-18">
                                        Buat Akun Peserta
                                    </h4>

                                    <p class="text-white mb-0">
                                        Daftar untuk mulai mengikuti berbagai event menarik.
                                    </p>
                                </div>
                            </div>

                            {{-- Form Registrasi --}}
                            <div class="card-body pt-0">

                                <div class="text-center mt-4 mb-4">
                                    <h5 class="fw-semibold">Registrasi Akun Baru</h5>
                                    <p class="text-muted font-13">
                                        Lengkapi data diri untuk membuat akun peserta.
                                    </p>
                                </div>

                                {{-- Error --}}
                                @if ($errors->any())
                                    <div class="alert alert-danger" role="alert">
                                        <ul class="mb-0 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('landing.register.process') }}" method="POST">
                                    @csrf

                                    <div class="row">

                                        {{-- Nama Lengkap --}}
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="name" class="form-label">
                                                    Nama Lengkap
                                                </label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    id="name"
                                                    name="name"
                                                    placeholder="Masukkan nama lengkap"
                                                    value="{{ old('name') }}"
                                                    required
                                                >

                                                @error('name')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Username --}}
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="username" class="form-label">
                                                    Username
                                                </label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    id="username"
                                                    name="username"
                                                    placeholder="Buat username"
                                                    value="{{ old('username') }}"
                                                    required
                                                >

                                                @error('username')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Email --}}
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="email" class="form-label">
                                                    Email
                                                </label>

                                                <input
                                                    type="email"
                                                    class="form-control"
                                                    id="email"
                                                    name="email"
                                                    placeholder="nama@email.com"
                                                    value="{{ old('email') }}"
                                                    required
                                                >

                                                @error('email')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Nomor HP --}}
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="mobile_number" class="form-label">
                                                    Nomor HP
                                                </label>

                                                <input
                                                    type="tel"
                                                    class="form-control"
                                                    id="mobile_number"
                                                    name="mobile_number"
                                                    placeholder="Contoh: 081234567890"
                                                    value="{{ old('mobile_number') }}"
                                                    required
                                                >

                                                @error('mobile_number')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Password --}}
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="userpassword" class="form-label">
                                                    Password
                                                </label>

                                                <div class="input-group">
                                                    <input
                                                        type="password"
                                                        class="form-control"
                                                        id="userpassword"
                                                        name="password"
                                                        placeholder="Minimal 8 karakter"
                                                        required
                                                    >

                                                    <button
                                                        class="btn btn-light border"
                                                        type="button"
                                                        id="togglePassword"
                                                    >
                                                        <i class="ti ti-eye" id="passwordIcon"></i>
                                                    </button>
                                                </div>

                                                @error('password')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Konfirmasi Password --}}
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="password_confirmation" class="form-label">
                                                    Konfirmasi Password
                                                </label>

                                                <div class="input-group">
                                                    <input
                                                        type="password"
                                                        class="form-control"
                                                        id="password_confirmation"
                                                        name="password_confirmation"
                                                        placeholder="Ulangi password"
                                                        required
                                                    >

                                                    <button
                                                        class="btn btn-light border"
                                                        type="button"
                                                        id="toggleConfirmPassword"
                                                    >
                                                        <i class="ti ti-eye" id="confirmPasswordIcon"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    {{-- Persetujuan --}}
                                    <div class="form-group mt-2 mb-3">
                                        <div class="form-check form-switch form-switch-success">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                id="agreement"
                                                required
                                            >

                                            <label class="form-check-label" for="agreement">
                                                Saya menyetujui pendaftaran sebagai Peserta.
                                            </label>
                                        </div>
                                    </div>

                                    {{-- Tombol Daftar --}}
                                    <div class="form-group mb-0">
                                        <div class="d-grid mt-4">
                                            <button type="submit" class="btn btn-primary">
                                                Daftar Sekarang
                                                <i class="ti ti-user-plus ms-1"></i>
                                            </button>
                                        </div>
                                    </div>

                                </form>

                                {{-- Link Login --}}
                                <div class="text-center mt-4 mb-3">
                                    <p class="text-muted font-13 mb-0">
                                        Sudah memiliki akun?
                                        <a href="{{ route('login') }}" class="text-primary fw-semibold">
                                            Masuk di sini
                                        </a>
                                    </p>
                                </div>

                                <hr>

                                {{-- Footer --}}
                                <div class="text-center text-muted mb-2">
                                    <small>
                                        &copy; {{ date('Y') }} Unikit.
                                        Sistem Informasi Manajemen Event.
                                    </small>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Toggle Password --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function togglePassword(inputId, buttonId, iconId) {
            const input = document.getElementById(inputId);
            const button = document.getElementById(buttonId);
            const icon = document.getElementById(iconId);

            if (!input || !button || !icon) return;

            button.addEventListener('click', function () {
                const showPassword = input.type === 'password';

                input.type = showPassword ? 'text' : 'password';
                icon.className = showPassword ? 'ti ti-eye-off' : 'ti ti-eye';
            });
        }

        togglePassword('userpassword', 'togglePassword', 'passwordIcon');

        togglePassword(
            'password_confirmation',
            'toggleConfirmPassword',
            'confirmPasswordIcon'
        );
    });
</script>

@endsection