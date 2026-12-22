
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Services\OrderStockService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Pemeriksaan Pesanan Kedaluwarsa
|--------------------------------------------------------------------------
| Dijalankan setiap menit.
| Stok hanya dikembalikan setelah Midtrans mengonfirmasi
| transaksi sudah expire, cancel, atau deny.
*/

Schedule::call(function (OrderStockService $stockService) {

    \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
    \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production');

    Order::where('status', 'pending')
        ->where('payment_status', 'pending')
        ->whereNotNull('snap_token')
        ->whereNotNull('payment_expired_at')
        ->where('payment_expired_at', '<=', now())
        ->orderBy('id')
        ->chunkById(50, function ($orders) use ($stockService) {

            foreach ($orders as $order) {

                try {
                    // Periksa status langsung ke Midtrans.
                    $transaction = \Midtrans\Transaction::status(
                        $order->order_number
                    );

                    $transactionStatus = $transaction->transaction_status ?? null;

                    // Jangan batalkan jika Midtrans masih menyatakan pending.
                    if (!in_array($transactionStatus, ['expire', 'cancel', 'deny'], true)) {
                        continue;
                    }

                    DB::transaction(function () use (
                        $order,
                        $transaction,
                        $transactionStatus,
                        $stockService
                    ) {
                        $lockedOrder = Order::whereKey($order->id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        // Jangan mengubah pesanan yang sudah dibayar
                        // atau sudah dibatalkan.
                        if (
                            $lockedOrder->payment_status === 'paid' ||
                            $lockedOrder->status === 'cancelled'
                        ) {
                            return;
                        }

                        // Pastikan status masih pending.
                        if ($lockedOrder->payment_status !== 'pending') {
                            return;
                        }

                        $lockedOrder->payment_reference =
                            $transaction->transaction_id
                            ?? $lockedOrder->payment_reference;

                        $lockedOrder->payment_method =
                            $transaction->payment_type
                            ?? $lockedOrder->payment_method;

                        // Kembalikan stok satu kali saja.
                        $stockService->restore($lockedOrder);

                        $lockedOrder->status = 'cancelled';
                        $lockedOrder->payment_status =
                            $transactionStatus === 'expire'
                            ? 'expired'
                            : 'failed';

                        $lockedOrder->payment_expired_at =
                            $lockedOrder->payment_expired_at ?? now();

                        $lockedOrder->save();

                        Log::info('Pesanan otomatis dibatalkan setelah status Midtrans terkonfirmasi.', [
                            'order_id' => $lockedOrder->order_number,
                            'transaction_status' => $transactionStatus,
                        ]);
                    });

                } catch (\Throwable $e) {
                    // Jika Midtrans belum dapat dihubungi,
                    // jangan mengembalikan stok secara sepihak.
                    Log::error('Pemeriksaan kedaluwarsa pesanan gagal.', [
                        'order_id' => $order->order_number,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });

})->name('check-expired-orders')
    ->everyMinute()
    ->withoutOverlapping();
