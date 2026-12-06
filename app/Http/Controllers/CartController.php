<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Menampilkan halaman keranjang
    public function index()
    {
        $cart = session()->get('cart', []);

        $products = Product::whereIn('id', array_keys($cart))
            ->with(['category', 'discount'])
            ->get()
            ->keyBy('id');

        return view('cart.index', compact('cart', 'products'));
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

        // Tambahkan jumlah jika produk sudah ada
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
}
