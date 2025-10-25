<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website UMKM')</title>
    <meta name="description" content="@yield('description', 'Website Company Profile dan Katalog Produk UMKM')">
    
    <!-- Google Fonts - Inter for modern typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', 'Poppins', system-ui, sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #ea580c 0%, #dc2626 50%, #b91c1c 100%); }
        .gradient-hero { background: linear-gradient(135deg, #ea580c 0%, #dc2626 25%, #b91c1c 50%, #fed7aa 100%); }
        .text-gradient { background: linear-gradient(135deg, #ea580c, #dc2626); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .logo-glow { text-shadow: 0 0 20px rgba(234, 88, 12, 0.3); }
        
        /* Custom Floating Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        @keyframes floatReverse {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(20px) rotate(-5deg); }
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        .animate-float-reverse {
            animation: floatReverse 8s ease-in-out infinite;
        }
        
        /* Animation Delays */
        .animation-delay-200 { animation-delay: 0.2s; }
        .animation-delay-400 { animation-delay: 0.4s; }
        .animation-delay-500 { animation-delay: 0.5s; }
        .animation-delay-1000 { animation-delay: 1s; }
        .animation-delay-2000 { animation-delay: 2s; }
        
        /* Enhanced Gradient Animations */
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .gradient-animated {
            background: linear-gradient(-45deg, #ea580c, #dc2626, #b91c1c, #f97316);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }
    </style>
</head>
<body class="bg-white text-gray-900 font-inter antialiased">
    <!-- Professional Navbar -->
    <nav class="bg-white/98 backdrop-blur-lg shadow-xl sticky top-0 z-50 border-b border-orange-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Brand Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center space-x-4 group">
                        <div class="relative">
                            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-orange-500/25 transition-all duration-300 group-hover:scale-105">
                                <span class="text-2xl">🍗</span>
                            </div>
                            <div class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full border-2 border-white animate-pulse"></div>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-black text-gradient logo-glow group-hover:scale-105 transition-transform duration-300">
                                AYAM BAKAR
                            </span>
                            <span class="text-lg font-bold text-orange-600 -mt-1 group-hover:text-red-600 transition-colors duration-300">
                                MINDSET
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Professional Desktop Menu -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-center space-x-8">
                        <a href="{{ route('home') }}" class="text-black hover:text-orange-600 px-4 py-3 text-sm font-bold transition-all duration-300 relative group">
                            <span class="flex items-center space-x-2">
                                <span class="text-lg">🏠</span>
                                <span>Home</span>
                            </span>
                            <span class="absolute bottom-0 left-0 w-0 h-1 bg-gradient-to-r from-orange-500 to-red-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
                        </a>
                        <a href="{{ route('products.index') }}" class="text-black hover:text-orange-600 px-4 py-3 text-sm font-bold transition-all duration-300 relative group">
                            <span class="flex items-center space-x-2">
                                <span class="text-lg">🍗</span>
                                <span>Menu</span>
                            </span>
                            <span class="absolute bottom-0 left-0 w-0 h-1 bg-gradient-to-r from-orange-500 to-red-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
                        </a>
                        <a href="{{ route('home') }}#testimonials" class="text-black hover:text-orange-600 px-4 py-3 text-sm font-bold transition-all duration-300 relative group">
                            <span class="flex items-center space-x-2">
                                <span class="text-lg">💬</span>
                                <span>Testimoni</span>
                            </span>
                            <span class="absolute bottom-0 left-0 w-0 h-1 bg-gradient-to-r from-orange-500 to-red-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
                        </a>
                        <a href="{{ route('home') }}#contact" class="text-black hover:text-orange-600 px-4 py-3 text-sm font-bold transition-all duration-300 relative group">
                            <span class="flex items-center space-x-2">
                                <span class="text-lg">📞</span>
                                <span>Kontak</span>
                            </span>
                            <span class="absolute bottom-0 left-0 w-0 h-1 bg-gradient-to-r from-orange-500 to-red-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
                        </a>
                        <a href="{{ route('cart.index') }}" class="text-black hover:text-orange-600 px-4 py-3 text-sm font-bold transition-all duration-300 relative group">
                            <span class="flex items-center space-x-2">
                                <span class="text-lg">🛒</span>
                                <span>Keranjang</span>
                                <span id="cartCount" class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-1 hidden">0</span>
                            </span>
                            <span class="absolute bottom-0 left-0 w-0 h-1 bg-gradient-to-r from-orange-500 to-red-500 group-hover:w-full transition-all duration-300 rounded-full"></span>
                        </a>
                        
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="bg-gradient-to-r from-orange-600 to-red-600 text-white px-8 py-3 rounded-full text-sm font-black hover:from-orange-700 hover:to-red-700 transition-all duration-300 shadow-xl hover:shadow-orange-500/25 transform hover:-translate-y-1 hover:scale-105">
                                <span class="flex items-center space-x-2">
                                    <span class="text-base">📊</span>
                                    <span>Dashboard</span>
                                </span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="bg-gradient-to-r from-orange-600 to-red-600 text-white px-8 py-3 rounded-full text-sm font-black hover:from-orange-700 hover:to-red-700 transition-all duration-300 shadow-xl hover:shadow-orange-500/25 transform hover:-translate-y-1 hover:scale-105">
                                <span class="flex items-center space-x-2">
                                    <span class="text-base">🔑</span>
                                    <span>Login Admin</span>
                                </span>
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button type="button" id="mobile-menu-button" class="text-gray-700 hover:text-orange-600 focus:outline-none p-3 rounded-xl hover:bg-orange-50 transition-all duration-300 border border-transparent hover:border-orange-200">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Professional Mobile Menu -->
        <div id="mobile-menu" class="md:hidden hidden">
            <div class="px-6 pt-4 pb-6 space-y-3 bg-white border-t border-orange-100 shadow-2xl">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 text-black hover:text-orange-600 hover:bg-orange-50 px-4 py-4 text-base font-bold rounded-xl transition-all duration-300 border border-transparent hover:border-orange-200">
                    <span class="text-xl">🏠</span>
                    <span>Home</span>
                </a>
                <a href="{{ route('products.index') }}" class="flex items-center space-x-3 text-black hover:text-orange-600 hover:bg-orange-50 px-4 py-4 text-base font-bold rounded-xl transition-all duration-300 border border-transparent hover:border-orange-200">
                    <span class="text-xl">🍗</span>
                    <span>Menu</span>
                </a>
                <a href="{{ route('home') }}#testimonials" class="flex items-center space-x-3 text-black hover:text-orange-600 hover:bg-orange-50 px-4 py-4 text-base font-bold rounded-xl transition-all duration-300 border border-transparent hover:border-orange-200">
                    <span class="text-xl">💬</span>
                    <span>Testimoni</span>
                </a>
                <a href="{{ route('home') }}#contact" class="flex items-center space-x-3 text-black hover:text-orange-600 hover:bg-orange-50 px-4 py-4 text-base font-bold rounded-xl transition-all duration-300 border border-transparent hover:border-orange-200">
                    <span class="text-xl">📞</span>
                    <span>Kontak</span>
                </a>
                <a href="{{ route('cart.index') }}" class="flex items-center space-x-3 text-black hover:text-orange-600 hover:bg-orange-50 px-4 py-4 text-base font-bold rounded-xl transition-all duration-300 border border-transparent hover:border-orange-200">
                    <span class="text-xl">🛒</span>
                    <span>Keranjang</span>
                    <span id="mobileCartCount" class="bg-red-500 text-white text-xs rounded-full px-2 py-1 ml-1 hidden">0</span>
                </a>
                
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center space-x-3 bg-gradient-to-r from-orange-600 to-red-600 text-white px-6 py-4 text-base font-black rounded-xl mt-6 shadow-lg hover:shadow-orange-500/25 transition-all duration-300">
                        <span class="text-xl">📊</span>
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex items-center justify-center space-x-3 bg-gradient-to-r from-orange-600 to-red-600 text-white px-6 py-4 text-base font-black rounded-xl mt-6 shadow-lg hover:shadow-orange-500/25 transition-all duration-300">
                        <span class="text-xl">🔑</span>
                        <span>Login Admin</span>
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Modern Footer -->
    <footer class="gradient-bg text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <!-- Company Info -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        @if(isset($umkm) && $umkm && $umkm->logo)
                            <img src="{{ asset('storage/' . $umkm->logo) }}" alt="{{ $umkm->name }}" class="h-12 w-12 object-cover rounded-xl">
                        @endif
                        <h3 class="text-2xl font-bold">
                            @if(isset($umkm) && $umkm)
                                {{ $umkm->name }}
                            @else
                                UMKM
                            @endif
                        </h3>
                    </div>
                    @if(isset($umkm) && $umkm)
                        <p class="text-blue-100 mb-6 text-lg leading-relaxed">{{ Str::limit($umkm->description, 150) }}</p>
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-blue-200 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <p class="text-blue-100">{{ $umkm->address }}</p>
                        </div>
                    @endif
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-xl font-bold mb-6">Menu Cepat</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-blue-100 hover:text-white transition duration-300 flex items-center group">
                            <svg class="w-4 h-4 mr-2 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                            Home
                        </a></li>
                        <li><a href="{{ route('products.index') }}" class="text-blue-100 hover:text-white transition duration-300 flex items-center group">
                            <svg class="w-4 h-4 mr-2 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                            Produk
                        </a></li>
                        <li><a href="{{ route('home') }}#testimonials" class="text-blue-100 hover:text-white transition duration-300 flex items-center group">
                            <svg class="w-4 h-4 mr-2 opacity-70 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                            Testimoni
                        </a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-xl font-bold mb-6">Hubungi Kami</h3>
                    @if(isset($umkm) && $umkm)
                        <div class="space-y-4">
                            <div class="flex items-center space-x-3">
                                <div class="bg-white/20 p-2 rounded-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <span class="text-blue-100">{{ $umkm->phone }}</span>
                            </div>
                            @if($umkm->email)
                                <div class="flex items-center space-x-3">
                                    <div class="bg-white/20 p-2 rounded-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <span class="text-blue-100">{{ $umkm->email }}</span>
                                </div>
                            @endif
                            @if($umkm->whatsapp)
                                <a href="https://wa.me/{{ $umkm->whatsapp }}" target="_blank" 
                                   class="flex items-center space-x-3 group hover:bg-white/10 p-2 rounded-lg transition-all duration-300">
                                    <div class="bg-green-500 p-2 rounded-lg group-hover:bg-green-400 transition-colors duration-300">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12.017 1l-.011.002A10.986 10.986 0 001.021 12c0 1.967.516 3.813 1.421 5.418L1 23l5.682-1.491A10.959 10.959 0 0012.017 23C18.624 23 24 17.624 24 11.017S18.624 1 12.017 1z"/>
                                        </svg>
                                    </div>
                                    <span class="text-blue-100 group-hover:text-white font-semibold">WhatsApp</span>
                                </a>
                            @endif
                            
                            <!-- Social Media Links -->
                            <div class="pt-4">
                                <p class="text-blue-100 mb-3 font-semibold">Ikuti Kami:</p>
                                <div class="flex space-x-3">
                                    <a href="#" class="bg-white/20 hover:bg-white/30 p-2 rounded-lg transition-all duration-300 group">
                                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                        </svg>
                                    </a>
                                    <a href="#" class="bg-white/20 hover:bg-white/30 p-2 rounded-lg transition-all duration-300 group">
                                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                                        </svg>
                                    </a>
                                    <a href="#" class="bg-white/20 hover:bg-white/30 p-2 rounded-lg transition-all duration-300 group">
                                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.172.102.03.199-.017.227-.119.203-.850.691-2.433.691-2.433s-.09-.181-.09-.446c0-.402.402-.402.402 0 0 .265-.09.446-.09.446s.488 1.583.691 2.433c.028.102.125.149.227.119.495-.029.889-1.139.889-2.172 0-2.637-1.999-5.199-5.409-5.199-2.945 0-5.008 2.008-5.008 4.869 0 3.242 1.640 5.487 3.768 5.487 1.175 0 2.060-.972 1.775-2.165-.339-1.425-.992-2.963-.992-3.992 0-.919.494-1.688 1.518-1.688 1.201 0 2.168 1.248 2.168 2.911 0 1.061-.359 1.781-.359 1.781s1.187 5.02 1.406 5.957c.240 1.036.146 2.490.041 3.439C20.883 21.404 24.041 17.066 24.041 11.987 24.041 5.367 18.674.029 12.017.029z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="border-t border-white/20 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-blue-100 text-sm">
                        © {{ date('Y') }} 
                        @if(isset($umkm) && $umkm)
                            {{ $umkm->name }}
                        @else
                            UMKM
                        @endif
                        . Semua hak dilindungi.
                    </p>
                    <div class="flex items-center space-x-6 mt-4 md:mt-0">
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="text-blue-100 hover:text-white text-sm transition-colors duration-300">Admin Panel</a>
                        @endauth
                        <p class="text-blue-200 text-sm">Dibuat dengan ❤️ untuk UMKM Indonesia</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Professional WhatsApp Float Button -->
    @if(isset($umkm) && $umkm && $umkm->whatsapp)
        <div class="fixed bottom-6 right-6 z-50">
            <!-- WhatsApp Button with pulse effect -->
            <div class="relative">
                <!-- Pulse rings -->
                <div class="absolute inset-0 rounded-full bg-green-500 opacity-20 animate-ping"></div>
                <div class="absolute inset-0 rounded-full bg-green-500 opacity-40 animate-pulse"></div>
                
                <!-- Main button -->
                <a href="https://wa.me/6289633798626?text=Halo%20Ayam%20Bakar%20Mindset!%20Saya%20tertarik%20dengan%20menu%20Anda%20🔥🍗" target="_blank" 
                   class="relative group bg-gradient-to-br from-green-500 via-green-600 to-green-700 text-white p-5 rounded-full shadow-2xl hover:shadow-green-500/50 transition-all duration-300 transform hover:scale-105 block border-4 border-white/20 backdrop-blur-sm">
                    
                    <!-- WhatsApp Icon -->
                    <svg class="w-8 h-8 drop-shadow-lg" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                    </svg>
                    
                </a>
                
                <!-- Enhanced tooltip -->
                <div class="absolute bottom-full right-0 mb-4 opacity-0 group-hover:opacity-100 transition-all duration-300 pointer-events-none transform translate-y-2 group-hover:translate-y-0">
                    <div class="bg-gradient-to-r from-gray-900 to-gray-800 text-white text-sm py-3 px-5 rounded-2xl shadow-2xl border border-gray-700 backdrop-blur-sm">
                        <div class="flex items-center space-x-2">
                            <span class="text-green-400">●</span>
                            <span class="font-semibold">Chat WhatsApp</span>
                        </div>
                        <p class="text-xs text-gray-300 mt-1">Online - Respon Cepat</p>
                        <!-- Tooltip arrow -->
                        <div class="absolute top-full right-6 w-0 h-0 border-l-[6px] border-l-transparent border-r-[6px] border-r-transparent border-t-[6px] border-t-gray-800"></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- AOS Animation Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Scripts -->
    <script>
        // Initialize AOS animations
        AOS.init({
            duration: 1000,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });

        // Mobile Menu Toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Smooth scroll for anchor links
        document.addEventListener('DOMContentLoaded', function() {
            const anchorLinks = document.querySelectorAll('a[href^="#"]');
            
            anchorLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Update cart count in header
            updateCartCount();
        });

        // Cart count functionality
        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('umkm_cart') || '[]');
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            
            const cartCountElement = document.getElementById('cartCount');
            const mobileCartCountElement = document.getElementById('mobileCartCount');
            
            if (totalItems > 0) {
                if (cartCountElement) {
                    cartCountElement.textContent = totalItems;
                    cartCountElement.classList.remove('hidden');
                }
                if (mobileCartCountElement) {
                    mobileCartCountElement.textContent = totalItems;
                    mobileCartCountElement.classList.remove('hidden');
                }
            } else {
                if (cartCountElement) {
                    cartCountElement.classList.add('hidden');
                }
                if (mobileCartCountElement) {
                    mobileCartCountElement.classList.add('hidden');
                }
            }
        }

        // Listen for storage changes to update cart count across tabs
        window.addEventListener('storage', function(e) {
            if (e.key === 'umkm_cart') {
                updateCartCount();
            }
        });
    </script>
</body>
</html>
