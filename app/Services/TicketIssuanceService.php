<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Manoar\QrCode\Facades\QrCode;

class TicketIssuanceService
{
    public function issueForRegistration(int $registrationId): void
    {
        $registration = DB::table('registrations')
            ->where('id', $registrationId)
            ->first();

        if (!$registration) {
            throw new \RuntimeException('Data registrasi tidak ditemukan.');
        }

        // Cek jumlah tiket yang sudah diterbitkan.
        $existingTickets = DB::table('tickets')
            ->where('registration_id', $registrationId)
            ->count();

        $remaining = max(0, $registration->jumlah_tiket - $existingTickets);

        for ($i = 0; $i < $remaining; $i++) {
            $ticketCode = 'TKT' . strtoupper(Str::random(12));

            $qrPath = 'qrcodes/' . $ticketCode . '.svg';

            $qrContent = QrCode::format('svg')
                ->size(250)
                ->margin(1)
                ->generate($ticketCode);

            Storage::disk('public')->put(
                $qrPath,
                (string) $qrContent
            );

            DB::table('tickets')->insert([
                'registration_id' => $registrationId,
                'ticket_code' => $ticketCode,
                'qr_code' => $qrPath,
                'ticket_status' => 'Active',
                'issued_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
