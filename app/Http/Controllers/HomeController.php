<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UmkmProfile;
use App\Models\Product;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $umkm = UmkmProfile::with(['activeProducts', 'featuredTestimonials'])->first();
        
        if (!$umkm) {
            return view('welcome');
        }

        $featuredProducts = $umkm->activeProducts()->take(6)->get();
        $testimonials = $umkm->featuredTestimonials()->ordered()->take(3)->get();

        return view('home', compact('umkm', 'featuredProducts', 'testimonials'));
    }

    public function cart()
    {
        $umkm = UmkmProfile::first();
        return view('cart.index', compact('umkm'));
    }
}
