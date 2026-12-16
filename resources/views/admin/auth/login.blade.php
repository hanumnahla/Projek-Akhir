 @extends('admin.auth.layout')

@section('title', 'Login - Sistem Informasi Manajemen Event')

@section('content')

<div class="container-md">
    <div class="row vh-100 d-flex justify-content-center">
        <div class="col-12 align-self-center">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mx-auto">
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
                                        Selamat Datang!
                                    </h4>

                                    <p class="text-white mb-0">
                                        Sistem Informasi Manajemen Event
                                    </p>
                                </div>
                            </div>

                            {{-- Form Login --}}
                            <div class="card-body pt-0">

                                <div class="text-center mt-4 mb-3">
                                    <h5 class="fw-semibold">Login Akun</h5>
                                    <p class="text-muted font-13">
                                        Masuk menggunakan akun yang telah terdaftar.
                                    </p>
                                </div>

                                {{-- Pesan Error --}}
                                @if ($errors->any())
                                    <div class="alert alert-danger" role="alert">
                                        <i class="ti ti-alert-circle me-1"></i>
                                        {{ $errors->first() }}
                                    </div>
                                @endif

                                {{-- Pesan Berhasil --}}
                                @if (session('status'))
                                    <div class="alert alert-success" role="alert">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <form action="{{ route('login.process') }}" method="POST" class="my-4">
                                    @csrf

                                    {{-- Email --}}
                                    <div class="form-group mb-3">
                                        <label for="email" class="form-label">
                                            Email
                                        </label>

                                        <input
                                            type="email"
                                            class="form-control"
                                            id="email"
                                            name="email"
                                            placeholder="Masukkan email"
                                            value="{{ old('email') }}"
                                            required
                                            autofocus
                                        >

                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    {{-- Password --}}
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
                                                placeholder="Masukkan password"
                                                required
                                            >

                                            <button
                                                type="button"
                                                class="btn btn-light border"
                                                id="togglePassword"
                                                aria-label="Tampilkan password"
                                            >
                                                <i class="ti ti-eye" id="passwordIcon"></i>
                                            </button>
                                        </div>

                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    {{-- Ingat Saya --}}
                                    <div class="form-group mt-3 mb-3">
                                        <div class="form-check form-switch form-switch-success">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                id="remember"
                                                name="remember"
                                                value="1"
                                            >

                                            <label class="form-check-label" for="remember">
                                                Ingat saya
                                            </label>
                                        </div>
                                    </div>

                                    {{-- Tombol Login --}}
                                    <div class="form-group mb-0">
                                        <div class="d-grid mt-4">
                                            <button type="submit" class="btn btn-primary">
                                                Masuk
                                                <i class="ti ti-login ms-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                {{-- Registrasi Peserta --}}
                                <div class="text-center mt-3 mb-3">
                                    <p class="text-muted font-13 mb-2">
                                        Belum memiliki akun?
                                    </p>

                                    <a href="{{ route('landing.register') }}" class="text-primary fw-semibold">
                                        Daftar sebagai Peserta
                                    </a>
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
        const passwordInput = document.getElementById('userpassword');
        const toggleButton = document.getElementById('togglePassword');
        const passwordIcon = document.getElementById('passwordIcon');

        if (passwordInput && toggleButton && passwordIcon) {
            toggleButton.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';

                passwordInput.type = isPassword ? 'text' : 'password';
                passwordIcon.className = isPassword ? 'ti ti-eye-off' : 'ti ti-eye';
            });
        }
    });
</script>

@endsection