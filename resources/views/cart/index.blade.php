@extends('layouts.app')

@section('title', 'Keranjang Belanja - Ayam Bakar Mindset')
@section('description', 'Kelola pesanan Anda dan lanjutkan ke checkout')

@section('content')
<div class="bg-gradient-to-br from-gray-50 to-orange-50 min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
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
                        <span class="text-orange-600 font-semibold">🛒 Keranjang</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                <span class="bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">
                    Keranjang Belanja
                </span>
            </h1>
            <p class="text-lg text-gray-600">Kelola pesanan Anda sebelum melanjutkan ke checkout</p>
        </div>

        <!-- Cart Content -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <!-- Cart Items -->
            <div class="p-8">
                <div id="cartItemsContainer">
                    <!-- Items will be populated by JavaScript -->
                </div>

                <!-- Empty Cart State -->
                <div id="emptyCartState" class="text-center py-16 hidden">
                    <div class="text-8xl mb-6">🛒</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Keranjang Masih Kosong</h3>
                    <p class="text-lg text-gray-600 mb-8 max-w-md mx-auto">
                        Belum ada produk di keranjang Anda. Silakan pilih produk favorit Anda terlebih dahulu.
                    </p>
                    <a href="{{ route('products.index') }}" 
                       class="inline-flex items-center bg-gradient-to-r from-orange-600 to-red-600 text-white px-8 py-4 rounded-2xl font-semibold text-lg hover:from-orange-700 hover:to-red-700 transform hover:scale-105 transition-all duration-300 shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
                        </svg>
                        Mulai Belanja
                    </a>
                </div>
            </div>

            <!-- Cart Summary -->
            <div id="cartSummary" class="bg-gradient-to-r from-orange-50 to-red-50 border-t border-gray-100 p-8 hidden">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <!-- Total -->
                    <div class="flex-1">
                        <div class="text-center lg:text-left">
                            <div class="text-sm text-gray-600 mb-2">Total Pesanan:</div>
                            <div id="cartTotal" class="text-4xl font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">
                                Rp 0
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('products.index') }}" 
                           class="px-8 py-4 bg-gray-200 text-gray-700 rounded-2xl font-semibold hover:bg-gray-300 transition-all duration-300 text-center">
                            Lanjut Belanja
                        </a>
                        @if($umkm && $umkm->whatsapp)
                        <button onclick="orderViaWhatsApp()" 
                                class="px-8 py-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-2xl font-semibold hover:from-green-600 hover:to-green-700 transition-all duration-300 shadow-lg flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                            Pesan via WhatsApp
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let cart = JSON.parse(localStorage.getItem('umkm_cart') || '[]');

function updateCartDisplay() {
    const cartContainer = document.getElementById('cartItemsContainer');
    const cartTotal = document.getElementById('cartTotal');
    const emptyState = document.getElementById('emptyCartState');
    const cartSummary = document.getElementById('cartSummary');
    
    if (cart.length === 0) {
        cartContainer.innerHTML = '';
        emptyState.classList.remove('hidden');
        cartSummary.classList.add('hidden');
        cartTotal.textContent = 'Rp 0';
        return;
    }
    
    emptyState.classList.add('hidden');
    cartSummary.classList.remove('hidden');
    
    let total = 0;
    cartContainer.innerHTML = cart.map(item => {
        const itemPrice = parseFloat(item.price.replace(/[^0-9]/g, ''));
        const itemTotal = itemPrice * item.quantity;
        total += itemTotal;
        
        return `
            <div class="flex items-center justify-between p-6 bg-gradient-to-r from-gray-50 to-orange-50 rounded-2xl mb-4 border border-gray-100 hover:shadow-md transition-all duration-300">
                <div class="flex-1">
                    <h4 class="font-bold text-lg text-gray-900 mb-1">${item.name}</h4>
                    <p class="text-sm text-gray-600 mb-2">${item.price} per unit</p>
                    <p class="text-sm font-semibold text-orange-600">Subtotal: Rp ${itemTotal.toLocaleString('id-ID')}</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3 bg-white rounded-xl p-2 shadow-sm">
                        <button onclick="updateQuantity('${item.id}', ${item.quantity - 1})" 
                                class="w-8 h-8 bg-gray-200 rounded-lg text-sm hover:bg-gray-300 transition-colors duration-200 flex items-center justify-center font-bold">-</button>
                        <span class="w-12 text-center font-semibold text-lg">${item.quantity}</span>
                        <button onclick="updateQuantity('${item.id}', ${item.quantity + 1})" 
                                class="w-8 h-8 bg-gray-200 rounded-lg text-sm hover:bg-gray-300 transition-colors duration-200 flex items-center justify-center font-bold">+</button>
                    </div>
                    <button onclick="removeFromCart('${item.id}')" 
                            class="w-10 h-10 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors duration-200 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        `;
    }).join('');
    
    cartTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
}

function removeFromCart(id) {
    cart = cart.filter(item => item.id !== id);
    localStorage.setItem('umkm_cart', JSON.stringify(cart));
    updateCartDisplay();
    showNotification('Produk dihapus dari keranjang');
}

function updateQuantity(id, newQuantity) {
    if (newQuantity <= 0) {
        removeFromCart(id);
        return;
    }
    
    const item = cart.find(item => item.id === id);
    if (item) {
        item.quantity = newQuantity;
        localStorage.setItem('umkm_cart', JSON.stringify(cart));
        updateCartDisplay();
    }
}

function orderViaWhatsApp() {
    if (cart.length === 0) {
        alert('Keranjang masih kosong!');
        return;
    }
    
    let message = 'Halo, saya ingin memesan:%0A%0A';
    let total = 0;
    
    cart.forEach(item => {
        const itemPrice = parseFloat(item.price.replace(/[^0-9]/g, ''));
        const itemTotal = itemPrice * item.quantity;
        total += itemTotal;
        
        message += `*${item.name}*%0A`;
        message += `Harga: ${item.price}%0A`;
        message += `Jumlah: ${item.quantity}%0A`;
        message += `Subtotal: Rp ${itemTotal.toLocaleString('id-ID')}%0A%0A`;
    });
    
    message += `*Total: Rp ${total.toLocaleString('id-ID')}*%0A%0A`;
    message += 'Mohon konfirmasi pesanan ini. Terima kasih!';
    
    @if($umkm && $umkm->whatsapp)
        const whatsappUrl = `https://wa.me/{{ $umkm->whatsapp }}?text=${message}`;
        window.open(whatsappUrl, '_blank');
        
        // Clear cart after ordering
        cart = [];
        localStorage.setItem('umkm_cart', JSON.stringify(cart));
        updateCartDisplay();
        
        showNotification('Pesanan dikirim via WhatsApp! Keranjang telah dikosongkan.');
    @endif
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

// Initialize cart display
updateCartDisplay();
</script>
@endsection
