<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;

class BuyerDashboard extends Controller
{
    public function index()
    {
        $recommendedProducts = Product::where('published', true)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('content.dashboard.buyer-dashboard', compact('recommendedProducts'));
    }
}
