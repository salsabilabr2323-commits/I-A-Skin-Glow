<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Discount;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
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

        return view('checkout.index', compact('cart', 'products'));
    }

    // Memproses pesanan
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

        $whatsappNumber = config('services.whatsapp.number');

        if (!$whatsappNumber) {
            throw ValidationException::withMessages([
                'phone' => 'Nomor WhatsApp toko belum dikonfigurasi.',
            ]);
        }

        $order = DB::transaction(function () use ($cart, $validated) {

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
                $quantity = (int) $cartItem['quantity'];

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

            // Cari diskon keranjang yang paling menguntungkan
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

            $grandTotal = round(
                $afterProductDiscount - $cartDiscountTotal,
                2
            );

            // Simpan pesanan
            $order = Order::create([
                'order_number' => 'SKN-' . strtoupper(Str::random(10)),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'subtotal' => $subtotal,
                'product_discount_total' => $productDiscountTotal,
                'cart_discount_total' => $cartDiscountTotal,
                'grand_total' => $grandTotal,
                'status' => 'pending',
            ]);

            // Simpan rincian dan kurangi stok
            foreach ($items as $item) {

                $order->orderItems()->create([
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'discount_amount' => $item['discount'],
                    'line_total' => $item['line_total'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        // Buat pesan WhatsApp
        $message = "Halo, saya ingin memesan produk skincare.\n\n";
        $message .= "Nomor Pesanan: {$order->order_number}\n";
        $message .= "Nama: {$order->customer_name}\n";
        $message .= "No. HP: {$order->phone}\n";
        $message .= "Alamat: {$order->address}\n\n";

        $message .= "Subtotal: Rp" .
            number_format($order->subtotal, 0, ',', '.') . "\n";

        $message .= "Diskon Produk: Rp" .
            number_format($order->product_discount_total, 0, ',', '.') . "\n";

        $message .= "Diskon Keranjang: Rp" .
            number_format($order->cart_discount_total, 0, ',', '.') . "\n";

        $message .= "Total: Rp" .
            number_format($order->grand_total, 0, ',', '.') . "\n\n";

        $message .= "Mohon konfirmasi pesanan saya. Terima kasih.";

        session()->forget('cart');

        $whatsappNumber = preg_replace(
            '/\D/',
            '',
            $whatsappNumber
        );

        $whatsappUrl = 'https://wa.me/' . $whatsappNumber .
            '?text=' . urlencode($message);

        return redirect()->away($whatsappUrl);
    }
}
