<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Payment;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    // =========================
    // DAFTAR PESANAN
    // =========================
    public function pesanan(Request $request)
    {
        $query = Registration::with([
            'user',
            'event',
            'payment',
            'ticket'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('registration_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('status')) {
            $status = $this->registrationStatus($request->status);
            $query->where('registration_status', $status);
        }

        $pesanans = $query->latest('registered_at')
            ->paginate(10)
            ->withQueryString();

        $events = Event::orderBy('name')->get();

        return view('admin.transaksi.pesanan', compact(
            'pesanans',
            'events'
        ));
    }

    // =========================
    // DETAIL PESANAN
    // =========================
    public function showPesanan($id)
    {
        $pesanan = Registration::with([
            'user',
            'event',
            'payment',
            'ticket'
        ])->findOrFail($id);

        return view('admin.transaksi.show', compact('pesanan'));
    }

    // =========================
    // BATALKAN PESANAN
    // =========================
    public function batalkanPesanan($id)
    {
        $pesanan = Registration::with('payment')->findOrFail($id);

        if ($pesanan->registration_status !== 'Pending') {
            return back()->with(
                'error',
                'Hanya pesanan Pending yang dapat dibatalkan melalui menu ini.'
            );
        }

        DB::transaction(function () use ($pesanan) {
            $pesanan->update([
                'registration_status' => 'Rejected'
            ]);

            if ($pesanan->payment &&
                $pesanan->payment->payment_status === 'Pending') {
                $pesanan->payment->update([
                    'payment_status' => 'Rejected'
                ]);
            }
        });

        return redirect()
            ->route('admin.transaksi.pesanan.index')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    // =========================
    // DAFTAR PEMBAYARAN
    // =========================
    public function pembayaran(Request $request)
    {
        $query = Payment::with([
            'registration.user',
            'registration.event'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhereHas('registration', function ($registration) use ($search) {
                        $registration->where(
                            'registration_code',
                            'like',
                            "%{$search}%"
                        )->orWhereHas('user', function ($user) use ($search) {
                            $user->where('name', 'like', "%{$search}%");
                        });
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'payment_status',
                $this->paymentStatus($request->status)
            );
        }

        $pembayarans = $query->latest()->paginate(10)->withQueryString();

        $totalPembayaran = Payment::sum('amount');
        $pembayaranBerhasil = Payment::where('payment_status', 'Approved')->sum('amount');
        $pembayaranPending = Payment::where('payment_status', 'Pending')->sum('amount');
        $pembayaranGagal = Payment::where('payment_status', 'Rejected')->sum('amount');

        return view('admin.transaksi.pembayaran', compact(
            'pembayarans',
            'totalPembayaran',
            'pembayaranBerhasil',
            'pembayaranPending',
            'pembayaranGagal'
        ));
    }

    // =========================
    // DETAIL PEMBAYARAN
    // =========================
    public function showPembayaran($id)
    {
        $pembayaran = Payment::with([
            'registration.user',
            'registration.event'
        ])->findOrFail($id);

        return view(
            'admin.transaksi.pembayaran-show',
            compact('pembayaran')
        );
    }

        // =========================
        // VERIFIKASI PEMBAYARAN
        // =========================
        public function updatePembayaran(Request $request, $id)
        {
            $request->validate([
                'payment_status' => 'required|in:Approved,Rejected'
            ]);

            $pembayaran = Payment::with('registration')->findOrFail($id);

            if ($pembayaran->payment_status !== 'Pending') {
                return back()->with(
                    'error',
                    'Pembayaran ini sudah diverifikasi sebelumnya.'
                );
            }

            DB::transaction(function () use ($request, $pembayaran) {
                $pembayaran->update([
                    'payment_status' => $request->payment_status,
                    'verified_at' => now()
                ]);

                if ($pembayaran->registration) {
                    $pembayaran->registration->update([
                        'registration_status' =>
                            $request->payment_status === 'Approved'
                                ? 'Approved'
                                : 'Rejected'
                    ]);
                }
            });

            return redirect()
                ->route('admin.transaksi.pembayaran.show', $pembayaran->id)
                ->with('success', 'Status pembayaran berhasil diperbarui.');
        }
    // =========================
    // RIWAYAT TRANSAKSI
    // =========================
    public function riwayat(Request $request)
    {
        $query = Registration::with([
            'user',
            'event',
            'payment',
            'ticket'
        ])->whereIn('registration_status', [
            'Approved',
            'Rejected'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('registration_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $riwayats = $query->latest('registered_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi.riwayat', compact('riwayats'));
    }

    private function registrationStatus($status)
    {
        return match ($status) {
            'Berhasil' => 'Approved',
            'Batal' => 'Rejected',
            default => 'Pending',
        };
    }

    private function paymentStatus($status)
    {
        return match ($status) {
            'Berhasil' => 'Approved',
            'Gagal' => 'Rejected',
            default => 'Pending',
        };
    }
}
