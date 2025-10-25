<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function index()
    {
        $umkmProfile = Auth::user()->umkmProfile;
        
        if (!$umkmProfile) {
            return redirect()->route('admin.umkm-profile.create')
                ->with('error', 'Anda perlu membuat profil UMKM terlebih dahulu.');
        }

        $testimonials = $umkmProfile->testimonials()->latest()->paginate(10);
        
        return view('admin.testimonials.index', compact('testimonials', 'umkmProfile'));
    }

    public function create()
    {
        $umkmProfile = Auth::user()->umkmProfile;
        
        if (!$umkmProfile) {
            return redirect()->route('admin.umkm-profile.create')
                ->with('error', 'Anda perlu membuat profil UMKM terlebih dahulu.');
        }
        
        return view('admin.testimonials.create', compact('umkmProfile'));
    }

    public function store(Request $request)
    {
        $umkmProfile = Auth::user()->umkmProfile;
        
        if (!$umkmProfile) {
            return redirect()->route('admin.umkm-profile.create')
                ->with('error', 'Anda perlu membuat profil UMKM terlebih dahulu.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_location' => 'nullable|string|max:255',
            'message' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'is_featured' => 'boolean',
        ]);

        $validated['umkm_profile_id'] = $umkmProfile->id;
        $validated['is_featured'] = $request->has('is_featured');

        Testimonial::create($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil ditambahkan!');
    }

    public function show(Testimonial $testimonial)
    {
        // Ensure user can only view their own testimonials
        if ($testimonial->umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('admin.testimonials.show', compact('testimonial'));
    }

    public function edit(Testimonial $testimonial)
    {
        // Ensure user can only edit their own testimonials
        if ($testimonial->umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        // Ensure user can only update their own testimonials
        if ($testimonial->umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_location' => 'nullable|string|max:255',
            'message' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'is_featured' => 'boolean',
        ]);

        $validated['is_featured'] = $request->has('is_featured');

        $testimonial->update($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil diperbarui!');
    }

    public function destroy(Testimonial $testimonial)
    {
        // Ensure user can only delete their own testimonials
        if ($testimonial->umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }

        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil dihapus!');
    }

    public function toggleFeatured(Testimonial $testimonial)
    {
        // Ensure user can only toggle their own testimonials
        if ($testimonial->umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }

        $testimonial->update(['is_featured' => !$testimonial->is_featured]);

        $message = $testimonial->is_featured ? 'Testimoni berhasil ditandai sebagai unggulan!' : 'Testimoni berhasil dihapus dari unggulan!';

        return redirect()->back()->with('success', $message);
    }
}
