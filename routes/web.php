
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\MidtransWebhookController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\PesertaController;
use App\Http\Controllers\Admin\TiketController;
use App\Http\Controllers\Admin\PanitiaController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PenggunaController;

use App\Http\Controllers\Landing\DashboardController as LandingDashboardController;
use App\Http\Controllers\Landing\TicketController;
use App\Http\Controllers\Landing\EventController as LandingEventController;
use App\Http\Controllers\Landing\DetailEventController;
use App\Http\Controllers\Landing\BlogController;
use App\Http\Controllers\Landing\ContactController;


// ============================================================
// LANDING PAGE
// ============================================================

Route::get('/', [LandingDashboardController::class, 'index'])
    ->name('landing');

Route::get('/events', [LandingEventController::class, 'index'])
    ->name('events.index');

Route::get('/detail-event', [DetailEventController::class, 'index'])
    ->name('events.detail');

Route::view('/about', 'landing.about')
    ->name('about');

Route::get('/kontak', function () {
    return view('landing.contact');
})->name('contact.index');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');


// ============================================================
// AUTHENTICATION
// ============================================================

        // LOGIN SEMUA ROLE
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // REGISTER PESERTA
    Route::get('/landing/auth/register', function () {
        return view('landing.auth.register');
    })->name('landing.register');

    Route::post('/landing/auth/register', [RegisterController::class, 'store'])
        ->name('landing.register.process');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

// ============================================================
// DASHBOARD ADMIN
// ============================================================

Route::middleware(['auth', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ======================================
        // DASHBOARD
        // ======================================

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // ======================================
        // MANAJEMEN PESERTA
        // ======================================

        Route::get('/participants', [PesertaController::class, 'index'])
            ->name('participants.index');

        Route::get('/participants/{id}', [PesertaController::class, 'show'])
            ->whereNumber('id')
            ->name('participants.show');

        Route::delete('/participants/{id}', [PesertaController::class, 'destroy'])
            ->whereNumber('id')
            ->name('participants.destroy');


        // ======================================
        // MANAJEMEN TIKET
        // ======================================

        // Daftar tiket
        Route::get('/tickets', [TiketController::class, 'index'])
            ->name('tickets.index');

        // Form tambah tiket
        Route::get('/tickets/create', [TiketController::class, 'create'])
            ->name('tickets.create');

        // Simpan tiket
        Route::post('/tickets', [TiketController::class, 'store'])
            ->name('tickets.store');

        // Detail tiket
        Route::get('/tickets/{id}', [TiketController::class, 'show'])
            ->whereNumber('id')
            ->name('tickets.show');

        // Form edit tiket
        Route::get('/tickets/{id}/edit', [TiketController::class, 'edit'])
            ->whereNumber('id')
            ->name('tickets.edit');

        // Update tiket
        Route::put('/tickets/{id}', [TiketController::class, 'update'])
            ->whereNumber('id')
            ->name('tickets.update');

        // Hapus tiket
        Route::delete('/tickets/{id}', [TiketController::class, 'destroy'])
            ->whereNumber('id')
            ->name('tickets.destroy');

        // MANAJEMEN PANITIA
        Route::get('/panitia', [PanitiaController::class, 'index'])
            ->name('panitia.index');

        Route::get('/panitia/create', [PanitiaController::class, 'create'])
            ->name('panitia.create');

        Route::post('/panitia', [PanitiaController::class, 'store'])
            ->name('panitia.store');

        Route::get('/panitia/{id}/edit', [PanitiaController::class, 'edit'])
            ->whereNumber('id')
            ->name('panitia.edit');

        Route::put('/panitia/{id}', [PanitiaController::class, 'update'])
            ->whereNumber('id')
            ->name('panitia.update');

        Route::delete('/panitia/{id}', [PanitiaController::class, 'destroy'])
            ->whereNumber('id')
            ->name('panitia.destroy');

        Route::get('/panitia/{id}', [PanitiaController::class, 'show'])
            ->whereNumber('id')
            ->name('panitia.show');

        // PENUGASAN PANITIA
        Route::get('/penugasan-panitia', [PanitiaController::class, 'createAssignment'])
            ->name('panitia.assignments.create');

        Route::post('/penugasan-panitia', [PanitiaController::class, 'storeAssignment'])
            ->name('panitia.assignments.store');

        Route::delete('/panitia/{userId}/event/{eventId}', [PanitiaController::class, 'destroyAssignment'])
            ->whereNumber('userId')
            ->whereNumber('eventId')
            ->name('panitia.assignments.destroy');


        // ======================================
        // MANAJEMEN EVENT
        // ======================================

        Route::get('/events', [EventController::class, 'index'])
            ->name('events.index');

        Route::get('/events/category/{category}', [EventController::class, 'category'])
            ->name('events.category');

        Route::resource('events', EventController::class)
            ->except(['index']);
            

        // ================================
        // TRANSAKSI - PESANAN
        // ================================
        Route::get('/transaksi/pesanan', [TransaksiController::class, 'pesanan'])
            ->name('transaksi.pesanan.index');

        Route::get('/transaksi/pesanan/{id}', [TransaksiController::class, 'showPesanan'])
            ->whereNumber('id')
            ->name('transaksi.pesanan.show');

        Route::put('/transaksi/pesanan/{id}/batalkan', [TransaksiController::class, 'batalkanPesanan'])
            ->whereNumber('id')
            ->name('transaksi.pesanan.cancel');

        
        // ================================
        // TRANSAKSI - PEMBAYARAN
        // ================================
        Route::get('/transaksi/pembayaran', [TransaksiController::class, 'pembayaran'])
            ->name('transaksi.pembayaran.index');

        Route::get('/transaksi/pembayaran/{id}', [TransaksiController::class, 'showPembayaran'])
            ->whereNumber('id')
            ->name('transaksi.pembayaran.show');


        // ================================
        // TRANSAKSI - RIWAYAT
        // ================================
        Route::get('/transaksi/riwayat', [TransaksiController::class, 'riwayat'])
            ->name('transaksi.riwayat');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])
            ->name('laporan.pdf');

        Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])
            ->name('laporan.excel');


        // ======================================
        // MANAJEMEN USER
        // ======================================

        Route::get('/pengguna', [PenggunaController::class, 'index'])
            ->name('pengguna.index');

        Route::get('/pengguna/create', [PenggunaController::class, 'create'])
            ->name('pengguna.create');

        Route::post('/pengguna', [PenggunaController::class, 'store'])
            ->name('pengguna.store');

        Route::get('/pengguna/{id}/edit', [PenggunaController::class, 'edit'])
            ->whereNumber('id')
            ->name('pengguna.edit');

        Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])
            ->whereNumber('id')
            ->name('pengguna.update');

        Route::patch('/pengguna/{id}/status', [PenggunaController::class, 'toggleStatus'])
            ->whereNumber('id')
            ->name('pengguna.status');

        Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])
            ->whereNumber('id')
            ->name('pengguna.destroy');




        // ======================================
        // MANAJEMEN KATEGORI
        // ======================================

        Route::resource('categories', CategoryController::class);

        Route::get('/categories/{category}/subcategories', [CategoryController::class, 'subcategories'])
            ->name('categories.subcategories');


        // ======================================
        // MANAJEMEN ARTIKEL
        // ======================================

        Route::resource('articles', ArticleController::class)
            ->except(['show']);

    });


// ============================================================
// DASHBOARD PANITIA
// ============================================================

Route::middleware(['auth', 'role:Panitia'])
    ->prefix('panitia')
    ->name('panitia.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return 'Dashboard Panitia';
        })->name('dashboard');

    });


// ============================================================
// DASHBOARD PESERTA
// ============================================================

Route::middleware(['auth', 'role:Peserta'])
    ->prefix('peserta')
    ->name('peserta.')
    ->group(function () {

        Route::get('/', [LandingDashboardController::class, 'home'])
            ->name('landing');

    });



// ============================================================
// TIKET DAN PEMBAYARAN PESERTA
// ============================================================

        Route::middleware(['auth', 'role:Peserta'])
            ->group(function () {

        // Halaman Tiket Saya
        Route::get('/tiket', [TicketController::class, 'index'])
            ->name('tiket.index');

        // Alias URL lama
        Route::get('/status-pendaftaran', [TicketController::class, 'index'])
            ->name('tiket.status');

        // Beli Tiket
        Route::get('/beli-tiket/{id}', [TicketController::class, 'beli'])
            ->name('tiket.beli');

        // Simpan Pembelian Tiket
        Route::post('/beli-tiket', [TicketController::class, 'store'])
            ->name('tiket.store');
    });



// ============================================================
// BLOG
// ============================================================

Route::get('/blog', [BlogController::class, 'index'])
    ->name('blog.index');

Route::get('/blog/{slug}', [BlogController::class, 'detail'])
    ->name('blog.detail');


// ============================================================
// MIDTRANS WEBHOOK
// ============================================================

Route::post('/midtrans/notification', [
    MidtransWebhookController::class,
    'handle'
])->name('midtrans.notification');
