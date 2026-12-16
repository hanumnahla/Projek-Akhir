<?php

namespace App\Http\Controllers;

use App\Services\TicketIssuanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class MidtransWebhookController extends Controller
{
    public function handle(
        Request $request,
        TicketIssuanceService $ticketService
    ) {
        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signature = (string) $request->input('signature_key');
        $signatureSecretKey = (string) config('services.midtrans.signature_secret_key');
        if (
            $orderId === '' ||
            $statusCode === '' ||
            $grossAmount === '' ||
            $signature === '' ||
            $signatureSecretKey === ''
        ) {
            return response()->json([
                'message' => 'Data notifikasi tidak lengkap.',
            ], 400);
        }

        // Verifikasi signature dari Midtrans.
        $expectedSignature = hash(
        'sha512',
        $orderId . $statusCode . $grossAmount . $signatureSecretKey
        );

        if (!hash_equals($expectedSignature, $signature)) {
            Log::warning('Signature Midtrans tidak valid.', [
                'order_id' => $orderId,
            ]);

            return response()->json([
                'message' => 'Invalid signature.',
            ], 403);
        }

        $transactionStatus = (string) $request->input('transaction_status');
        $fraudStatus = (string) $request->input('fraud_status');

        if (
            $transactionStatus === 'settlement' ||
            (
                $transactionStatus === 'capture' &&
                $fraudStatus === 'accept'
            )
        ) {
            $newStatus = 'Approved';
        } elseif (
            $transactionStatus === 'pending' ||
            (
                $transactionStatus === 'capture' &&
                $fraudStatus === 'challenge'
            )
        ) {
            $newStatus = 'Pending';
        } elseif (in_array($transactionStatus, [
            'deny',
            'cancel',
            'expire',
        ], true)) {
            $newStatus = 'Rejected';
        } else {
            return response()->json([
                'message' => 'Status transaksi belum perlu diproses.',
            ], 200);
        }

        try {
            DB::transaction(function () use (
                $orderId,
                $grossAmount,
                $newStatus,
                $request,
                $ticketService
            ) {
                $payment = DB::table('payments')
                    ->where('order_id', $orderId)
                    ->lockForUpdate()
                    ->first();

                if (!$payment) {
                    throw new \RuntimeException(
                        'Pembayaran tidak ditemukan: ' . $orderId
                    );
                }

                // Pastikan nominal dari Midtrans sama dengan database.
                if (
                    number_format((float) $payment->amount, 2, '.', '') !==
                    number_format((float) $grossAmount, 2, '.', '')
                ) {
                    throw new \RuntimeException(
                        'Nominal pembayaran tidak sesuai.'
                    );
                }

                // Pembayaran yang sudah berhasil tidak boleh turun status.
                $finalStatus = $payment->payment_status === 'Approved'
                    ? 'Approved'
                    : $newStatus;

                DB::table('payments')
                    ->where('id', $payment->id)
                    ->update([
                        'payment_status' => $finalStatus,
                        'transaction_id' => $request->input('transaction_id')
                            ?: $payment->transaction_id,
                        'verified_at' => $finalStatus === 'Approved'
                            ? ($payment->verified_at ?? now())
                            : null,
                        'updated_at' => now(),
                    ]);

                DB::table('registrations')
                    ->where('id', $payment->registration_id)
                    ->update([
                        'registration_status' => $finalStatus,
                        'updated_at' => now(),
                    ]);

                // Pastikan tiket diterbitkan setelah pembayaran berhasil.
                // Tetap dijalankan saat webhook dikirim ulang.
                if ($finalStatus === 'Approved') {
                    $ticketService->issueForRegistration(
                        (int) $payment->registration_id
                    );
                }
            });

            return response()->json([
                'message' => 'Pembayaran berhasil diproses.',
            ], 200);

        } catch (Throwable $e) {
            Log::error('Midtrans webhook gagal diproses.', [
                'order_id' => $orderId,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal memproses notifikasi.',
            ], 500);
        }
    }
}
