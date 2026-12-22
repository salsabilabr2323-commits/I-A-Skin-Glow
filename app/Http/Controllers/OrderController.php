<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'belum-bayar');

        $allowedTabs = [
            'belum-bayar',
            'dikemas',
            'dikirim',
            'selesai',
            'dibatalkan',
        ];

        if (!in_array($tab, $allowedTabs, true)) {
            $tab = 'belum-bayar';
        }

        $orders = Order::with('orderItems')
            ->where('user_id', Auth::id())
            ->when($tab === 'belum-bayar', function ($query) {
                $query->where('payment_status', 'pending')
                    ->where('status', 'pending');
            })
            ->when($tab === 'dikemas', function ($query) {
                $query->where('payment_status', 'paid')
                    ->where('status', 'confirmed');
            })
            ->when($tab === 'dikirim', function ($query) {
                $query->where('payment_status', 'paid')
                    ->where('status', 'shipped');
            })
            ->when($tab === 'selesai', function ($query) {
                $query->where('payment_status', 'paid')
                    ->where('status', 'completed');
            })
            ->when($tab === 'dibatalkan', function ($query) {
                $query->where(function ($q) {
                    $q->where('status', 'cancelled')
                        ->orWhereIn('payment_status', [
                            'failed',
                            'expired',
                        ]);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders', 'tab'));
    }

    public function cancel(
        Order $order,
        OrderStockService $stockService
    ) {
        // Pastikan pesanan milik pelanggan yang sedang login.
        abort_unless($order->user_id === Auth::id(), 404);

        // Periksa kondisi lokal sebelum menghubungi Midtrans.
        if (
            $order->payment_status !== 'pending' ||
            $order->status !== 'pending'
        ) {
            return back()->with(
                'error',
                'Pesanan tidak dapat dibatalkan karena statusnya sudah berubah.'
            );
        }

        try {
            $serverKey = config('services.midtrans.server_key');

            if (empty($serverKey)) {
                throw new \RuntimeException(
                    'Konfigurasi Midtrans belum tersedia.'
                );
            }

            // Konfigurasi Midtrans.
            \Midtrans\Config::$serverKey = $serverKey;

            \Midtrans\Config::$isProduction =
                (bool) config('services.midtrans.is_production');

            \Midtrans\Config::$isSanitized =
                (bool) config('services.midtrans.is_sanitized');

            \Midtrans\Config::$is3ds =
                (bool) config('services.midtrans.is_3ds');

            // Periksa status transaksi langsung ke Midtrans.
            $transaction = \Midtrans\Transaction::status(
                $order->order_number
            );

            $transactionStatus = data_get(
                $transaction,
                'transaction_status'
            );

            $fraudStatus = data_get(
                $transaction,
                'fraud_status'
            );

            // Tolak jika pembayaran sudah berhasil.
            if (
                $transactionStatus === 'settlement' ||
                (
                    $transactionStatus === 'capture' &&
                    $fraudStatus === 'accept'
                )
            ) {
                return back()->with(
                    'error',
                    'Pembayaran sudah berhasil. Pesanan tidak dapat dibatalkan.'
                );
            }

            // Jika masih pending, minta Midtrans membatalkan transaksi.
            if ($transactionStatus === 'pending') {
                \Midtrans\Transaction::cancel(
                    $order->order_number
                );

                // Verifikasi ulang setelah meminta pembatalan.
                $transaction = \Midtrans\Transaction::status(
                    $order->order_number
                );

                $transactionStatus = data_get(
                    $transaction,
                    'transaction_status'
                );
            }

            // Hanya status final berikut yang boleh dilanjutkan.
            if (
                !in_array(
                    $transactionStatus,
                    ['cancel', 'expire', 'deny'],
                    true
                )
            ) {
                return back()->with(
                    'error',
                    'Pembatalan belum dapat dipastikan oleh Midtrans. Pesanan tidak diubah dan stok tidak dikembalikan.'
                );
            }
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Gagal memverifikasi transaksi ke Midtrans. Pembatalan tidak dilakukan. Silakan coba kembali.'
            );
        }

        // Simpan pembatalan dan kembalikan stok secara atomik.
        try {
            DB::transaction(function () use (
                $order,
                $stockService,
                $transactionStatus
            ) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Periksa ulang status untuk mencegah perubahan bersamaan.
                if (
                    $lockedOrder->payment_status !== 'pending' ||
                    $lockedOrder->status !== 'pending'
                ) {
                    throw new \RuntimeException(
                        'Pesanan tidak dapat dibatalkan karena statusnya sudah berubah.'
                    );
                }

                // Kembalikan stok hanya satu kali.
                $stockService->restore($lockedOrder);

                $lockedOrder->status = 'cancelled';

                $lockedOrder->payment_status =
                    $transactionStatus === 'expire'
                        ? 'expired'
                        : 'failed';

                $lockedOrder->cancellation_reason =
                    'Dibatalkan oleh pelanggan.';

                $lockedOrder->save();
            });

            return redirect()
                ->route('orders.index', ['tab' => 'dibatalkan'])
                ->with('success', 'Pesanan berhasil dibatalkan.');

        } catch (\Throwable $e) {
            report($e);

            if (
                $e instanceof \RuntimeException &&
                $e->getMessage() ===
                'Pesanan tidak dapat dibatalkan karena statusnya sudah berubah.'
            ) {
                return back()->with('error', $e->getMessage());
            }

            return back()->with(
                'error',
                'Pembatalan belum berhasil. Silakan periksa status pembayaran pesanan.'
            );
        }
    }
}
