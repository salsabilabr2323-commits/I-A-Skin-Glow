<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\Discount;

class AdminController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')
            ->where('payment_status', 'pending')
            ->count();

        // Pendapatan tidak memasukkan pesanan yang sedang atau sudah direfund.
        // refund_status NULL tetap dihitung selama pembayaran berstatus paid.
        $totalRevenue = Order::where('payment_status', 'paid')
            ->where(function ($query) {
                $query->whereNull('refund_status')
                    ->orWhereNotIn('refund_status', ['processing', 'refunded']);
            })
            ->sum('grand_total');

        $refundOrders = Order::where('refund_status', 'processing')->count();

        $latestOrders = Order::latest()
            ->take(5)
            ->get();

        $totalDiscounts = Discount::count();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'refundOrders',
            'latestOrders',
            'totalDiscounts'
        ));
    }
}
