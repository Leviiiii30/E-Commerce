<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->where('published', true);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();
        return view('content.shop.index', compact('products'));
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->where('published', true)->firstOrFail();
        return view('content.shop.show', compact('product'));
    }
}
