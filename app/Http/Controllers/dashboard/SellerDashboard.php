<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class SellerDashboard extends Controller
{
    public function index()
    {
        $sellerProducts = Product::where('owner_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('content.dashboard.seller-dashboard', compact('sellerProducts'));
    }
}
