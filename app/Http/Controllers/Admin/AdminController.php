<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UmkmProfile;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\ProductView;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $umkm = auth()->user()->umkmProfile;
        
        if (!$umkm) {
            return redirect()->route('admin.umkm-profile.create')
                ->with('info', 'Silakan lengkapi profil UMKM Anda terlebih dahulu.');
        }

        // Basic statistics
        $stats = [
            'total_products' => $umkm->products()->count(),
            'active_products' => $umkm->activeProducts()->count(),
            'featured_products' => $umkm->products()->where('is_featured', true)->count(),
            'total_testimonials' => $umkm->testimonials()->count(),
            'featured_testimonials' => $umkm->testimonials()->where('is_featured', true)->count(),
            'total_views' => ProductView::whereHas('product', function($query) use ($umkm) {
                $query->where('umkm_id', $umkm->id);
            })->count(),
        ];

        // Time-based analytics
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        $timeStats = [
            'views_today' => ProductView::whereHas('product', function($query) use ($umkm) {
                $query->where('umkm_id', $umkm->id);
            })->whereDate('created_at', $today)->count(),
            
            'views_this_week' => ProductView::whereHas('product', function($query) use ($umkm) {
                $query->where('umkm_id', $umkm->id);
            })->where('created_at', '>=', $thisWeek)->count(),
            
            'views_this_month' => ProductView::whereHas('product', function($query) use ($umkm) {
                $query->where('umkm_id', $umkm->id);
            })->where('created_at', '>=', $thisMonth)->count(),
        ];

        // Popular products with detailed metrics
        $popularProducts = Product::where('umkm_id', $umkm->id)
            ->withCount(['views' => function($query) {
                $query->where('created_at', '>=', Carbon::now()->subDays(30));
            }])
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        // Recent testimonials
        $recentTestimonials = $umkm->testimonials()->latest()->take(5)->get();

        // Growth metrics (comparing with previous period)
        $previousMonth = Carbon::now()->subMonth()->startOfMonth();
        $previousMonthEnd = Carbon::now()->subMonth()->endOfMonth();
        
        $growthStats = [
            'views_last_month' => ProductView::whereHas('product', function($query) use ($umkm) {
                $query->where('umkm_id', $umkm->id);
            })->whereBetween('created_at', [$previousMonth, $previousMonthEnd])->count(),
            
            'products_added_this_month' => $umkm->products()
                ->where('created_at', '>=', $thisMonth)
                ->count(),
                
            'testimonials_this_month' => $umkm->testimonials()
                ->where('created_at', '>=', $thisMonth)
                ->count(),
        ];

        // Calculate growth percentages
        $viewsGrowth = $growthStats['views_last_month'] > 0 
            ? (($timeStats['views_this_month'] - $growthStats['views_last_month']) / $growthStats['views_last_month']) * 100 
            : ($timeStats['views_this_month'] > 0 ? 100 : 0);

        // Daily views for the last 7 days (for chart)
        $dailyViews = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dailyViews[] = [
                'date' => $date->format('M d'),
                'views' => ProductView::whereHas('product', function($query) use ($umkm) {
                    $query->where('umkm_id', $umkm->id);
                })->whereDate('created_at', $date)->count()
            ];
        }

        return view('admin.dashboard', compact(
            'umkm', 
            'stats', 
            'timeStats', 
            'growthStats', 
            'viewsGrowth', 
            'popularProducts', 
            'recentTestimonials', 
            'dailyViews'
        ))->with('umkm_profile', $umkm);
    }

}
