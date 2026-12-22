<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\OrderStockService;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        // Pastikan data notifikasi tersedia
        $requiredFields = [
            'order_id',
            'status_code',
            'gross_amount',
            'signature_key',
            'transaction_status',
        ];

        foreach ($requiredFields as $field) {
            if (!isset($payload[$field])) {
                return response()->json([
                    'message' => "Field {$field} tidak tersedia.",
                ], 400);
            }
        }

        // Verifikasi Signature Secret Key Midtrans
        $signatureSecret = config('services.midtrans.signature_key');

        if (!$signatureSecret) {
            Log::error('Midtrans Signature Secret Key belum dikonfigurasi.');

            return response()->json([
                'message' => 'Konfigurasi signature tidak tersedia.',
            ], 500);
        }

        $expectedSignature = hash(
            'sha512',
            $payload['order_id'] .
                $payload['status_code'] .
                $payload['gross_amount'] .
                $signatureSecret
        );

        if (!hash_equals(
            $expectedSignature,
            $payload['signature_key']
        )) {
            Log::warning('Midtrans webhook signature tidak valid.', [
                'order_id' => $payload['order_id'],
            ]);

            return response()->json([
                'message' => 'Signature tidak valid.',
            ], 403);
        }

        // Cari pesanan berdasarkan nomor pesanan
        $order = Order::where(
            'order_number',
            $payload['order_id']
        )->first();

        if (!$order) {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        // Pastikan nominal pembayaran sesuai pesanan
        $receivedAmount = $this->amountToCents(
            $payload['gross_amount']
        );

        $expectedAmount = $this->amountToCents(
            $order->grand_total
        );

        if (
            $receivedAmount === null ||
            $expectedAmount === null ||
            $receivedAmount !== $expectedAmount
        ) {
            Log::warning('Nominal pembayaran Midtrans tidak cocok.', [
                'order_id' => $payload['order_id'],
            ]);

            return response()->json([
                'message' => 'Nominal pembayaran tidak sesuai.',
            ], 422);
        }

        $transactionStatus = $payload['transaction_status'];
        $fraudStatus = $payload['fraud_status'] ?? null;

        try {
            DB::transaction(function () use (
                $payload,
                $transactionStatus,
                $fraudStatus
            ) {
                $order = Order::where(
                    'order_number',
                    $payload['order_id']
                )->lockForUpdate()->firstOrFail();

                // Simpan informasi transaksi

                // Simpan informasi transaksi
                $order->payment_reference =
                    $payload['transaction_id'] ?? $order->payment_reference;

                $order->payment_method =
                    $payload['payment_type'] ?? $order->payment_method;

                // Jika sudah lunas, jangan turunkan status pembayaran.
                // Proses notifikasi refund sebelum pemeriksaan status paid.


                if ($transactionStatus === 'refund') {

                    // Refund harus cocok dengan referensi refund milik pesanan.
                    $refunds = $payload['refunds'] ?? [];

                    $matchingRefund = collect($refunds)->first(
                        fn($refund) =>
                        isset($refund['refund_key']) &&
                            !empty($order->refund_reference) &&
                            hash_equals(
                                (string) $order->refund_reference,
                                (string) $refund['refund_key']
                            )
                    );

                    // Pastikan refund memang sedang diproses dan dikonfirmasi bank.
                    if (
                        $order->refund_status === 'processing' &&
                        $matchingRefund &&
                        !empty($matchingRefund['bank_confirmed_at'])
                    ) {
                        $order->refund_status = 'refunded';
                        $order->refunded_at = Carbon::now();

                        // Pesanan dibatalkan setelah refund dikonfirmasi.
                        $order->status = 'cancelled';

                        Log::info('Refund Midtrans berhasil dikonfirmasi bank.', [
                            'order_id' => $order->order_number,
                            'refund_key' => $order->refund_reference,
                            'bank_confirmed_at' => $matchingRefund['bank_confirmed_at'],
                        ]);
                    }

                    $order->save();

                    return;
                }



                // Jika sudah lunas, jangan turunkan status pembayaran.
                if ($order->payment_status === 'paid') {
                    $order->save();
                    return;
                }

                // Pembayaran berhasil
                if (
                    $transactionStatus === 'settlement' ||
                    (
                        $transactionStatus === 'capture' &&
                        $fraudStatus === 'accept'
                    )
                ) {
                    $order->payment_status = 'paid';
                    $order->paid_at = Carbon::now();
                    $order->payment_expired_at = null;

                    if (
                        $order->stock_restored_at !== null ||
                        $order->status === 'cancelled'
                    ) {
                        // Pembayaran masuk setelah pesanan dibatalkan.
                        // Jangan mengaktifkan kembali pesanan.
                        $order->status = 'cancelled';

                        Log::critical(
                            'Pembayaran diterima setelah pesanan dibatalkan atau stok dikembalikan.',
                            [
                                'order_id' => $order->order_number,
                                'transaction_id' => $payload['transaction_id'] ?? null,
                            ]
                        );
                    } else {
                        $order->status = 'confirmed';
                    }
                }

                // Pembayaran masih menunggu
                elseif ($transactionStatus === 'pending') {

                    // Abaikan notifikasi pending yang datang terlambat.
                    if (
                        $order->status === 'cancelled' ||
                        $order->stock_restored_at !== null ||
                        in_array($order->payment_status, ['failed', 'expired'], true)
                    ) {
                        Log::warning(
                            'Webhook pending diabaikan karena pesanan sudah dibatalkan.',
                            [
                                'order_id' => $order->order_number,
                            ]
                        );

                        $order->save();
                        return;
                    }

                    $order->payment_status = 'pending';
                }

                // Pembayaran kedaluwarsa
                elseif ($transactionStatus === 'expire') {
                    $order->payment_status = 'expired';
                    $order->status = 'cancelled';
                    $order->payment_expired_at = Carbon::now();

                    app(OrderStockService::class)->restore($order);
                }

                // Pembayaran ditolak atau dibatalkan
                elseif (
                    $transactionStatus === 'cancel' ||
                    $transactionStatus === 'deny'
                ) {
                    $order->payment_status = 'failed';
                    $order->status = 'cancelled';

                    app(OrderStockService::class)->restore($order);
                }

                $order->save();
            });

            return response()->json([
                'message' => 'Notifikasi pembayaran berhasil diproses.',
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Gagal memproses Midtrans webhook.', [
                'order_id' => $payload['order_id'],
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat memproses pembayaran.',
            ], 500);
        }
    }

    /**
     * Mengubah nominal menjadi satuan sen untuk perbandingan.
     */
    private function amountToCents($amount): ?int
    {
        if (
            !is_numeric($amount) ||
            !preg_match('/^\d+(\.\d{1,2})?$/', (string) $amount)
        ) {
            return null;
        }

        [$whole, $fraction] = array_pad(
            explode('.', (string) $amount, 2),
            2,
            '0'
        );

        return ((int) $whole * 100) +
            (int) str_pad($fraction, 2, '0');
    }
}
