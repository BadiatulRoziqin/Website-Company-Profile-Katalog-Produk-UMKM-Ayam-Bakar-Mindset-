<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductView;
use App\Models\UmkmProfile;

class ProductController extends Controller
{
    public function index()
    {
        $umkm = UmkmProfile::first();
        $products = Product::with('umkmProfile')
            ->active()
            ->ordered()
            ->paginate(12);

        return view('products.index', compact('products', 'umkm'));
    }

    public function show(Product $product)
    {
        // Record product view
        ProductView::recordView(
            $product,
            request()->ip(),
            request()->userAgent()
        );

        $umkm = $product->umkmProfile;
        $relatedProducts = Product::where('umkm_id', $product->umkm_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->ordered()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'umkm', 'relatedProducts'));
    }
}
