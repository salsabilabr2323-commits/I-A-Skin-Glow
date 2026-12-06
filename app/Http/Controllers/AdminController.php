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

        $pendingOrders = Order::where('status', 'pending')->count();

        $totalRevenue = Order::whereIn('status', [
            'confirmed',
            'completed'
        ])->sum('grand_total');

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
            'latestOrders',
            'totalDiscounts'
        ));
    }
}
