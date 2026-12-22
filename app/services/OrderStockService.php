<?php

namespace App\Services;

use App\Models\Order;
use RuntimeException;

class OrderStockService
{
    /**
     * Mengembalikan stok pesanan satu kali saja.
     *
     * Wajib dipanggil di dalam DB transaction.
     * Order harus sudah dikunci menggunakan lockForUpdate().
     */
    public function restore(Order $order): bool
    {
        if ($order->stock_restored_at !== null) {
            return false;
        }

        $items = $order->orderItems()->get();

        foreach ($items as $item) {
            if ($item->product_id === null) {
                throw new RuntimeException(
                    "Produk pesanan {$item->product_name} tidak ditemukan. Pengembalian stok dibatalkan."
                );
            }

            $product = $item->product()
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw new RuntimeException(
                    "Produk pesanan {$item->product_name} tidak ditemukan. Pengembalian stok dibatalkan."
                );
            }

            $product->increment('stock', $item->quantity);
        }

        $order->stock_restored_at = now();
        $order->save();

        return true;
    }
}
