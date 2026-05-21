<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('category', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('content.admin.products.manage-all-products', compact('products'));
    }

    public function create()
    {
        return view('content.admin.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'nullable|string|max:100',
            'published' => 'nullable|boolean',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,gif,webp,jpg|max:5120',
        ]);

        $data['published'] = $request->has('published');
        $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        $data['user_id'] = auth()->id();

        $product = Product::create($data);

        // handle multiple images and always save first file to products.image
        if ($request->hasFile('images')) {
            $files = $request->file('images');
            foreach ($files as $idx => $file) {
                if (!$file->isValid()) continue;
                $path = $file->store('products', 'public');
                if (Schema::hasTable('product_images')) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => $path,
                        'is_primary' => $idx === 0,
                        'sort_order' => $idx,
                    ]);
                }
                // set legacy image field to first image for compatibility
                if ($idx === 0) {
                    $product->image = $path;
                    $product->save();
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('content.admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'nullable|string|max:100',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,gif,webp,jpg|max:5120',
        ]);

        $product->update($data);

        // handle newly uploaded images (append) and save first chosen file as products.image
        if ($request->hasFile('images')) {
            $existingCount = Schema::hasTable('product_images') ? $product->images()->count() : 0;
            $files = $request->file('images');
            foreach ($files as $idx => $file) {
                if (!$file->isValid()) continue;
                $path = $file->store('products', 'public');
                if (Schema::hasTable('product_images')) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => $path,
                        'is_primary' => $existingCount === 0 && $idx === 0,
                        'sort_order' => $existingCount + $idx,
                    ]);
                }
                if ($existingCount === 0 && $idx === 0) {
                    $product->image = $path;
                    $product->save();
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        // delete any associated images from storage
        if (Schema::hasTable('product_images')) {
            foreach ($product->images as $img) {
                if ($img->path) {
                    Storage::disk('public')->delete($img->path);
                }
            }
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function destroyImage(Product $product, ProductImage $image)
    {
        // ensure the image belongs to the product
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        // delete file
        if ($image->path) {
            Storage::disk('public')->delete($image->path);
        }

        $wasPrimary = $image->is_primary;
        $image->delete();

        // if removed image was primary, set another image as primary
        if ($wasPrimary) {
            $next = $product->images()->orderBy('sort_order')->first();
            if ($next) {
                $next->is_primary = true;
                $next->save();
                $product->image = $next->path;
                $product->save();
            } else {
                $product->image = null;
                $product->save();
            }
        }

        return response()->json(['success' => true]);
    }

    public function setPrimaryImage(Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        // reset all
        $product->images()->update(['is_primary' => false]);

        $image->is_primary = true;
        $image->save();

        $product->image = $image->path;
        $product->save();

        return response()->json(['success' => true, 'path' => $image->path]);
    }

    public function reorderImages(Request $request, Product $product)
    {
        $data = $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer',
        ]);

        $order = $data['order'];
        // ensure all provided IDs belong to this product
        $images = $product->images()->whereIn('id', $order)->pluck('id')->all();
        if (count($images) !== count($order)) {
            return response()->json(['success' => false, 'message' => 'Invalid image selection'], 422);
        }

        foreach ($order as $idx => $id) {
            ProductImage::where('id', $id)->update(['sort_order' => $idx]);
        }

        return response()->json(['success' => true]);
    }
}
