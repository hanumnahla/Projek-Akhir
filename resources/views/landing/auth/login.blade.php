
@extends('landing.auth.layout')

@section('title', 'Login - Eventes')

@section('content')

<main>
    <div class="navbar-dark-backdrop"></div>

    <section class="auth-split-wrapper">
        <div class="container">
            <div class="auth-split-card">
                <div class="row no-gutters">

                    {{-- Bagian Informasi --}}
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="auth-side-banner">
                            <div>
                                <span style="display:inline-block;background:rgba(255,255,255,0.15);padding:5px 12px;border-radius:999px;font-size:12px;font-weight:700;margin-bottom:16px;">
                                    EVENTES MEMBER
                                </span>

                                <h3>Selamat Datang di Eventes!</h3>

                                <p>
                                    Masuk ke akunmu untuk mengakses sistem
                                    informasi manajemen event sesuai hak akses.
                                </p>

                                <ul class="auth-perks">
                                    <li><i class="fas fa-check-circle"></i> Kelola dan ikuti event</li>
                                    <li><i class="fas fa-check-circle"></i> Kelola peserta dan tiket</li>
                                    <li><i class="fas fa-check-circle"></i> Pantau aktivitas event</li>
                                </ul>
                            </div>

                            <small style="color:rgba(255,255,255,0.65);">
                                &copy; {{ date('Y') }} Eventes. Semua hak dilindungi.
                            </small>
                        </div>
                    </div>

                    {{-- Form Login Semua Role --}}
                    <div class="col-lg-7">
                        <div class="auth-form-pane">

                            <h2>Login Akun</h2>

                            <p class="auth-subtitle">
                                Masuk sebagai Admin, Panitia, atau Peserta
                                menggunakan email dan password akunmu.
                            </p>

                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form action="{{ route('login.process') }}" method="POST">
                                @csrf

                                <div class="clean-field-group">
                                    <label class="clean-field-label">Alamat Email</label>

                                    <div class="clean-field-box">
                                        <i class="far fa-envelope"></i>

                                        <input
                                            name="email"
                                            type="email"
                                            class="clean-field-input"
                                            placeholder="nama@email.com"
                                            value="{{ old('email') }}"
                                            required
                                        >
                                    </div>

                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="clean-field-group">
                                    <label class="clean-field-label">Password</label>

                                    <div class="clean-field-box">
                                        <i class="far fa-lock"></i>

                                        <input
                                            name="password"
                                            type="password"
                                            class="clean-field-input"
                                            placeholder="Masukkan password"
                                            required
                                        >
                                    </div>

                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <button type="submit" class="clean-submit-btn">
                                    Masuk
                                </button>
                            </form>

                            <div class="auth-switch-text mt-3">
                                Belum punya akun?
                                <a href="{{ route('landing.register') }}">
                                    Daftar sebagai Peserta
                                </a>
                            </div>

                            <div class="auth-switch-text mt-3">
                                <a href="{{ route('landing') }}">
                                    <i class="fas fa-arrow-left"></i>
                                    Kembali ke halaman utama
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</main>

@endsection
