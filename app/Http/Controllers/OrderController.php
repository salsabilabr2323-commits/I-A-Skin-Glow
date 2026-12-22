<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\OrderStockService;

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
                            'expired'
                        ]);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders', 'tab'));
    }


    public function cancel(Order $order, OrderStockService $stockService)
    {
        abort_unless($order->user_id === Auth::id(), 404);

        try {
            DB::transaction(function () use ($order, $stockService) {

                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $lockedOrder->payment_status !== 'pending' ||
                    $lockedOrder->status !== 'pending'
                ) {
                    throw new \RuntimeException(
                        'Pesanan tidak dapat dibatalkan karena statusnya sudah berubah.'
                    );
                }

                // Konfigurasi Midtrans.
                \Midtrans\Config::$serverKey =
                    config('services.midtrans.server_key');

                \Midtrans\Config::$isProduction =
                    (bool) config('services.midtrans.is_production');

                \Midtrans\Config::$isSanitized =
                    (bool) config('services.midtrans.is_sanitized');

                \Midtrans\Config::$is3ds =
                    (bool) config('services.midtrans.is_3ds');

                try {
                    $transaction = \Midtrans\Transaction::status(
                        $lockedOrder->order_number
                    );

                    $transactionStatus =
                        $transaction->transaction_status ?? null;

                    if (
                        $transactionStatus === 'settlement' ||
                        (
                            $transactionStatus === 'capture' &&
                            ($transaction->fraud_status ?? null) === 'accept'
                        )
                    ) {
                        throw new \RuntimeException(
                            'Pembayaran sudah berhasil. Pesanan tidak dapat dibatalkan.'
                        );
                    }

                    if ($transactionStatus === 'pending') {
                        \Midtrans\Transaction::cancel(
                            $lockedOrder->order_number
                        );
                    } elseif (!in_array($transactionStatus, [
                        'cancel',
                        'expire',
                        'deny',
                        'failure',
                    ], true)) {
                        throw new \RuntimeException(
                            'Status transaksi Midtrans tidak memungkinkan pembatalan.'
                        );
                    }
                } catch (\Exception $e) {
                    if (
                        $e instanceof \RuntimeException ||
                        $e->getCode() !== 404
                    ) {
                        throw $e;
                    }

                    // 404 tidak otomatis dianggap aman.
                    // Hanya boleh lanjut jika belum ada payment reference.
                    if ($lockedOrder->payment_reference !== null) {
                        throw new \RuntimeException(
                            'Status transaksi tidak dapat diverifikasi. Pembatalan ditolak.'
                        );
                    }
                }

                // Pengembalian stok menggunakan layanan bersama.
                $stockService->restore($lockedOrder);

                $lockedOrder->status = 'cancelled';
                $lockedOrder->payment_status = 'failed';
                $lockedOrder->cancellation_reason =
                    'Dibatalkan oleh pelanggan.';

                $lockedOrder->save();
            });

            return redirect()
                ->route('orders.index', ['tab' => 'dibatalkan'])
                ->with('success', 'Pesanan berhasil dibatalkan.');
        } catch (\Throwable $e) {
            report($e);

            $message = $e->getMessage();

            if (in_array($message, [
                'Pesanan tidak dapat dibatalkan karena statusnya sudah berubah.',
                'Pembayaran sudah berhasil. Pesanan tidak dapat dibatalkan.',
                'Status transaksi tidak dapat diverifikasi. Pembatalan ditolak.',
                'Status transaksi Midtrans tidak memungkinkan pembatalan.',
            ], true)) {
                return back()->with('error', $message);
            }

            return back()->with(
                'error',
                'Pembatalan belum berhasil. Silakan periksa status pembayaran pesanan.'
            );
        }
    }
}
