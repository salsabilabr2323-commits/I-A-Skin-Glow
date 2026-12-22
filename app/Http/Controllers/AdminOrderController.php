<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AdminOrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan.
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'semua');

        $allowedTabs = [
            'semua',
            'belum-dibayar',
            'perlu-diproses',
            'dikemas',
            'dikirim',
            'selesai',
            'dibatalkan',
        ];

        if (!in_array($tab, $allowedTabs, true)) {
            $tab = 'semua';
        }

        $query = Order::with('user', 'orderItems')->latest();

        switch ($tab) {
            case 'belum-dibayar':
                $query->where('payment_status', 'pending')
                    ->where('status', 'pending');
                break;

            case 'perlu-diproses':
                $query->where('payment_status', 'paid')
                    ->where('status', 'confirmed');
                break;

            case 'dikemas':
                $query->where('payment_status', 'paid')
                    ->where('status', 'processing');
                break;

            case 'dikirim':
                $query->where('payment_status', 'paid')
                    ->where('status', 'shipped');
                break;

            case 'selesai':
                $query->where('payment_status', 'paid')
                    ->where('status', 'completed');
                break;

            case 'dibatalkan':
                $query->where(function ($q) {
                    $q->where('status', 'cancelled')
                        ->orWhereIn('payment_status', [
                            'failed',
                            'expired',
                        ]);
                });
                break;
        }

        $orders = $query->paginate(10)->withQueryString();

        $statistics = [
            'total' => Order::count(),

            'belum_dibayar' => Order::where(
                'payment_status',
                'pending'
            )->where('status', 'pending')->count(),

            'perlu_diproses' => Order::where(
                'payment_status',
                'paid'
            )->where('status', 'confirmed')->count(),

            'dikemas' => Order::where(
                'payment_status',
                'paid'
            )->where('status', 'processing')->count(),

            'dikirim' => Order::where(
                'payment_status',
                'paid'
            )->where('status', 'shipped')->count(),

            'selesai' => Order::where(
                'payment_status',
                'paid'
            )->where('status', 'completed')->count(),

            'dibatalkan' => Order::where(function ($q) {
                $q->where('status', 'cancelled')
                    ->orWhereIn('payment_status', [
                        'failed',
                        'expired',
                    ]);
            })->count(),
        ];

        return view('admin.orders.index', compact(
            'orders',
            'tab',
            'statistics'
        ));
    }

    /**
     * Menampilkan detail pesanan.
     */
    public function show(Order $order)
    {
        $order->load('user', 'orderItems.product');

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Memperbarui status pesanan oleh admin.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:confirmed,processing,shipped,completed',
            ],
        ], [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in' => 'Status pesanan tidak valid.',
        ]);

        DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status !== 'paid') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan belum dibayar dan tidak dapat diproses.',
                ]);
            }

            $newStatus = $validated['status'];

            if ($lockedOrder->status === $newStatus) {
                throw ValidationException::withMessages([
                    'status' => 'Status pesanan sudah menggunakan pilihan tersebut.',
                ]);
            }

            $lockedOrder->status = $newStatus;

            $lockedOrder->shipped_at =
                $newStatus === 'shipped' ? now() : null;

            $lockedOrder->completed_at =
                $newStatus === 'completed' ? now() : null;

            $lockedOrder->save();
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Meminta full refund melalui Midtrans.
     */
    public function refund(Request $request, Order $order)
    {
        $validated = $request->validate([
            'refund_reason' => ['required', 'string', 'min:5', 'max:255'],
        ], [
            'refund_reason.required' => 'Alasan refund wajib diisi.',
            'refund_reason.min' => 'Alasan refund minimal 5 karakter.',
            'refund_reason.max' => 'Alasan refund maksimal 255 karakter.',
        ]);

        if (
            $order->payment_status !== 'paid' ||
            empty($order->payment_reference)
        ) {
            return back()->with(
                'error',
                'Refund hanya dapat diajukan untuk pesanan yang sudah dibayar.'
            );
        }

        $serverKey = config('services.midtrans.server_key');

        if (!$serverKey) {
            return back()->with(
                'error',
                'Konfigurasi Midtrans belum tersedia.'
            );
        }

        try {
            \Midtrans\Config::$serverKey = $serverKey;
            \Midtrans\Config::$isProduction =
                (bool) config('services.midtrans.is_production');
            \Midtrans\Config::$isSanitized =
                (bool) config('services.midtrans.is_sanitized');
            \Midtrans\Config::$is3ds =
                (bool) config('services.midtrans.is_3ds');

            // Pastikan transaksi benar-benar sudah settlement.
            $transaction = \Midtrans\Transaction::status(
                $order->payment_reference
            );

            if (data_get($transaction, 'transaction_status') !== 'settlement') {
                return back()->with(
                    'error',
                    'Refund hanya dapat dilakukan jika transaksi Midtrans berstatus settlement.'
                );
            }

            // Buat permintaan refund secara terkunci.
            $refundKey = DB::transaction(function () use (
                $order,
                $validated
            ) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->payment_status !== 'paid') {
                    throw ValidationException::withMessages([
                        'refund_reason' => 'Pesanan belum dibayar.',
                    ]);
                }

                if (
                    in_array(
                        $lockedOrder->refund_status,
                        ['processing', 'refunded'],
                        true
                    )
                ) {
                    throw ValidationException::withMessages([
                        'refund_reason' => 'Refund sudah pernah diajukan atau berhasil.',
                    ]);
                }

                // Gunakan key yang sama untuk mencegah refund ganda.
                $key = $lockedOrder->refund_reference
                    ?: 'refund-' . Str::uuid();

                $lockedOrder->refund_status = 'processing';
                $lockedOrder->refund_reference = $key;
                $lockedOrder->refund_reason =
                    $validated['refund_reason'];
                $lockedOrder->refund_requested_at = now();

                $lockedOrder->save();

                return $key;
            });

            // amount sengaja tidak dikirim: Midtrans memproses full refund.
            // Kirim nominal seluruh pembayaran untuk full refund.
            $response = \Midtrans\Transaction::refund(
                $order->payment_reference,
                [
                    'refund_key' => $refundKey,
                    'amount' => (int) round((float) $order->grand_total),
                    'reason' => $validated['refund_reason'],
                ]
            );

            Log::info('Permintaan refund Midtrans dikirim.', [
                'order_id' => $order->order_number,
                'refund_key' => $refundKey,
                'response_status' => data_get($response, 'status_code'),
                'transaction_status' => data_get($response, 'transaction_status'),
            ]);

            return redirect()
                ->route('admin.orders.show', $order)
                ->with(
                    'success',
                    'Permintaan full refund berhasil dikirim ke Midtrans. Status akhir menunggu konfirmasi.'
                );
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            // Jangan mengubah status menjadi gagal secara otomatis.
            // Respons API yang terputus bisa saja berarti refund sudah diterima.
            Log::error('Permintaan refund Midtrans perlu diperiksa.', [
                'order_id' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Permintaan refund belum dapat dipastikan. Status disimpan sebagai processing untuk mencegah refund ganda. Periksa transaksi di dashboard Midtrans.'
            );
        }
    }

    /**
     * Membatalkan pesanan yang belum dibayar oleh admin.
     */
    public function cancel(
        Request $request,
        Order $order,
        OrderStockService $stockService
    ) {
        $validated = $request->validate([
            'cancellation_reason' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ], [
            'cancellation_reason.required' => 'Alasan pembatalan wajib diisi.',
            'cancellation_reason.min' => 'Alasan pembatalan minimal 5 karakter.',
            'cancellation_reason.max' => 'Alasan pembatalan maksimal 1000 karakter.',
        ]);

        // Periksa kondisi lokal sebelum menghubungi Midtrans.
        if (
            $order->status !== 'pending' ||
            $order->payment_status !== 'pending'
        ) {
            return back()->with(
                'error',
                'Pesanan tidak dapat dibatalkan karena statusnya sudah berubah atau pembayaran telah diproses.'
            );
        }

        /*
         * Pemeriksaan Midtrans dilakukan di luar transaksi database
         * agar database tidak terkunci selama menunggu respons API.
         */
        try {
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production');
            \Midtrans\Config::$isSanitized = (bool) config('services.midtrans.is_sanitized');
            \Midtrans\Config::$is3ds = (bool) config('services.midtrans.is_3ds');

            if (empty(config('services.midtrans.server_key'))) {
                throw new \RuntimeException('Konfigurasi Midtrans belum lengkap.');
            }

            // Periksa status transaksi langsung ke Midtrans.
            $midtransStatus = \Midtrans\Transaction::status(
                $order->order_number
            );

            $transactionStatus = data_get(
                $midtransStatus,
                'transaction_status'
            );

            $fraudStatus = data_get(
                $midtransStatus,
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
                    'Pesanan tidak dapat dibatalkan karena pembayaran sudah berhasil.'
                );
            }

            // Jika masih pending, minta Midtrans membatalkan transaksi.
            if ($transactionStatus === 'pending') {
                \Midtrans\Transaction::cancel($order->order_number);

                // Verifikasi kembali hasil pembatalan.
                $midtransStatus = \Midtrans\Transaction::status(
                    $order->order_number
                );

                $transactionStatus = data_get(
                    $midtransStatus,
                    'transaction_status'
                );
            }

            // Hanya status final tertentu yang boleh dilanjutkan.
            if (!in_array(
                $transactionStatus,
                ['cancel', 'expire', 'deny'],
                true
            )) {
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

        /*
         * Setelah Midtrans mengonfirmasi status final,
         * kunci dan periksa ulang pesanan sebelum mengembalikan stok.
         */
        try {
            DB::transaction(function () use (
                $order,
                $validated,
                $transactionStatus,
                $stockService
            ) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Cegah pembatalan jika status berubah saat API dipanggil.
                if (
                    $lockedOrder->status !== 'pending' ||
                    $lockedOrder->payment_status !== 'pending'
                ) {
                    throw ValidationException::withMessages([
                        'cancellation_reason' =>
                        'Status pesanan telah berubah. Pembatalan tidak dapat dilanjutkan.',
                    ]);
                }

                // Pengembalian stok hanya dilakukan satu kali.
                $stockService->restore($lockedOrder);

                $lockedOrder->status = 'cancelled';

                $lockedOrder->payment_status =
                    $transactionStatus === 'expire'
                    ? 'expired'
                    : 'failed';

                $lockedOrder->cancellation_reason =
                    $validated['cancellation_reason'];

                $lockedOrder->save();
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Terjadi kesalahan saat menyimpan pembatalan pesanan. Silakan periksa kembali status pesanan.'
            );
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with(
                'success',
                'Pesanan berhasil dibatalkan dan stok telah dikembalikan.'
            );
    }
}
