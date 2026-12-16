<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class LaporanController extends Controller
{
    private function getReportData(Request $request): array
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'event_id' => ['nullable', 'integer', 'exists:events,id'],
        ]);

        $tanggalMulai = $request->tanggal_mulai
            ? Carbon::parse($request->tanggal_mulai)->startOfDay()
            : now()->startOfMonth();

        $tanggalAkhir = $request->tanggal_akhir
            ? Carbon::parse($request->tanggal_akhir)->endOfDay()
            : now()->endOfDay();

        $eventId = $request->event_id;

        // Query pendaftaran berdasarkan periode dan event.
        $registrationsQuery = Registration::query()
            ->whereBetween('registered_at', [$tanggalMulai, $tanggalAkhir]);

        if ($eventId) {
            $registrationsQuery->where('event_id', $eventId);
        }

        // Query pembayaran berdasarkan periode dan event.
        $paymentsQuery = Payment::query()
            ->where('payment_status', 'Approved')
            ->whereBetween('payments.created_at', [$tanggalMulai, $tanggalAkhir])
            ->whereHas('registration', function ($query) use ($eventId) {
                if ($eventId) {
                    $query->where('event_id', $eventId);
                }
            });

        // Query event.
        $eventsQuery = Event::query()
            ->whereBetween('event_date', [
                $tanggalMulai->toDateString(),
                $tanggalAkhir->toDateString()
            ]);

        if ($eventId) {
            $eventsQuery->where('id', $eventId);
        }

        // Statistik utama.
        $totalEvents = (clone $eventsQuery)->count();

        $totalTiket = Ticket::query()
            ->whereHas('registration', function ($query) use ($tanggalMulai, $tanggalAkhir, $eventId) {
                $query->where('registration_status', 'Approved')
                    ->whereBetween('registered_at', [$tanggalMulai, $tanggalAkhir]);

                if ($eventId) {
                    $query->where('event_id', $eventId);
                }
            })
            ->count();

        $totalPeserta = (clone $registrationsQuery)
            ->where('registration_status', 'Approved')
            ->distinct('user_id')
            ->count('user_id');

        $totalPendapatan = (clone $paymentsQuery)->sum('amount');

        // Rekap kehadiran.
        $attendanceQuery = Attendance::query()
            ->whereHas('registration', function ($query) use ($tanggalMulai, $tanggalAkhir, $eventId) {
                $query->whereBetween('registered_at', [$tanggalMulai, $tanggalAkhir]);

                if ($eventId) {
                    $query->where('event_id', $eventId);
                }
            });

        $totalHadir = (clone $attendanceQuery)
            ->where('attendance_status', 'Present')
            ->count();

        $totalTidakHadir = (clone $attendanceQuery)
            ->where('attendance_status', 'Absent')
            ->count();

        $totalTerdata = $totalHadir + $totalTidakHadir;

        $persentaseHadir = $totalTerdata > 0
            ? round(($totalHadir / $totalTerdata) * 100, 1)
            : 0;

        // Grafik penjualan tiket per tanggal.
        $penjualan = (clone $registrationsQuery)
            ->where('registration_status', 'Approved')
            ->selectRaw('DATE(registered_at) as tanggal, COUNT(*) as total')
            ->groupBy(DB::raw('DATE(registered_at)'))
            ->orderBy('tanggal')
            ->get();

        // Grafik pendapatan per tanggal.
        $pendapatan = (clone $paymentsQuery)
            ->selectRaw('DATE(payments.created_at) as tanggal, SUM(payments.amount) as total')
            ->groupBy(DB::raw('DATE(payments.created_at)'))
            ->orderBy('tanggal')
            ->get();

        // Data tabel transaksi.
        $transaksi = Registration::with([
                'user',
                'event',
                'payment',
                'ticket',
                'attendance'
            ])
            ->whereBetween('registered_at', [$tanggalMulai, $tanggalAkhir])
            ->when($eventId, function ($query) use ($eventId) {
                $query->where('event_id', $eventId);
            })
            ->latest('registered_at')
            ->get();

        $events = Event::orderBy('name')->get();

        return compact(
            'tanggalMulai',
            'tanggalAkhir',
            'eventId',
            'events',
            'totalEvents',
            'totalTiket',
            'totalPeserta',
            'totalPendapatan',
            'totalHadir',
            'totalTidakHadir',
            'totalTerdata',
            'persentaseHadir',
            'penjualan',
            'pendapatan',
            'transaksi'
        );
    }

        public function index(Request $request)
    {
        $data = $this->getReportData($request);

        return view('admin.laporan.laporan', $data);
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getReportData($request);

        $pdf = Pdf::loadView('admin.laporan.laporan-pdf', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-event-' . now()->format('YmdHis') . '.pdf'
        );
    }
    public function exportExcel(Request $request)
    {
        $data = $this->getReportData($request);

        $rows = $data['transaksi']->map(function ($item) {
            return [
                'Kode Pesanan' => $item->registration_code,
                'Nama Peserta' => $item->user->name ?? '-',
                'Email' => $item->user->email ?? '-',
                'Event' => $item->event->name ?? '-',
                'Tanggal Pesanan' => $item->registered_at?->format('d-m-Y H:i') ?? '-',
                'Status Pesanan' => $item->registration_status,
                'Kode Tiket' => $item->ticket->ticket_code ?? '-',
                'Jumlah Tiket' => $item->ticket ? 1 : 0,
                'Total Pembayaran' => $item->payment->amount ?? 0,
                'Status Pembayaran' => $item->payment->payment_status ?? 'Belum ada',
                'Kehadiran' => $item->attendance->attendance_status ?? 'Belum tercatat',
            ];
        });

        return Excel::download(
            new LaporanExport($rows),
            'laporan-event-' . now()->format('YmdHis') . '.xlsx'
        );
    }
}
