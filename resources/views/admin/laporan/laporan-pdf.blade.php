
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Event dan Transaksi</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        h2, h3, p {
            text-align: center;
            margin: 5px 0;
        }

        .summary {
            width: 100%;
            margin: 20px 0;
        }

        .summary td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table.data th,
        table.data td {
            border: 1px solid #999;
            padding: 6px;
            text-align: left;
        }

        table.data th {
            background: #eee;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>LAPORAN EVENT DAN TRANSAKSI</h2>
    <p>
        Periode:
        {{ $tanggalMulai->format('d-m-Y') }}
        sampai
        {{ $tanggalAkhir->format('d-m-Y') }}
    </p>

    @if($eventId)
        <p>Event: {{ $events->firstWhere('id', $eventId)?->name ?? '-' }}</p>
    @else
        <p>Event: Semua Event</p>
    @endif

    <table class="summary">
        <tr>
            <td>
                <strong>Total Event</strong><br>
                {{ $totalEvents }}
            </td>
            <td>
                <strong>Tiket Terjual</strong><br>
                {{ $totalTiket }}
            </td>
            <td>
                <strong>Total Peserta</strong><br>
                {{ $totalPeserta }}
            </td>
            <td>
                <strong>Total Pendapatan</strong><br>
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>Hadir</strong><br>
                {{ $totalHadir }}
            </td>
            <td>
                <strong>Tidak Hadir</strong><br>
                {{ $totalTidakHadir }}
            </td>
            <td colspan="2">
                <strong>Persentase Kehadiran</strong><br>
                {{ $persentaseHadir }}%
            </td>
        </tr>
    </table>

    <h3>REKAP TRANSAKSI</h3>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pesanan</th>
                <th>Nama Peserta</th>
                <th>Event</th>
                <th>Tiket</th>
                <th>Total Pembayaran</th>
                <th>Status Pesanan</th>
                <th>Status Pembayaran</th>
                <th>Kehadiran</th>
                <th>Tanggal Pesanan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksi as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->registration_code }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->event->name ?? '-' }}</td>
                    <td>{{ $item->ticket ? 1 : 0 }}</td>
                    <td>
                        Rp {{ number_format($item->payment->amount ?? 0, 0, ',', '.') }}
                    </td>
                    <td>{{ $item->registration_status }}</td>
                    <td>{{ $item->payment->payment_status ?? 'Belum ada' }}</td>
                    <td>{{ $item->attendance->attendance_status ?? 'Belum tercatat' }}</td>
                    <td>{{ $item->registered_at?->format('d-m-Y H:i') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="center">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="text-align: right; margin-top: 25px;">
        Dicetak pada {{ now()->format('d-m-Y H:i') }}
    </p>

</body>
</html>
