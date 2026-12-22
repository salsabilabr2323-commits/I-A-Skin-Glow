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
        // Cegah pengembalian stok dua kali.
        if ($order->stock_restored_at !== null) {
            return false;
        }

        // Urutkan produk agar penguncian lebih konsisten.
        $items = $order->orderItems()
            ->orderBy('product_id')
            ->get();

        foreach ($items as $item) {

            // Produk yang sudah dihapus tidak memiliki stok
            // yang bisa dikembalikan.
            if ($item->product_id === null) {
                continue;
            }

            // Kunci produk sebelum mengubah stok.
            $product = $item->product()
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw new RuntimeException(
                    "Produk pesanan {$item->product_name} tidak ditemukan. Pengembalian stok dibatalkan."
                );
            }

            // Kembalikan stok sesuai jumlah pembelian.
            $product->increment('stock', $item->quantity);
        }

        // Tandai bahwa pengembalian stok sudah dilakukan.
        $order->stock_restored_at = now();
        $order->save();

        return true;
    }
}
