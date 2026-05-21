<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminDashboard extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalUsers = User::count();
        $totalRevenue = Order::sum('total');
        $pendingOrders = Order::where('status', 'pending')->count();
        $recentOrders = Order::with('user')->orderBy('created_at', 'desc')->limit(5)->get();
        $latestProducts = Product::orderBy('created_at', 'desc')->limit(5)->get();

        return view('content.dashboard.admin-dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalUsers',
            'totalRevenue',
            'pendingOrders',
            'recentOrders',
            'latestProducts'
        ));
    }
}
