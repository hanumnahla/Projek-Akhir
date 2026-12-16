@extends('landing.layouts.app')

@section('title', 'Beli Tiket')

@section('content')

    @include('landing.layouts.breadcrumb', [
        'judul' => 'Beli Ticket',
    ])

    <main>
        <section class="pt-90 pb-120" style="background:#f8fafc;">
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <strong>Pembayaran gagal diproses:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($maks < 1)
                    <div class="checkout-card text-center pt-60 pb-60">
                        <h4>Maaf,
                            kuota tiket event ini sudah habis.</h4>
                        <p class="mb-30">Silakan cari event menarik lainnya yang masih tersedia.</p><a
                            href="{{ url('/events') }}" class="btn">Cari Event Lain</a>
                    </div>
                @else
                    {{-- ============================================================
                     TAHAP 1: PILIH TIKET (SPLIT SCREEN)
                     ============================================================ --}} <div id="step-pilih-tiket" class="split-order-box">
                        <div class="row no-gutters">
                            <!-- Kiri: Pilihan Tiket -->
                            <div class="col-lg-6">
                                <div class="ticket-selector-pane">
                                    <div>
                                        <div class="mb-20"><a href="{{ url('/detail-event?id=' . $event['id']) }}"
                                                style="font-size:13px;color:#e5156b;font-weight:700;"><i
                                                    class="fas fa-arrow-left mr-1"></i>Kembali ke Detail Event
                                            </a>
                                            <h4 class="mt-10 mb-1">{{ $event['judul'] }}</h4><small
                                                class="text-muted">Diselenggarakan oleh
                                                <strong>{{ $event['penyelenggara'] }}</strong></small>
                                        </div>
                                        <h6 class="text-uppercase font-weight-bold mb-15"
                                            style="letter-spacing:.5px;color:#475569;">ONLINE SALES </h6><button
                                            type="button" class="reload-stock-btn" onclick="window.location.reload()"><i
                                                class="fas fa-sync-alt mr-1"></i>Muat
                                            Ulang Ketersediaan Tiket
                                            (Sisa: {{ $sisa }}) </button>
                                        <!-- Kartu Jenis Tiket -->
                                        <div class="ticket-option-card has-qty" id="card-tiket">
                                            <h5 class="mb-10 font-weight-bold">
                                                {{ $berbayar ? 'Tiket Reguler' : 'Tiket Gratis' }}</h5>
                                            <ul class="pl-3 mb-15" style="font-size:13px;color:#64748b;">
                                                <li>{{ $berbayar ? 'Harga belum termasuk Pajak 10% & Biaya Admin 5%' : 'Gratis tanpa biaya tambahan apa pun' }}
                                                </li>
                                                <li>Tiket digital dengan kode unik otomatis terbit setelah
                                                    pendaftaran selesai</li>
                                            </ul>
                                            <div style="border-top:1px dashed #cbd5e1;margin:16px 0;"></div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <h4 class="mb-0 font-weight-bold" style="color:#e5156b;">
                                                    {{ $berbayar ? 'Rp ' . number_format($event['harga'], 0, ',', '.') : 'Gratis' }}
                                                </h4>
                                                <div class="d-flex align-items-center"><button type="button"
                                                        class="btn-trash-qty" id="btn-reset-qty" title="Hapus pilihan"><i
                                                            class="far fa-trash-alt"></i></button><select id="pilih-jumlah"
                                                        class="ticket-qty-select">
                                                        <option value="0">Pilih</option>
                                                        @for ($i = 1; $i <= $maks; $i++)
                                                            <option value="{{ $i }}"
                                                                {{ $i === 1 ? 'selected' : '' }}>
                                                                {{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="text-right mt-15"><small style="color:#64748b;">Batas Akhir
                                                    Pembelian:
                                                    {{ \Carbon\Carbon::parse($event['tanggal'])->translatedFormat('d M Y') }}
                                                    &bull;
                                                    {{ $event['jam'] }} WIB </small></div>
                                        </div>
                                        @if ($berbayar)
                                            <div class="checkout-card">
                                                <h4 class="font-weight-bold mb-15">Pembayaran</h4>
                                                <p class="text-muted mb-0">
                                                    Pembayaran akan diproses melalui Midtrans Snap.
                                                    Pilihan metode pembayaran tersedia di halaman pembayaran Midtrans.
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                    <!-- Sticky Bottom Subtotal & Tombol Pesan -->
                                    <div class="sticky-bottom-bar">
                                        <div><small class="d-block text-muted">Subtotal (<span id="txt-qty-step1">1</span>
                                                tiket)</small>
                                            <h4 class="mb-0 font-weight-bold" style="color:#16264c;"
                                                id="txt-subtotal-step1">-</h4>
                                        </div><button type="button" class="btn" id="btn-buka-tnc"><i
                                                class="far fa-ticket-alt"></i>Pesan Sekarang </button>
                                    </div>
                                </div>
                            </div>
                            <!-- Kanan: Poster Event -->
                            <div class="col-lg-6">
                                <div class="poster-preview-pane">
                                    <img src="{{ asset($event['gambar'] ?? 'landing/assets/img/event-default.png') }}"
                                        alt="{{ $event['judul'] }}"
                                        onerror="this.onerror=null;this.src='{{ $cadangan }}';">
                                </div>
                            </div>
                        </div>
                    </div>{{-- ============================================================
                     MODAL SYARAT & KETENTUAN (POPUP SEBELUM KE FORM BIODATA)
                     ============================================================ --}} <div class="tnc-backdrop" id="modal-tnc">
                        <div class="tnc-modal-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="mb-0 font-weight-bold">Syarat dan Ketentuan</h4><button type="button"
                                    id="btn-close-tnc"
                                    style="background:none;border:0;font-size:24px;cursor:pointer;line-height:1;">&times;
                                </button>
                            </div>
                            <div class="tnc-scroll-body">
                                <p class="font-weight-bold text-dark mb-1">PERATURAN UMUM PENYELENGGARAAN EVENT</p>
                                <p>1. Tiket yang sudah dibeli tidak dapat ditukar,
                                    diuangkan kembali (refund),
                                    atau dibatalkan kecuali acara dibatalkan secara resmi oleh pihak penyelenggara.
                                </p>
                                <p>2. Satu tiket berlaku untuk satu orang pemegang tiket dan wajib ditunjukkan saat
                                    proses check-in di lokasi acara.</p>
                                <p>3. Penyelenggara berhak menolak masuk pengunjung yang tidak mematuhi protokol
                                    keamanan dan tata tertib acara.</p>
                            </div>
                            <div class="d-flex justify-content-end align-items-center" style="gap:10px;"><button
                                    type="button" class="btn btn-light border" style="background:#f1f5f9;color:#1e293b;"
                                    id="btn-tolak-tnc">Tidak</button><button type="button" class="btn"
                                    id="btn-setuju-tnc">Ya,
                                    Setuju</button></div>
                        </div>
                    </div>
                    {{-- ============================================================
                     TAHAP 2: FORM DATA PEMESAN & METODE PEMBAYARAN + RINGKASAN
                     ============================================================ --}}
                    <form action="{{ url('/beli-tiket') }}" method="POST" id="step-checkout-form" style="display:none;">
                        @csrf <input type="hidden" name="event_id" value="{{ $event['id'] }}"><input type="hidden"
                            name="jumlah" id="input-jumlah-final" value="1">
                        <div class="mb-20"><button type="button" class="btn" id="btn-kembali-pilih"><i
                                    class="fas fa-arrow-left"></i>Ubah Jumlah Tiket </button></div>
                        <div class="row">
                            <!-- Kolom Kiri: Biodata Pemesan & Metode Pembayaran -->
                            <div class="col-lg-7">
                                <div class="checkout-card">
                                    <h4 class="font-weight-bold mb-20">Detail Pemesan &mdash;
                                        {{ $berbayar ? 'Tiket Reguler' : 'Tiket Gratis' }}</h4>
                                    <div class="row">
                                        <div class="col-md-6 mb-20"><label class="checkout-label">Nama Lengkap
                                                <span>*</span></label><input type="text" name="nama_pemesan"
                                                class="checkout-input"
                                                value="{{ old('nama_pemesan', auth()->user()->name ?? '') }}"
                                                placeholder="Masukkan nama sesuai identitas" required></div>
                                        <div class="col-md-6 mb-20"><label class="checkout-label">Email
                                                <span>*</span></label><input type="email" name="email_pemesan"
                                                class="checkout-input"
                                                value="{{ old('email_pemesan', auth()->user()->email ?? '') }}"
                                                placeholder="E-tiket akan dikirim ke email ini" required></div>
                                        <div class="col-md-6 mb-20"><label class="checkout-label">No.
                                                Handphone <span>*</span></label>
                                            <div class="d-flex"><span
                                                    class="d-inline-flex align-items-center px-3 border rounded-left bg-light font-weight-bold"
                                                    style="font-size:13px;border-right:0!important;">ID+62</span><input
                                                    type="tel" name="no_hp" class="checkout-input"
                                                    style="border-top-left-radius:0;border-bottom-left-radius:0;"
                                                    placeholder="81234567890" required></div>
                                        </div>
                                        <div class="col-md-6 mb-20"><label class="checkout-label">Nomor
                                                Identitas (KTP/KTM/Passport) <span>*</span></label><input type="text"
                                                name="no_identitas" class="checkout-input" placeholder="3374xxxxxxxxxxxx"
                                                required></div>
                                        <div class="col-md-6 mb-20"><label class="checkout-label">Tanggal
                                                Lahir <span>*</span></label><input type="date" name="tanggal_lahir"
                                                class="checkout-input" required></div>
                                        <div class="col-md-6 mb-20"><label class="checkout-label">Jenis
                                                Kelamin <span>*</span></label>
                                            <div class="pt-2"><label class="mr-3" style="cursor:pointer;"><input
                                                        type="radio" name="jenis_kelamin" value="Laki-laki"
                                                        required>Laki-laki</label><label style="cursor:pointer;"><input
                                                        type="radio" name="jenis_kelamin"
                                                        value="Perempuan">Perempuan</label></div>
                                        </div>
                                    </div>
                                </div>{{-- Metode Pembayaran --}} @if ($berbayar)
                                    <div class="checkout-card">
                                        <h4 class="font-weight-bold mb-20">Metode Pembayaran</h4>
                                        @if ($berbayar)
                                            <div class="checkout-card">
                                                <h4 class="font-weight-bold mb-20">Metode Pembayaran</h4>
                                                <p class="text-muted mb-0">
                                                    Pembayaran diproses secara aman melalui Midtrans Snap.
                                                    Pilih metode pembayaran yang tersedia pada halaman checkout.
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            {{-- Penutup Kolom Kiri --}} <!-- Kolom Kanan: Timer & Ringkasan Pesanan -->
                            <div class="col-lg-5">
                                <div class="timer-banner"><span id="countdown-timer"
                                        style="font-size:18px;">15:00</span><span
                                        style="border-left:1px solid #16264c;padding-left:12px;font-size:13px;">Waktu
                                        pemesanan tersisa</span></div>
                                <div class="summary-box">
                                    <h5 class="font-weight-bold mb-20">Ringkasan Pesanan</h5>
                                    <div class="d-flex justify-content-between align-items-start pb-15 mb-15"
                                        style="border-bottom:1px solid #e2e8f0;">
                                        <div style="border-left:3px solid #e5156b;padding-left:10px;">
                                            <strong
                                                class="d-block">{{ $berbayar ? 'Tiket Reguler' : 'Tiket Gratis' }}</strong><small
                                                class="text-muted">{{ $berbayar ? 'Rp ' . number_format($event['harga'], 0, ',', '.') : 'Gratis' }}
                                                x <span id="sum-qty">1</span></small>
                                        </div><strong id="sum-item-price">-</strong>
                                    </div>
                                    <div class="summary-row"><span>Subtotal (<span id="sum-qty-2">1</span>
                                            tiket)</span><span id="sum-subtotal">-</span></div>
                                    <div class="summary-row"><span>Local Tax (10%)</span><span id="sum-tax">-</span>
                                    </div>
                                    <div class="summary-row pb-15" style="border-bottom:1px solid #e2e8f0;">
                                        <span>Biaya Admin
                                            (5%)</span><span id="sum-admin">-</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center my-20">
                                        <h5 class="mb-0 font-weight-bold">Grand Total</h5>
                                        <h4 class="mb-0 font-weight-bold" style="color:#e5156b;" id="sum-grand-total">-
                                        </h4>
                                    </div>
                                    <div class="p-3 rounded mb-20" style="background:#f8fafc;border:1px solid #e2e8f0;">
                                        <label class="d-flex align-items-start mb-0"
                                            style="font-size:12px;cursor:pointer;"><input type="checkbox" name="notif_wa"
                                                value="1" checked class="mt-1 mr-2"><span><strong>Notifikasi
                                                    WhatsApp:</strong>Saya setuju menerima e-tiket dan
                                                informasi pemesanan melalui WhatsApp. </span></label>
                                    </div>
                                    <button type="submit" class="btn w-100 text-center"><i
                                            class="far fa-ticket-alt"></i>{{ $berbayar ? 'Bayar & Dapatkan Tiket' : 'Konfirmasi Pendaftaran' }}
                                    </button>
                                </div>
                            </div>{{-- Penutup Kolom Kanan --}}
                        </div>{{-- Penutup row --}}
                    </form>
                @endif
            </div>
        </section>
    </main>
    <!-- main-area-end -->
    <script>
        (function() {
            var hargaSatuan = {{ (int) $event['harga'] }};
            var selectQty = document.getElementById('pilih-jumlah');
            if (!selectQty) return;

            var formatRp = function(angka) {
                return angka === 0 ? 'Gratis' : 'Rp ' + angka.toLocaleString('id-ID');
            };

            function updateSemuaHarga() {
                var qty = parseInt(selectQty.value, 10) || 0;
                var subtotal = hargaSatuan * qty;
                var pajak = Math.round(subtotal * 0.10);
                var admin = Math.round(subtotal * 0.05);
                var grand = subtotal + pajak + admin;

                // Update Step 1
                document.getElementById('txt-qty-step1').textContent = qty;
                document.getElementById('txt-subtotal-step1').textContent = qty === 0 ? 'Rp 0' : formatRp(subtotal);
                document.getElementById('btn-buka-tnc').disabled = (qty < 1);
                document.getElementById('card-tiket').classList.toggle('has-qty', qty > 0);

                // Update Step 2
                document.getElementById('input-jumlah-final').value = qty;
                document.getElementById('sum-qty').textContent = qty;
                document.getElementById('sum-qty-2').textContent = qty;
                document.getElementById('sum-item-price').textContent = formatRp(subtotal);
                document.getElementById('sum-subtotal').textContent = formatRp(subtotal);
                document.getElementById('sum-tax').textContent = formatRp(pajak);
                document.getElementById('sum-admin').textContent = formatRp(admin);
                document.getElementById('sum-grand-total').textContent = formatRp(grand);
            }

            selectQty.addEventListener('change', updateSemuaHarga);
            document.getElementById('btn-reset-qty').addEventListener('click', function() {
                selectQty.value = '0';
                updateSemuaHarga();
            });
            updateSemuaHarga();

            // Modal Syarat & Ketentuan
            var modalTnc = document.getElementById('modal-tnc');
            var step1 = document.getElementById('step-pilih-tiket');
            var step2 = document.getElementById('step-checkout-form');

                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <strong>Pembayaran gagal diproses:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success mb-4">
                        {{ session('success') }}
                    </div>
                @endif


            document.getElementById('btn-buka-tnc').addEventListener('click', function() {
                modalTnc.classList.add('show');
            });
            document.getElementById('btn-close-tnc').addEventListener('click', function() {
                modalTnc.classList.remove('show');
            });
            document.getElementById('btn-tolak-tnc').addEventListener('click', function() {
                modalTnc.classList.remove('show');
            });

            // Klik "Ya, Setuju" -> pindah ke Form Data Pemesan & Timer
            var timerBerjalan = false;
            document.getElementById('btn-setuju-tnc').addEventListener('click', function() {
                modalTnc.classList.remove('show');
                step1.style.display = 'none';
                step2.style.display = 'block';
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

                if (!timerBerjalan) {
                    timerBerjalan = true;
                    mulaiCountdown(15 * 60);
                }
            });

            document.getElementById('btn-kembali-pilih').addEventListener('click', function() {
                step2.style.display = 'none';
                step1.style.display = 'block';
            });

            // Countdown Timer 15:00
            function mulaiCountdown(detik) {
                var display = document.getElementById('countdown-timer');
                var interval = setInterval(function() {
                    var menit = Math.floor(detik / 60);
                    var sisaDetik = detik % 60;
                    display.textContent =
                        (menit < 10 ? '0' : '') + menit + ':' +
                        (sisaDetik < 10 ? '0' : '') + sisaDetik;

                    if (--detik < 0) {
                        clearInterval(interval);
                        alert('Waktu pemesanan habis. Silakan pilih tiket kembali.');
                        window.location.reload();
                    }
                }, 1000);
            }
        })();
    </script>

@endsection
