<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Event;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    /**
     * Menampilkan daftar peserta.
     */
    public function index(Request $request)
    {
        // Mengambil data pendaftaran beserta relasinya
        $query = Registration::with([
            'user',
            'event',
            'ticket',
            'attendance',
            'payment'
        ]);

        // Pencarian nama, email, nomor HP, kode registrasi,
        // dan kode tiket
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('registration_code', 'like', "%{$search}%")

                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('mobile_number', 'like', "%{$search}%");
                    })

                    ->orWhereHas('ticket', function ($ticket) use ($search) {
                        $ticket->where('ticket_code', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan event
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        // Filter berdasarkan status kehadiran
        if ($request->attendance === 'Hadir') {

            $query->whereHas('attendance', function ($attendance) {
                $attendance->where('attendance_status', 'Present');
            });

        } elseif ($request->attendance === 'Belum Hadir') {

            $query->where(function ($q) {
                $q->whereDoesntHave('attendance')
                    ->orWhereHas('attendance', function ($attendance) {
                        $attendance->where('attendance_status', 'Absent');
                    });
            });
        }

        // Data terbaru ditampilkan lebih dahulu
        $pesertas = $query
            ->latest('registered_at')
            ->paginate(10)
            ->withQueryString();

        // Hanya menampilkan event yang mempunyai peserta
        $events = Event::whereHas('registrations')
            ->orderBy('name')
            ->get();

        // Statistik peserta
        $totalPeserta = Registration::count();

        $totalHadir = Registration::whereHas('attendance', function ($q) {
            $q->where('attendance_status', 'Present');
        })->count();

        $totalBelumHadir = $totalPeserta - $totalHadir;

        return view('admin.peserta.peserta', compact(
            'pesertas',
            'events',
            'totalPeserta',
            'totalHadir',
            'totalBelumHadir'
        ));
    }

    /**
     * Melihat detail peserta.
     */
    public function show($id)
    {
        $peserta = Registration::with([
            'user',
            'event',
            'ticket',
            'attendance.checkedInBy',
            'payment'
        ])->findOrFail($id);

        return view('admin.peserta.pesertashow', compact('peserta'));
    }

    public function destroy($id)
{
    $peserta = Registration::findOrFail($id);

    // Hapus data terkait terlebih dahulu jika diperlukan.
    $peserta->delete();

    return redirect()
        ->route('admin.participants.index')
        ->with('success', 'Data peserta berhasil dihapus.');
}
}
