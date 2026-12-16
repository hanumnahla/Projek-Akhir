<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Log;
use App\Services\TicketIssuanceService;
use Throwable;

class TicketController extends Controller
{
    
    public function index()
    {
        $tikets = DB::table('registrations')
            ->join('events', 'registrations.event_id', '=', 'events.id')
            ->leftJoin('tickets', 'registrations.id', '=', 'tickets.registration_id')
            ->leftJoin('payments', 'registrations.id', '=', 'payments.registration_id')
            ->where('registrations.user_id', Auth::id())
            ->select(
                'registrations.id',
                'registrations.registration_code',
                'registrations.registration_status',
                'registrations.registered_at',
                'events.name as nama_event',
                'events.event_date as tanggal_event',
                'events.location as lokasi',
                'tickets.ticket_code',
                'tickets.qr_code',
                'tickets.ticket_status',
                'payments.amount as total',
                'payments.payment_method as metode_pembayaran',
                'payments.payment_status'
            )
            ->orderByDesc('registrations.registered_at')
            ->orderByDesc('tickets.id')
            ->get();

        return view('landing.tiket', compact('tikets'));
    }


    public function beli($id)
    {
        $eventData = DB::table('events')
            ->leftJoin('categories', 'events.category_id', '=', 'categories.id')
            ->where('events.id', $id)
            ->where('events.status', 'Published')
            ->select(
                'events.*',
                'categories.name as category_name'
            )
            ->first();

        abort_if(!$eventData, 404);

        // Menghitung tiket yang sudah diterbitkan
        $terjual = DB::table('tickets')
            ->join('registrations', 'tickets.registration_id', '=', 'registrations.id')
            ->where('registrations.event_id', $id)
            ->count();

        $sisa = max(0, (int) $eventData->quota - $terjual);
        $maks = $sisa;

        /** @var array<string, mixed> $event */
        $event = [
            'id' => $eventData->id,
            'judul' => $eventData->name,
            'kategori' => $eventData->category_name ?? 'EVENT',
            'gambar' => $eventData->poster
                ? 'storage/' . $eventData->poster
                : 'landing/assets/img/blog/inner_b1.jpg',
            'tanggal' => $eventData->event_date,
            'jam' => $eventData->start_time,
            'harga' => $eventData->price,
            'penyelenggara' => $eventData->organizer,
        ];

        // Membuat gambar SVG cadangan
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600">
        <defs>
            <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#16264c"/>
                <stop offset="1" stop-color="#e5156b"/>
            </linearGradient>
        </defs>
        <rect width="800" height="600" fill="url(#g)"/>
        <text x="400" y="310" font-size="42" font-family="Arial,sans-serif"
            font-weight="bold" fill="#ffffff" text-anchor="middle">'
            . htmlspecialchars(strtoupper($event['kategori']), ENT_XML1, 'UTF-8') .
            '</text>
    </svg>';

        $cadangan = 'data:image/svg+xml;base64,' . base64_encode($svg);

        // Menentukan jenis tiket
        $berbayar = $event['harga'] > 0;

        return view('landing.beli-tiket', compact(
            'event',
            'sisa',
            'maks',
            'cadangan',
            'berbayar',
        ));
    }



    public function store(Request $request, MidtransService $midtrans)
    {
        $validated = $request->validate([
            'event_id' => 'required|integer|exists:events,id',
            'jumlah' => 'required|integer|min:1',
            'nama_pemesan' => 'required|string|max:255',
            'email_pemesan' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'no_identitas' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'notif_wa' => 'nullable|boolean',
        ]);

        $event = DB::table('events')
            ->where('id', $validated['event_id'])
            ->where('status', 'Published')
            ->first();

        abort_if(!$event, 404);

        $userId = Auth::id();
        $jumlah = (int) $validated['jumlah'];

        // Cari registrasi lama milik peserta untuk event yang sama.
        $existing = DB::table('registrations')
            ->where('user_id', $userId)
            ->where('event_id', $event->id)
            ->first();

        // Peserta yang sudah disetujui tidak boleh mendaftar ulang.
        if ($existing && $existing->registration_status === 'Approved') {
            return back()->withInput()->withErrors([
                'payment' => 'Kamu sudah terdaftar pada event ini.',
            ]);
        }

        // Registrasi lama hanya dapat digunakan kembali jika belum memiliki tiket.
        if (
            $existing && DB::table('tickets')
                ->where('registration_id', $existing->id)
                ->exists()
        ) {
            return back()->withInput()->withErrors([
                'payment' => 'Registrasi ini sudah memiliki tiket.',
            ]);
        }

        if (
            $existing && !in_array(
                $existing->registration_status,
                ['Pending', 'Rejected']
            )
        ) {
            return back()->withInput()->withErrors([
                'payment' => 'Status registrasi tidak memungkinkan untuk checkout ulang.',
            ]);
        }

        // Hitung kuota tanpa menghitung registrasi lama milik peserta ini.
        $terpesanQuery = DB::table('registrations')
            ->where('event_id', $event->id)
            ->whereIn('registration_status', ['Pending', 'Approved']);

        if ($existing) {
            $terpesanQuery->where('id', '!=', $existing->id);
        }

        $terpesan = $terpesanQuery->sum('jumlah_tiket');
        $sisa = max(0, (int) $event->quota - (int) $terpesan);

        if ($jumlah > $sisa) {
            return back()->withInput()->withErrors([
                'jumlah' => 'Maaf, jumlah tiket yang tersedia tidak mencukupi.',
            ]);
        }

        // Hitung harga di server.
        $subtotal = (int) $event->price * $jumlah;
        $pajak = (int) round($subtotal * 0.10);
        $admin = (int) round($subtotal * 0.05);
        $total = $subtotal + $pajak + $admin;

        $berbayar = $total > 0;
        $metodePembayaran = $berbayar ? 'Midtrans Snap' : null;
        $registrationCode = $existing
            ? $existing->registration_code
            : 'REG' . strtoupper(Str::random(12));

        $invoiceNumber = 'INV' . now()->format('ymdHis')
            . strtoupper(Str::random(5));

        // Buat registrasi baru atau perbarui registrasi lama.
        if ($existing) {
            $registrationId = $existing->id;

            DB::table('registrations')
                ->where('id', $registrationId)
                ->update([
                    'nama_pemesan' => $validated['nama_pemesan'],
                    'email_pemesan' => $validated['email_pemesan'],
                    'no_hp' => $validated['no_hp'],
                    'no_identitas' => $validated['no_identitas'],
                    'tanggal_lahir' => $validated['tanggal_lahir'],
                    'jenis_kelamin' => $validated['jenis_kelamin'],
                    'jumlah_tiket' => $jumlah,
                    'registration_status' => $berbayar ? 'Pending' : 'Approved',
                    'updated_at' => now(),
                ]);
        } else {
            $registrationId = DB::table('registrations')->insertGetId([
                'user_id' => $userId,
                'event_id' => $event->id,
                'nama_pemesan' => $validated['nama_pemesan'],
                'email_pemesan' => $validated['email_pemesan'],
                'no_hp' => $validated['no_hp'],
                'no_identitas' => $validated['no_identitas'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'jumlah_tiket' => $jumlah,
                'registration_code' => $registrationCode,
                'registration_status' => $berbayar ? 'Pending' : 'Approved',
                'registered_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Tiket gratis langsung diterbitkan.
        // Tiket gratis langsung diterbitkan beserta QR Code.
        if (!$berbayar) {
            try {
                app(TicketIssuanceService::class)
                    ->issueForRegistration($registrationId);

                return redirect()->route('tiket.index')
                    ->with('success', 'Pendaftaran berhasil. Tiket dan QR Code sudah diterbitkan.');

            } catch (Throwable $e) {
                Log::error('Penerbitan tiket gratis gagal', [
                    'registration_id' => $registrationId,
                    'message' => $e->getMessage(),
                ]);

                return back()->withInput()->withErrors([
                    'payment' => 'Penerbitan tiket gagal. Silakan hubungi administrator.',
                ]);
            }
        }

        // Perbarui pembayaran lama atau buat pembayaran baru.
        $payment = DB::table('payments')
            ->where('registration_id', $registrationId)
            ->first();

        $paymentData = [
            'order_id' => $invoiceNumber,
            'snap_token' => null,
            'transaction_id' => null,
            'payment_url' => null,
            'amount' => $total,
            'payment_method' => $metodePembayaran,
            'payment_status' => 'Pending',
            'updated_at' => now(),
        ];

        if ($payment) {
            DB::table('payments')
                ->where('id', $payment->id)
                ->update($paymentData);
        } else {
            $paymentData['registration_id'] = $registrationId;
            $paymentData['created_at'] = now();

            DB::table('payments')->insert($paymentData);
        }

        try {
            // Normalisasi nomor HP ke format internasional.
            $nomorHp = preg_replace('/[^0-9]/', '', $validated['no_hp']);

            if (str_starts_with($nomorHp, '0')) {
                $nomorHp = '62' . substr($nomorHp, 1);
            }

            // Rincian item transaksi.
            $items = [
                [
                    'id' => (string) $event->id,
                    'price' => (int) $event->price,
                    'quantity' => $jumlah,
                    'name' => substr($event->name, 0, 50),
                ],
            ];

            if ($pajak > 0) {
                $items[] = [
                    'id' => 'tax',
                    'price' => $pajak,
                    'quantity' => 1,
                    'name' => 'Pajak 10%',
                ];
            }

            if ($admin > 0) {
                $items[] = [
                    'id' => 'admin',
                    'price' => $admin,
                    'quantity' => 1,
                    'name' => 'Biaya Admin 5%',
                ];
            }

            $params = [
                'transaction_details' => [
                    'order_id' => $invoiceNumber,
                    'gross_amount' => (int) $total,
                ],

                'item_details' => $items,

                'customer_details' => [
                    'first_name' => $validated['nama_pemesan'],
                    'email' => $validated['email_pemesan'],
                    'phone' => $nomorHp,
                ],

                'callbacks' => [
                    'finish' => route('tiket.index'),
                ],
            ];

            // Membuat transaksi Midtrans Snap.
            $response = $midtrans->createTransaction($params);

            $snapToken = $response->token;
            $redirectUrl = $response->redirect_url;

            if (!$snapToken || !$redirectUrl) {
                throw new \RuntimeException('Respons Snap tidak lengkap.');
            }

            // Simpan token dan URL pembayaran.
            DB::table('payments')
                ->where('registration_id', $registrationId)
                ->update([
                    'snap_token' => $snapToken,
                    'payment_url' => $redirectUrl,
                    'updated_at' => now(),
                ]);

            return redirect()->away($redirectUrl);

        } catch (Throwable $e) {
            Log::error('Midtrans Snap Error', [
                'registration_id' => $registrationId,
                'message' => $e->getMessage(),
            ]);

            return back()->withInput()->withErrors([
                'payment' => 'Gagal menghubungkan pembayaran ke Midtrans. Silakan coba kembali.',
            ]);
        }

    }

}
