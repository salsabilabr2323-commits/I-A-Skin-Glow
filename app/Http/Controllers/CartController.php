<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Discount;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Menampilkan halaman keranjang
    public function index()
    {
        $cart = session()->get('cart', []);

        if (!is_array($cart)) {
            $cart = [];
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->with(['category', 'discount'])
            ->get()
            ->keyBy('id');

        $cartItems = [];
        $subtotal = 0;
        $productDiscountTotal = 0;
        $cartDiscountTotal = 0;
        $grandTotal = 0;

        // Menghitung harga dan diskon setiap produk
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

            // Diskon produk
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

        // Total setelah diskon produk
        $afterProductDiscount = round(
            $subtotal - $productDiscountTotal,
            2
        );

        // Mencari diskon keranjang yang paling menguntungkan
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

        // Total akhir
        $grandTotal = round(
            $afterProductDiscount - $cartDiscountTotal,
            2
        );

        return view('cart.index', compact(
            'cart',
            'products',
            'cartItems',
            'subtotal',
            'productDiscountTotal',
            'cartDiscountTotal',
            'grandTotal'
        ));
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if (!$product->is_active || $product->stock < 1) {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        $cart = session()->get('cart', []);
        $quantity = (int) $validated['quantity'];

        $currentQuantity = $cart[$product->id]['quantity'] ?? 0;
        $totalQuantity = $currentQuantity + $quantity;

        if ($totalQuantity > $product->stock) {
            return back()->with(
                'error',
                'Jumlah produk melebihi stok yang tersedia.'
            );
        }

        $cart[$product->id] = [
            'quantity' => $totalQuantity,
        ];

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$product->id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        if (
            !$product->is_active ||
            $validated['quantity'] > $product->stock
        ) {
            return back()->with(
                'error',
                'Jumlah melebihi stok yang tersedia atau produk tidak aktif.'
            );
        }

        $cart[$product->id]['quantity'] = (int) $validated['quantity'];

        session()->put('cart', $cart);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus satu produk
    public function destroy(Product $product)
    {
        $cart = session()->get('cart', []);

        unset($cart[$product->id]);

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    // Mengosongkan seluruh keranjang
    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')
            ->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
