<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UmkmProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UmkmProfileController extends Controller
{
    public function index()
    {
        $umkmProfile = Auth::user()->umkmProfile;
        
        if (!$umkmProfile) {
            return redirect()->route('admin.umkm-profile.create')
                ->with('error', 'Anda perlu membuat profil UMKM terlebih dahulu.');
        }
        
        return view('admin.umkm-profile.index', compact('umkmProfile'));
    }

    public function create()
    {
        // Check if user already has a profile
        if (Auth::user()->umkmProfile) {
            return redirect()->route('admin.umkm-profile.index')
                ->with('error', 'Anda sudah memiliki profil UMKM. Silakan edit profil yang ada.');
        }
        
        return view('admin.umkm-profile.create');
    }

    public function store(Request $request)
    {
        // Check if user already has a profile
        if (Auth::user()->umkmProfile) {
            return redirect()->route('admin.umkm-profile.index')
                ->with('error', 'Anda sudah memiliki profil UMKM.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'history' => 'nullable|string',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'instagram' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        $validated['user_id'] = Auth::id();

        UmkmProfile::create($validated);

        return redirect()->route('admin.umkm-profile.index')
            ->with('success', 'Profil UMKM berhasil dibuat!');
    }

    public function show(UmkmProfile $umkmProfile)
    {
        // Ensure user can only view their own profile
        if ($umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('admin.umkm-profile.show', compact('umkmProfile'));
    }

    public function edit(UmkmProfile $umkmProfile)
    {
        // Ensure user can only edit their own profile
        if ($umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('admin.umkm-profile.edit', compact('umkmProfile'));
    }

    public function update(Request $request, UmkmProfile $umkmProfile)
    {
        // Ensure user can only update their own profile
        if ($umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'history' => 'nullable|string',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'instagram' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($umkmProfile->logo) {
                Storage::disk('public')->delete($umkmProfile->logo);
            }
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        $umkmProfile->update($validated);

        return redirect()->route('admin.umkm-profile.index')
            ->with('success', 'Profil UMKM berhasil diperbarui!');
    }

    public function destroy(UmkmProfile $umkmProfile)
    {
        // Ensure user can only delete their own profile
        if ($umkmProfile->user_id !== Auth::id()) {
            abort(403);
        }

        // Delete logo if exists
        if ($umkmProfile->logo) {
            Storage::disk('public')->delete($umkmProfile->logo);
        }

        $umkmProfile->delete();

        return redirect()->route('admin.umkm-profile.create')
            ->with('success', 'Profil UMKM berhasil dihapus!');
    }
}
