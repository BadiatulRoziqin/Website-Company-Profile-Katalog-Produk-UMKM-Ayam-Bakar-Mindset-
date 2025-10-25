@extends('layouts.app')

@section('title', $product->name . ' - ' . ($umkm ? $umkm->name : 'UMKM'))
@section('description', $product->description)

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-orange-600 transition-colors duration-300">🏠 Home</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="mx-2 text-orange-400">/</span>
                        <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-orange-600 transition-colors duration-300">🔥 Menu</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <span class="mx-2 text-orange-400">/</span>
                        <span class="text-orange-600 font-semibold">{{ $product->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Product Detail -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Product Image -->
                <div class="p-8">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                             class="w-full h-96 object-cover rounded-lg shadow-md">
                    @else
                        <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="text-6xl">🍽️</span>
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="p-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                    
                    <div class="mb-6">
                        <span class="text-4xl font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">{{ $product->formatted_price }}</span>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Deskripsi</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                    </div>

                    <div class="mb-6">
                        <div class="flex items-center text-sm text-gray-500">
                            <span>📅 Ditambahkan {{ $product->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    <!-- Order Buttons -->
                    <div class="space-y-4">
                        @if($umkm && $umkm->whatsapp)
                            <a href="https://wa.me/{{ $umkm->whatsapp }}?text=Halo, saya tertarik untuk memesan produk *{{ $product->name }}* seharga {{ $product->formatted_price }}.%0A%0A{{ $product->description }}%0A%0AMohon informasi lebih lanjut. Terima kasih!" 
                               target="_blank"
                               class="w-full bg-green-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-green-700 transition duration-300 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.017 1l-.011.002A10.986 10.986 0 001.021 12c0 1.967.516 3.813 1.421 5.418L1 23l5.682-1.491A10.959 10.959 0 0012.017 23C18.624 23 24 17.624 24 11.017S18.624 1 12.017 1zM12.017 21.5A9.455 9.455 0 017.03 20.11l-.679-.356-2.817.741.75-2.746-.389-.71A9.442 9.442 0 012.5 11.017 9.517 9.517 0 0112.017 1.5a9.517 9.517 0 010 19zM16.25 14.5c-.11-.03-1.37-.67-1.58-.75-.21-.08-.36-.12-.51.12-.15.24-.58.74-.71.89-.13.15-.26.17-.48.06-.22-.11-.93-.34-1.77-1.09-.65-.58-1.09-1.3-1.22-1.52-.13-.22-.01-.34.1-.45.1-.1.22-.26.33-.39.11-.13.15-.22.22-.37.07-.15.04-.28-.02-.39-.06-.11-.51-1.24-.7-1.7-.19-.44-.38-.38-.51-.39h-.43c-.15 0-.39.06-.59.28-.2.22-.77.75-.77 1.83s.79 2.12.9 2.27c.11.15 1.55 2.37 3.76 3.32.53.23.94.37 1.26.47.53.17 1.01.14 1.39.08.42-.06 1.3-.53 1.48-1.04.18-.51.18-.95.13-1.04-.05-.09-.2-.15-.42-.26z"/>
                                </svg>
                                Pesan via WhatsApp
                            </a>
                        @endif

                        <button onclick="addToCartAndRedirect('{{ $product->id }}', '{{ $product->name }}', '{{ $product->formatted_price }}')"
                                class="w-full bg-gradient-to-r from-orange-600 to-red-600 text-white py-3 px-6 rounded-lg font-semibold hover:from-orange-700 hover:to-red-700 transition-all duration-300 shadow-lg transform hover:scale-105">
                            🛒 Tambah ke Keranjang
                        </button>
                    </div>

                    <!-- Store Info -->
                    @if($umkm)
                        <div class="mt-8 p-6 bg-gradient-to-r from-orange-50 to-red-50 rounded-xl border border-orange-200">
                            <h4 class="font-bold text-orange-800 mb-4 flex items-center">
                                <span class="text-2xl mr-2">🏪</span>
                                Informasi Toko
                            </h4>
                            <div class="space-y-3">
                                <p class="text-sm font-semibold text-gray-800 flex items-center">
                                    <span class="text-lg mr-2">🔥</span>
                                    {{ $umkm->name }}
                                </p>
                                <p class="text-sm text-gray-700 flex items-center">
                                    <span class="text-lg mr-2">📍</span>
                                    {{ $umkm->address }}
                                </p>
                                <p class="text-sm text-gray-700 flex items-center">
                                    <span class="text-lg mr-2">📞</span>
                                    {{ $umkm->phone }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Produk Lainnya</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition duration-300 overflow-hidden">
                            <div class="relative">
                                @if($relatedProduct->image)
                                    <img src="{{ asset('storage/' . $relatedProduct->image) }}" alt="{{ $relatedProduct->name }}" 
                                         class="w-full h-40 object-cover">
                                @else
                                    <div class="w-full h-40 bg-gray-200 flex items-center justify-center">
                                        <span class="text-3xl">🍽️</span>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="p-4">
                                <h3 class="font-semibold mb-2 text-sm">{{ $relatedProduct->name }}</h3>
                                <p class="text-gray-600 text-xs mb-3 line-clamp-2">{{ Str::limit($relatedProduct->description, 60) }}</p>
                                
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-lg font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">{{ $relatedProduct->formatted_price }}</span>
                                </div>
                                
                                <a href="{{ route('products.show', $relatedProduct) }}" 
                                   class="w-full bg-gradient-to-r from-orange-600 to-red-600 text-white text-center py-2 px-3 rounded-lg hover:from-orange-700 hover:to-red-700 transition-all duration-300 text-sm transform hover:scale-105 shadow-lg">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>


<script>
let cart = JSON.parse(localStorage.getItem('umkm_cart') || '[]');

function addToCartAndRedirect(id, name, price) {
    const existingItem = cart.find(item => item.id === id);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            quantity: 1
        });
    }
    
    localStorage.setItem('umkm_cart', JSON.stringify(cart));
    
    // Show success notification
    showNotification('Produk berhasil ditambahkan ke keranjang!');
    
    // Redirect to cart page after a short delay
    setTimeout(() => {
        window.location.href = '{{ route("cart.index") }}';
    }, 1000);
}

function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
@endsection
