<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Discount;
use App\Models\Order;
use App\Services\OrderStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->with(['category', 'discount'])
            ->get()
            ->keyBy('id');

        $subtotal = 0;
        $productDiscountTotal = 0;
        $cartDiscountTotal = 0;
        $cartItems = [];

        foreach ($cart as $id => $item) {
            $product = $products->get($id);

            if (!$product || !$product->is_active) {
                continue;
            }

            $quantity = (int) ($item['quantity'] ?? 0);

            if ($quantity < 1) {
                continue;
            }

            $price = (float) $product->price;
            $grossTotal = $price * $quantity;
            $subtotal += $grossTotal;

            $discountAmount = 0;
            $discount = $product->discount;

            if (
                $discount &&
                $discount->scope === 'product' &&
                $discount->is_active &&
                (!$discount->start_date || $discount->start_date <= now()) &&
                (!$discount->end_date || $discount->end_date >= now())
            ) {
                if ($discount->type === 'percentage') {
                    $discountAmount = $price *
                        min((float) $discount->value, 100) / 100;
                } else {
                    $discountAmount = min(
                        (float) $discount->value,
                        $price
                    );
                }
            }

            $totalItemDiscount = round(
                $discountAmount * $quantity,
                2
            );

            $lineTotal = round(
                $grossTotal - $totalItemDiscount,
                2
            );

            $productDiscountTotal += $totalItemDiscount;

            $cartItems[$id] = [
                'product' => $product,
                'quantity' => $quantity,
                'price' => $price,
                'discount' => $totalItemDiscount,
                'line_total' => $lineTotal,
            ];
        }

        if (empty($cartItems)) {
            return redirect()->route('cart.index')
                ->with('error', 'Produk dalam keranjang tidak tersedia.');
        }

        $afterProductDiscount = round(
            $subtotal - $productDiscountTotal,
            2
        );

        $cartDiscounts = Discount::where('scope', 'cart')
            ->where('is_active', true)
            ->where('min_purchase', '<=', $afterProductDiscount)
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            })
            ->get();

        foreach ($cartDiscounts as $discount) {
            if ($discount->type === 'percentage') {
                $amount = $afterProductDiscount *
                    min((float) $discount->value, 100) / 100;
            } else {
                $amount = (float) $discount->value;
            }

            $cartDiscountTotal = max(
                $cartDiscountTotal,
                min($amount, $afterProductDiscount)
            );
        }

        // Rupiah penuh agar nominal sesuai dengan Midtrans.
        $grandTotal = (int) round(
            $afterProductDiscount - $cartDiscountTotal
        );

        return view('checkout.index', compact(
            'cart',
            'products',
            'cartItems',
            'subtotal',
            'productDiscountTotal',
            'cartDiscountTotal',
            'grandTotal'
        ));
    }

    /**
     * Membuat pesanan dan Snap Token Midtrans.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:2000'],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $paymentStartedAt = now();
        $paymentExpiresAt = $paymentStartedAt->copy()->addMinutes(15);

        try {
            $order = DB::transaction(function () use (
                $cart,
                $validated,
                $paymentExpiresAt
            ) {
                $products = Product::whereIn('id', array_keys($cart))
                    ->with('discount')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $subtotal = 0;
                $productDiscountTotal = 0;
                $items = [];

                foreach ($cart as $productId => $cartItem) {
                    $product = $products->get($productId);
                    $quantity = (int) ($cartItem['quantity'] ?? 0);

                    if (
                        !$product ||
                        !$product->is_active ||
                        $quantity < 1 ||
                        $quantity > $product->stock
                    ) {
                        throw ValidationException::withMessages([
                            'cart' => 'Produk tidak tersedia atau stok tidak mencukupi.',
                        ]);
                    }

                    $price = (float) $product->price;
                    $grossTotal = $price * $quantity;
                    $subtotal += $grossTotal;

                    $discountAmount = 0;
                    $discount = $product->discount;

                    if (
                        $discount &&
                        $discount->scope === 'product' &&
                        $discount->is_active &&
                        (!$discount->start_date || $discount->start_date <= now()) &&
                        (!$discount->end_date || $discount->end_date >= now())
                    ) {
                        if ($discount->type === 'percentage') {
                            $discountAmount = $price *
                                min((float) $discount->value, 100) / 100;
                        } else {
                            $discountAmount = min(
                                (float) $discount->value,
                                $price
                            );
                        }
                    }

                    $totalItemDiscount = round(
                        $discountAmount * $quantity,
                        2
                    );

                    $lineTotal = round(
                        $grossTotal - $totalItemDiscount,
                        2
                    );

                    $productDiscountTotal += $totalItemDiscount;

                    $items[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'price' => $price,
                        'discount' => $totalItemDiscount,
                        'line_total' => $lineTotal,
                    ];
                }

                $afterProductDiscount = round(
                    $subtotal - $productDiscountTotal,
                    2
                );

                $cartDiscountTotal = 0;

                $cartDiscounts = Discount::where('scope', 'cart')
                    ->where('is_active', true)
                    ->where('min_purchase', '<=', $afterProductDiscount)
                    ->where(function ($query) {
                        $query->whereNull('start_date')
                            ->orWhere('start_date', '<=', now());
                    })
                    ->where(function ($query) {
                        $query->whereNull('end_date')
                            ->orWhere('end_date', '>=', now());
                    })
                    ->get();

                foreach ($cartDiscounts as $discount) {
                    if ($discount->type === 'percentage') {
                        $amount = $afterProductDiscount *
                            min((float) $discount->value, 100) / 100;
                    } else {
                        $amount = (float) $discount->value;
                    }

                    $cartDiscountTotal = max(
                        $cartDiscountTotal,
                        min($amount, $afterProductDiscount)
                    );
                }

                $grandTotal = (int) round(
                    $afterProductDiscount - $cartDiscountTotal
                );

                if ($grandTotal <= 0) {
                    throw ValidationException::withMessages([
                        'cart' => 'Total pembayaran harus lebih dari Rp0.',
                    ]);
                }

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'order_number' => 'SKN-' . strtoupper(Str::random(10)),
                    'customer_name' => $validated['customer_name'],
                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                    'subtotal' => $subtotal,
                    'product_discount_total' => $productDiscountTotal,
                    'cart_discount_total' => $cartDiscountTotal,
                    'grand_total' => $grandTotal,
                    'status' => 'pending',
                    'payment_method' => 'midtrans',
                    'payment_status' => 'pending',
                    'payment_expired_at' => $paymentExpiresAt,
                ]);

                foreach ($items as $item) {
                    $order->orderItems()->create([
                        'product_id' => $item['product']->id,
                        'product_name' => $item['product']->name,
                        'unit_price' => $item['price'],
                        'quantity' => $item['quantity'],
                        'discount_amount' => $item['discount'],
                        'line_total' => $item['line_total'],
                    ]);

                    $item['product']->decrement(
                        'stock',
                        $item['quantity']
                    );
                }

                return $order;
            });

            // Konfigurasi Midtrans.
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production');
            \Midtrans\Config::$isSanitized = (bool) config('services.midtrans.is_sanitized');
            \Midtrans\Config::$is3ds = (bool) config('services.midtrans.is_3ds');

            // Data transaksi.
            $params = [
                'transaction_details' => [
                    'order_id' => $order->order_number,
                    'gross_amount' => (int) $order->grand_total,
                ],

                'item_details' => [
                    [
                        'id' => 'TOTAL-PESANAN',
                        'price' => (int) $order->grand_total,
                        'quantity' => 1,
                        'name' => 'Total Pesanan Lumiere Skincare',
                    ],
                ],

                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'phone' => $order->phone,
                    'shipping_address' => [
                        'first_name' => $order->customer_name,
                        'phone' => $order->phone,
                        'address' => $order->address,
                    ],
                ],

                // Batas pembayaran 15 jam.
                'expiry' => [
                    'start_time' => $paymentStartedAt->format('Y-m-d H:i:s O'),
                    'unit' => 'minutes',
                    'duration' => 15,
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);

            $order->update([
                'snap_token' => $snapToken,
            ]);

            session()->forget('cart');

            return redirect()->route('payment.show', $order);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            /*
             * Jangan langsung mengembalikan stok ketika permintaan
             * Snap gagal. Kegagalan koneksi tidak membuktikan bahwa
             * Midtrans belum membuat transaksi.
             *
             * Pesanan tetap tersimpan untuk pemeriksaan lebih lanjut.
             */

            report($e);

            return redirect()->route('checkout.index')
                ->with(
                    'error',
                    'Pembayaran belum berhasil dibuat. Pesanan perlu diperiksa sebelum mencoba kembali.'
                );
        }
    }

    /**
     * Menampilkan halaman pembayaran.
     */
    public function payment(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 404);

        if ($order->payment_status === 'paid') {
            return redirect()->route('payment.status', $order);
        }

        if (
            $order->status === 'cancelled' ||
            $order->stock_restored_at !== null
        ) {
            return redirect()->route('payment.status', $order);
        }

        if (!$order->snap_token) {
            return redirect()->route('checkout.index')
                ->with('error', 'Token pembayaran tidak tersedia.');
        }

        return view('payments.show', [
            'order' => $order,
            'snapToken' => $order->snap_token,
            'expiresAt' => $order->payment_expired_at?->toIso8601String(),
        ]);
    }

    /**
     * Memeriksa status pembayaran langsung ke Midtrans.
     */
    public function paymentStatus(
        Order $order,
        OrderStockService $stockService
    ) {
        abort_unless($order->user_id === Auth::id(), 404);

        try {
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = (bool) config('services.midtrans.is_production');

            $transaction = \Midtrans\Transaction::status(
                $order->order_number
            );

            $transactionStatus = $transaction->transaction_status ?? null;
            $fraudStatus = $transaction->fraud_status ?? null;

            $isPaid = (
                $transactionStatus === 'settlement' ||
                (
                    $transactionStatus === 'capture' &&
                    $fraudStatus === 'accept'
                )
            );

            DB::transaction(function () use (
                $order,
                $stockService,
                $transaction,
                $transactionStatus,
                $isPaid
            ) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Jangan menimpa pembayaran yang sudah tercatat.
                if ($lockedOrder->payment_status === 'paid') {
                    return;
                }

                // Simpan referensi transaksi Midtrans.
                $lockedOrder->payment_reference =
                    $transaction->transaction_id ?? $lockedOrder->payment_reference;

                $lockedOrder->payment_method =
                    $transaction->payment_type ?? $lockedOrder->payment_method;

                if ($isPaid) {
                    $lockedOrder->payment_status = 'paid';
                    $lockedOrder->paid_at = $lockedOrder->paid_at ?? now();
                    $lockedOrder->payment_expired_at = null;

                    if ($lockedOrder->stock_restored_at !== null) {
                        // Pembayaran terlambat setelah stok dikembalikan.
                        $lockedOrder->status = 'cancelled';

                        Log::critical(
                            'Pembayaran masuk setelah stok pesanan dikembalikan.',
                            ['order_id' => $lockedOrder->id]
                        );
                    } elseif ($lockedOrder->status !== 'cancelled') {
                        $lockedOrder->status = 'confirmed';
                    }

                    $lockedOrder->save();

                    return;
                }

                // Status pending tidak boleh menghidupkan kembali
                // pesanan yang sudah dibatalkan.
                if ($transactionStatus === 'pending') {
                    if (
                        $lockedOrder->status !== 'cancelled' &&
                        $lockedOrder->payment_status === 'pending'
                    ) {
                        $lockedOrder->save();
                    }

                    return;
                }

                if (in_array(
                    $transactionStatus,
                    ['expire', 'cancel', 'deny'],
                    true
                )) {
                    if ($lockedOrder->status === 'cancelled') {
                        $lockedOrder->save();
                        return;
                    }

                    $stockService->restore($lockedOrder);

                    $lockedOrder->status = 'cancelled';
                    $lockedOrder->payment_status =
                        $transactionStatus === 'expire'
                        ? 'expired'
                        : 'failed';

                    $lockedOrder->payment_expired_at =
                        $lockedOrder->payment_expired_at ?? now();

                    $lockedOrder->save();
                }
            });
        } catch (\Throwable $e) {
            // Jika Midtrans tidak dapat dihubungi, tampilkan
            // status database tanpa mengubah status pembayaran.
            report($e);
        }

        $order->refresh();

        return view('payments.status', compact('order'));
    }
}
