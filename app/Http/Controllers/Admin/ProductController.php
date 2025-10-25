<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $umkmProfile = Auth::user()->umkmProfile;
        
        if (!$umkmProfile) {
            return redirect()->route('admin.umkm-profile.create')
                ->with('error', 'Anda perlu membuat profil UMKM terlebih dahulu.');
        }

        $products = $umkmProfile->products()->latest()->paginate(10);
        
        return view('admin.products.index', compact('products', 'umkmProfile'));
    }

    public function create()
    {
        $umkmProfile = Auth::user()->umkmProfile;
        
        if (!$umkmProfile) {
            return redirect()->route('admin.umkm-profile.create')
                ->with('error', 'Anda perlu membuat profil UMKM terlebih dahulu.');
        }
        
        return view('admin.products.create', compact('umkmProfile'));
    }

    public function store(Request $request)
    {
        $umkmProfile = Auth::user()->umkmProfile;
        
        if (!$umkmProfile) {
            return redirect()->route('admin.umkm-profile.create')
                ->with('error', 'Anda perlu membuat profil UMKM terlebih dahulu.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['umkm_id'] = $umkmProfile->id;
        $validated['is_featured'] = $request->has('is_featured');

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Product $product)
    {
        // Ensure user can only view their own products
        if ($product->umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        // Ensure user can only edit their own products
        if ($product->umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        // Ensure user can only update their own products
        if ($product->umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured');

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        // Ensure user can only delete their own products
        if ($product->umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }

        // Delete image if exists
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    public function toggleFeatured(Product $product)
    {
        // Ensure user can only toggle their own products
        if ($product->umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }

        $product->update(['is_featured' => !$product->is_featured]);

        $message = $product->is_featured ? 'Produk berhasil ditandai sebagai unggulan!' : 'Produk berhasil dihapus dari unggulan!';

        return redirect()->back()->with('success', $message);
    }
}
