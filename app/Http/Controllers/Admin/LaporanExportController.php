<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LaporanExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected Collection $rows;

    public function __construct(Collection $rows)
    {
        $this->rows = $rows;
    }

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'Kode Pesanan',
            'Nama Peserta',
            'Email',
            'Event',
            'Tanggal Pesanan',
            'Status Pesanan',
            'Kode Tiket',
            'Jumlah Tiket',
            'Total Pembayaran',
            'Status Pembayaran',
            'Kehadiran',
        ];
    }
}
