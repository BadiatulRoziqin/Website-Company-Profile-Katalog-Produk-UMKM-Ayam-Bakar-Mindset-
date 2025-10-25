@extends('layouts.app')

@section('title', 'Katalog Produk - ' . ($umkm ? $umkm->name : 'UMKM'))
@section('description', 'Jelajahi berbagai produk berkualitas dari ' . ($umkm ? $umkm->name : 'UMKM'))

@section('content')
<!-- Enhanced Hero Section -->
<section class="relative bg-gradient-to-br from-orange-900 via-red-800 to-yellow-800 text-white py-24 overflow-hidden">
    <!-- Dynamic Background Effects -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-black bg-opacity-30"></div>
        <div class="absolute top-0 left-0 w-full h-full">
            <div class="absolute top-20 left-10 w-72 h-72 bg-gradient-to-r from-orange-400 to-red-500 rounded-full opacity-10 blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full opacity-10 blur-3xl animate-pulse animation-delay-1000"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-gradient-to-r from-red-400 to-pink-500 rounded-full opacity-5 blur-3xl animate-pulse animation-delay-2000"></div>
        </div>
        <!-- Fire/Grill Pattern Overlay -->
        <div class="absolute inset-0 opacity-5">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="fire-pattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                        <path d="M10 0 Q15 10 10 20 Q5 10 10 0" fill="currentColor" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100" height="100" fill="url(#fire-pattern)"/>
            </svg>
        </div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center" data-aos="fade-up">
            <!-- Breadcrumb -->
            <nav class="flex justify-center mb-8">
                <ol class="flex items-center space-x-4 text-sm font-medium">
                    <li><a href="{{ url('/') }}" class="text-orange-200 hover:text-white transition-all duration-300 hover:scale-105">🏠 Beranda</a></li>
                    <li><svg class="w-4 h-4 text-orange-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
                    <li class="text-white font-bold">🔥 Menu Spesial</li>
                </ol>
            </nav>

            <!-- Enhanced Badge with Fire Icon -->
            <div class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-500/30 to-red-500/30 rounded-full text-sm font-bold mb-8 backdrop-blur-sm border border-orange-400/30 shadow-2xl transform hover:scale-105 transition-all duration-300">
                <span class="text-2xl mr-3 animate-bounce">🔥</span>
                <span class="bg-gradient-to-r from-yellow-200 to-orange-200 bg-clip-text text-transparent font-black">MENU TERBAIK AYAM BAKAR</span>
                <span class="text-2xl ml-3 animate-bounce animation-delay-500">🍗</span>
            </div>

            <!-- Main Title with Enhanced Typography -->
            <h1 class="text-6xl lg:text-8xl font-black mb-8 leading-tight">
                <span class="block bg-gradient-to-r from-yellow-300 via-orange-300 to-red-300 bg-clip-text text-transparent drop-shadow-2xl">
                    MENU
                </span>
                <span class="block bg-gradient-to-r from-orange-400 via-red-400 to-yellow-400 bg-clip-text text-transparent drop-shadow-2xl">
                    SPESIAL
                </span>
            </h1>
            
            <!-- Enhanced Description -->
            <div class="max-w-4xl mx-auto mb-12">
                <p class="text-2xl lg:text-3xl font-bold text-orange-100 mb-4 leading-relaxed">
                    🔥 Ayam Bakar Mindset 🔥
                </p>
                <p class="text-lg lg:text-xl text-orange-200 leading-relaxed">
                    Nikmati kelezatan ayam bakar terbaik dengan bumbu rahasia dan api arang yang memberikan cita rasa otentik. 
                    Setiap gigitan adalah pengalaman kuliner yang tak terlupakan!
                </p>
            </div>

            <!-- Enhanced Stats with Fire Theme -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto mt-16">
                <div class="group bg-gradient-to-br from-orange-500/20 to-red-500/20 backdrop-blur-sm rounded-3xl p-8 border border-orange-400/30 hover:border-orange-300/50 transition-all duration-300 transform hover:scale-105 hover:-translate-y-2">
                    <div class="text-5xl mb-4 group-hover:animate-bounce">🍗</div>
                    <div class="text-3xl font-black text-white mb-2">{{ $products->total() ?? $products->count() }}+</div>
                    <div class="text-orange-200 font-semibold">Menu Pilihan</div>
                </div>
                <div class="group bg-gradient-to-br from-red-500/20 to-yellow-500/20 backdrop-blur-sm rounded-3xl p-8 border border-red-400/30 hover:border-red-300/50 transition-all duration-300 transform hover:scale-105 hover:-translate-y-2">
                    <div class="text-5xl mb-4 group-hover:animate-bounce animation-delay-200">🔥</div>
                    <div class="text-3xl font-black text-white mb-2">100%</div>
                    <div class="text-red-200 font-semibold">Api Arang Asli</div>
                </div>
                <div class="group bg-gradient-to-br from-yellow-500/20 to-orange-500/20 backdrop-blur-sm rounded-3xl p-8 border border-yellow-400/30 hover:border-yellow-300/50 transition-all duration-300 transform hover:scale-105 hover:-translate-y-2">
                    <div class="text-5xl mb-4 group-hover:animate-bounce animation-delay-400">⚡</div>
                    <div class="text-3xl font-black text-white mb-2">24/7</div>
                    <div class="text-yellow-200 font-semibold">Siap Melayani</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 animate-float">
        <div class="text-6xl opacity-20">🔥</div>
    </div>
    <div class="absolute top-40 right-20 animate-float animation-delay-1000">
        <div class="text-4xl opacity-30">🍗</div>
    </div>
    <div class="absolute bottom-32 left-20 animate-float animation-delay-2000">
        <div class="text-5xl opacity-25">⚡</div>
    </div>
</section>

<!-- Products Section -->
<section class="py-16 bg-gradient-to-br from-gray-50 to-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        

        <!-- Products Grid -->
        @if($products->count() > 0)
            <div id="productsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 mb-16">
                @foreach($products as $index => $product)
                    <div class="product-card group bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 transform hover:-translate-y-2 hover:scale-105" 
                         data-aos="fade-up" data-aos-delay="{{ $index * 50 }}"
                         data-name="{{ strtolower($product->name) }}" 
                         data-price="{{ $product->price }}" 
                         data-views="{{ $product->total_views }}"
                         data-category="{{ $product->category ?? 'Makanan' }}"
                         data-featured="{{ $product->is_featured ? 'true' : 'false' }}">
                        
                        <!-- Product Image -->
                        <div class="relative overflow-hidden rounded-t-3xl bg-gradient-to-br from-gray-100 to-gray-200">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                     class="w-full h-72 object-cover group-hover:scale-125 transition-transform duration-700 filter group-hover:brightness-110">
                            @else
                                <div class="w-full h-72 bg-gradient-to-br from-orange-100 to-red-100 flex items-center justify-center">
                                    <div class="text-center">
                                        <div class="text-4xl font-bold text-orange-600 mb-2">{{ $product->name }}</div>
                                        <div class="text-lg text-gray-600">Produk Unggulan</div>
                                    </div>
                                </div>
                            @endif
                            
                            
                            <!-- Featured Badge -->
                            @if($product->is_featured)
                            <div class="absolute top-4 right-4 bg-gradient-to-r from-yellow-400 to-amber-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg animate-pulse">
                                ⭐ UNGGULAN
                            </div>
                            @endif
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-6">
                            <div class="mb-3">
                                <h3 class="text-xl font-bold text-gray-900 group-hover:text-orange-600 transition-colors duration-300">
                                    {{ $product->name }}
                                </h3>
                            </div>
                            
                            <p class="text-gray-600 mb-6 text-sm leading-relaxed line-clamp-3">
                                {{ Str::limit($product->description, 120) }}
                            </p>
                            
                            <!-- Price Section -->
                            <div class="bg-gradient-to-r from-orange-50 to-red-50 rounded-2xl p-4 mb-6 border border-orange-100">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-2xl font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">
                                            {{ $product->formatted_price }}
                                        </div>
                                        <div class="text-xs text-gray-500 font-medium">Per porsi</div>
                                    </div>
                                    
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="space-y-3">
                                <a href="{{ route('products.show', $product) }}" 
                                   class="block w-full bg-gradient-to-r from-orange-600 via-red-600 to-yellow-600 text-white text-center py-3 px-6 rounded-2xl font-bold hover:from-orange-700 hover:via-red-700 hover:to-yellow-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-orange-500/30 group/btn">
                                    <span class="flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2 group-hover/btn:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Lihat Detail Produk
                                    </span>
                                </a>
                            </div>
                        </div>
                        
                        <!-- Bottom Accent with Pulse Effect -->
                        <div class="absolute bottom-0 left-0 right-0 h-2 bg-gradient-to-r from-orange-500 via-red-500 via-yellow-500 to-orange-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-700 opacity-80"></div>
                        
                        <!-- Corner Decoration -->
                        <div class="absolute top-0 right-0 w-0 h-0 border-l-[30px] border-l-transparent border-t-[30px] border-t-orange-500 opacity-0 group-hover:opacity-20 transition-opacity duration-500"></div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center" data-aos="fade-up">
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                    {{ $products->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-20" data-aos="fade-up">
                <div class="bg-white rounded-3xl p-16 shadow-2xl border border-gray-100 max-w-2xl mx-auto">
                    <div class="text-8xl mb-6">🛍️</div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-4">Belum Ada Produk</h3>
                    <p class="text-xl text-gray-600 mb-8">Kami sedang menyiapkan produk-produk terbaik untuk Anda. Pantau terus!</p>
                    <a href="{{ url('/') }}" 
                       class="inline-flex items-center bg-gradient-to-r from-orange-600 to-red-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-orange-700 hover:to-red-700 transition-all duration-300 shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Enhanced JavaScript for filtering, search, and interactions -->
<script>
let currentFilters = {
    search: '',
    category: 'all',
    sort: 'featured'
};

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Add loading animation
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});

// Category filter functionality
document.querySelectorAll('.category-filter').forEach(button => {
    button.addEventListener('click', function() {
        const category = this.getAttribute('data-category');
        currentFilters.category = category;
        
        // Update button styles with smooth animation
        document.querySelectorAll('.category-filter').forEach(btn => {
            btn.classList.remove('active', 'bg-gradient-to-r', 'from-blue-600', 'to-indigo-600', 'text-white');
            btn.classList.add('bg-white', 'text-gray-700', 'border-2', 'border-gray-200');
        });
        
        this.classList.add('active', 'bg-gradient-to-r', 'from-blue-600', 'to-indigo-600', 'text-white');
        this.classList.remove('bg-white', 'text-gray-700', 'border-2', 'border-gray-200');
        
        applyFilters();
    });
});

// Search functionality removed as requested

// Enhanced sort functionality
document.getElementById('sortSelect').addEventListener('change', function() {
    currentFilters.sort = this.value;
    applySorting();
});

// Apply all filters
function applyFilters() {
    const products = document.querySelectorAll('.product-card');
    let visibleCount = 0;
    
    products.forEach((product, index) => {
        const productName = product.getAttribute('data-name');
        const productCategory = product.getAttribute('data-category') || 'Makanan';
        
        let shouldShow = true;
        
        // Search filter removed
        
        // Apply category filter
        if (currentFilters.category !== 'all' && productCategory !== currentFilters.category) {
            shouldShow = false;
        }
        
        // Animate visibility changes
        if (shouldShow) {
            visibleCount++;
            product.style.display = 'block';
            setTimeout(() => {
                product.style.opacity = '1';
                product.style.transform = 'translateY(0) scale(1)';
            }, index * 50);
        } else {
            product.style.opacity = '0';
            product.style.transform = 'translateY(20px) scale(0.95)';
            setTimeout(() => {
                product.style.display = 'none';
            }, 300);
        }
    });
    
    // Show/hide no results message
    showNoResultsMessage(visibleCount === 0);
    applySorting();
}

// Apply sorting to visible products
function applySorting() {
    const container = document.getElementById('productsContainer');
    const products = Array.from(container.querySelectorAll('.product-card[style*="display: block"], .product-card:not([style*="display: none"])'));
    
    products.sort((a, b) => {
        switch(currentFilters.sort) {
            case 'featured':
                const aFeatured = a.getAttribute('data-featured') === 'true';
                const bFeatured = b.getAttribute('data-featured') === 'true';
                if (aFeatured && !bFeatured) return -1;
                if (!aFeatured && bFeatured) return 1;
                return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
            case 'name':
                return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
            case 'price_low':
                return parseInt(a.getAttribute('data-price')) - parseInt(b.getAttribute('data-price'));
            case 'price_high':
                return parseInt(b.getAttribute('data-price')) - parseInt(a.getAttribute('data-price'));
            case 'views':
                return parseInt(b.getAttribute('data-views') || '0') - parseInt(a.getAttribute('data-views') || '0');
            default:
                return 0;
        }
    });
    
    // Re-append sorted products with animation
    products.forEach((product, index) => {
        container.appendChild(product);
        product.style.animationDelay = `${index * 0.1}s`;
    });
}

// Show/hide no results message
function showNoResultsMessage(show) {
    let noResultsDiv = document.getElementById('no-results-message');
    
    if (show) {
        if (!noResultsDiv) {
            noResultsDiv = document.createElement('div');
            noResultsDiv.id = 'no-results-message';
            noResultsDiv.className = 'col-span-full text-center py-20';
            noResultsDiv.innerHTML = `
                <div class="bg-white rounded-3xl p-16 shadow-2xl border border-gray-100 max-w-2xl mx-auto" data-aos="fade-up">
                    <div class="text-8xl mb-6 animate-bounce">🔍</div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-4">Produk Tidak Ditemukan</h3>
                    <p class="text-xl text-gray-600 mb-8">Maaf, tidak ada produk yang sesuai dengan pencarian atau filter Anda.</p>
                    <button onclick="location.reload()" class="inline-flex items-center bg-gradient-to-r from-orange-600 to-red-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-orange-700 hover:to-red-700 transition-all duration-300 shadow-lg transform hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Muat Ulang
                    </button>
                </div>
            `;
            document.getElementById('productsContainer').appendChild(noResultsDiv);
        }
        noResultsDiv.style.display = 'block';
    } else {
        if (noResultsDiv) {
            noResultsDiv.style.display = 'none';
        }
    }
}

// Reset all filters
function resetFilters() {
    currentFilters = { search: '', category: 'all', sort: 'featured' };
    
    // Search input removed
    
    // Reset category buttons
    document.querySelectorAll('.category-filter').forEach(btn => {
        btn.classList.remove('active', 'bg-gradient-to-r', 'from-blue-600', 'to-indigo-600', 'text-white');
        btn.classList.add('bg-white', 'text-gray-700', 'border-2', 'border-gray-200');
    });
    document.querySelector('.category-filter[data-category="all"]').classList.add('active', 'bg-gradient-to-r', 'from-blue-600', 'to-indigo-600', 'text-white');
    document.querySelector('.category-filter[data-category="all"]').classList.remove('bg-white', 'text-gray-700', 'border-2', 'border-gray-200');
    
    // Reset sort
    document.getElementById('sortSelect').value = 'featured';
    
    applyFilters();
}

// Enhanced view toggle functionality
document.querySelectorAll('.view-toggle').forEach(button => {
    button.addEventListener('click', function() {
        const view = this.getAttribute('data-view');
        const container = document.getElementById('productsContainer');
        
        // Update button styles
        document.querySelectorAll('.view-toggle').forEach(btn => {
            btn.classList.remove('bg-gradient-to-r', 'from-blue-500', 'to-indigo-600', 'text-white', 'shadow-lg');
            btn.classList.add('text-gray-600', 'hover:text-gray-900', 'hover:bg-white');
        });
        this.classList.add('bg-gradient-to-r', 'from-blue-500', 'to-indigo-600', 'text-white', 'shadow-lg');
        this.classList.remove('text-gray-600', 'hover:text-gray-900', 'hover:bg-white');
        
        // Update container layout with animation
        if (view === 'list') {
            container.className = 'space-y-6 mb-16';
            document.querySelectorAll('.product-card').forEach((card, index) => {
                card.classList.add('lg:flex', 'lg:items-center');
                card.style.animationDelay = `${index * 0.1}s`;
            });
        } else {
            container.className = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 mb-16';
            document.querySelectorAll('.product-card').forEach((card, index) => {
                card.classList.remove('lg:flex', 'lg:items-center');
                card.style.animationDelay = `${index * 0.1}s`;
            });
        }
    });
});

// Enhanced quick order function
function quickOrder(productName, price, whatsapp) {
    // Show loading state
    const button = event.target.closest('button');
    const originalContent = button.innerHTML;
    button.innerHTML = `
        <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    `;
    
    setTimeout(() => {
        const message = `🍽️ *Halo dari Website!*\n\nSaya tertarik dengan:\n📦 *${productName}*\n💰 ${price}\n\nBisakah saya mendapatkan informasi lebih lanjut?\n\nTerima kasih! 😊`;
        const whatsappUrl = `https://wa.me/${whatsapp}?text=${encodeURIComponent(message)}`;
        window.open(whatsappUrl, '_blank');
        
        // Reset button
        button.innerHTML = originalContent;
        
        // Show success feedback
        button.classList.add('animate-pulse');
        setTimeout(() => button.classList.remove('animate-pulse'), 1000);
    }, 500);
}

// Add smooth hover effects to product cards
document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-8px) scale(1.02)';
        this.style.boxShadow = '0 25px 50px -12px rgba(249, 115, 22, 0.25)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
        this.style.boxShadow = '0 20px 25px -5px rgba(0, 0, 0, 0.1)';
    });
});

// Add parallax effect to hero section
window.addEventListener('scroll', function() {
    const scrolled = window.pageYOffset;
    const parallax = document.querySelector('.bg-gradient-to-br');
    if (parallax) {
        const speed = scrolled * 0.5;
        parallax.style.transform = `translateY(${speed}px)`;
    }
});
</script>
@endsection
