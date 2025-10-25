@extends('layouts.app')

@section('title', 'Ayam Bakar Mindset - Cita Rasa Autentik yang Menggugah Selera')
@section('description', 'Nikmati kelezatan ayam bakar terbaik dengan bumbu rahasia yang telah terbukti. Ayam Bakar Mindset - Mengubah Mindset Anda tentang Ayam Bakar!')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-orange-600 via-red-700 to-yellow-800">
        <!-- Background Elements -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
        <!-- Grilled Chicken Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-20 text-9xl transform rotate-12 animate-pulse">🔥</div>
            <div class="absolute top-40 right-32 text-8xl transform -rotate-12 animate-pulse animation-delay-1000">🍗</div>
            <div class="absolute bottom-32 left-1/3 text-7xl transform rotate-45 animate-pulse animation-delay-2000">🔥</div>
            <div class="absolute bottom-20 right-20 text-6xl transform -rotate-45 animate-pulse animation-delay-3000">🍗</div>
        </div>
        <!-- Smoke Effect -->
        <div class="absolute top-10 left-10 w-72 h-72 bg-gradient-to-r from-orange-400 to-red-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
        <div class="absolute top-40 right-20 w-96 h-96 bg-gradient-to-r from-red-400 to-yellow-600 rounded-full mix-blend-multiply filter blur-3xl opacity-25 animate-pulse animation-delay-2000"></div>
        <div class="absolute bottom-20 left-1/3 w-80 h-80 bg-gradient-to-r from-yellow-400 to-orange-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse animation-delay-4000"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center text-white">

                <h1 class="text-6xl md:text-8xl font-black mb-6 leading-tight" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <span class="bg-gradient-to-r from-white via-yellow-100 to-orange-200 bg-clip-text text-transparent hover:scale-105 transition-transform duration-500 inline-block">
                        AYAM BAKAR
                    </span>
                    <br>
                    <span class="bg-gradient-to-r from-yellow-300 via-orange-300 to-red-300 bg-clip-text text-transparent hover:scale-105 transition-transform duration-500 inline-block text-5xl md:text-7xl">
                        MINDSET
                    </span>
                </h1>
                
                <p class="text-xl md:text-3xl mb-4 text-yellow-100 font-bold leading-relaxed" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                    Mengubah Mindset Anda tentang Ayam Bakar!
                </p>
                <p class="text-lg md:text-xl mb-8 text-orange-100 font-light leading-relaxed max-w-4xl mx-auto" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="500">
                    Nikmati kelezatan ayam bakar autentik dengan bumbu rahasia yang telah teruji waktu. Setiap gigitan memberikan pengalaman kuliner yang tak terlupakan dengan cita rasa yang menggugah selera.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-6 justify-center items-center" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                    <a href="{{ route('products.index') }}" class="group relative px-10 py-5 bg-gradient-to-r from-white to-yellow-50 text-orange-600 font-black text-lg rounded-full hover:shadow-2xl transform hover:scale-105 transition-all duration-300 overflow-hidden hover:from-yellow-50 hover:to-white border-2 border-yellow-300">
                        <div class="absolute inset-0 bg-gradient-to-r from-orange-400 to-red-500 opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                        <span class="relative flex items-center">
                            <span class="text-2xl mr-3 group-hover:animate-bounce">🍗</span>
                            LIHAT MENU KAMI
                        </span>
                    </a>
                    
                    <a href="https://wa.me/6289633798626?text=Halo Ayam Bakar Mindset! Saya tertarik untuk memesan ayam bakar spesial Anda 🔥🍗" class="group relative px-10 py-5 bg-gradient-to-r from-green-500 to-green-600 text-white font-black text-lg rounded-full hover:from-green-600 hover:to-green-700 transform hover:scale-105 transition-all duration-300 overflow-hidden hover:shadow-2xl shadow-green-500/30">
                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <span class="relative flex items-center">
                            <svg class="w-6 h-6 mr-3 group-hover:animate-pulse transition-transform duration-300 group-hover:scale-110" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                            PESAN SEKARANG
                        </span>
                    </a>
                </div>
            </div>
        </div>
        
    </section>

    <!-- About Section -->
    <section id="about-section" class="py-24 bg-gradient-to-br from-orange-50 to-red-50 relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-10 text-6xl transform rotate-12">🔥</div>
            <div class="absolute bottom-20 right-10 text-6xl transform -rotate-12">🍗</div>
            <div class="absolute top-1/3 right-1/4 text-4xl transform rotate-45">🌶️</div>
            <div class="absolute bottom-1/3 left-1/4 text-4xl transform -rotate-45">🥘</div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-20" data-aos="fade-up">
                <div class="inline-flex items-center px-6 py-3 bg-orange-100 rounded-full text-orange-700 text-sm font-bold mb-4 hover:bg-orange-200 transition-colors duration-300 border border-orange-200">
                    <span class="text-xl mr-2">🔥</span>
                    Cerita di Balik Cita Rasa
                </div>
                <h2 class="text-4xl lg:text-6xl font-black text-gray-900 mb-6 hover:text-orange-600 transition-colors duration-500">
                    <span class="bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">
                        Passion Meets Perfection
                    </span>
                </h2>
                <p class="text-xl text-gray-700 max-w-4xl mx-auto leading-relaxed font-medium">
                    Lebih dari sekadar ayam bakar biasa - kami hadirkan revolusi cita rasa yang mengubah cara Anda menikmati kuliner ayam bakar Indonesia
                </p>
            </div>

            <!-- About Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- Content Side -->
                <div class="space-y-8" data-aos="fade-right" data-aos-duration="1000">
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4 p-8 bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 group border border-orange-100">
                            <div class="flex-shrink-0">
                                <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <span class="text-2xl">🔥</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-2xl font-black text-gray-900 mb-3 group-hover:text-orange-600 transition-colors duration-300">Bumbu Rahasia Keluarga</h3>
                                <p class="text-gray-700 leading-relaxed font-medium">Resep turun temurun yang diracik dengan 15+ rempah pilihan dan teknik marinasi khusus selama 24 jam untuk cita rasa yang tak terlupakan.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 p-8 bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 group border border-orange-100">
                            <div class="flex-shrink-0">
                                <div class="w-16 h-16 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <span class="text-2xl">⚡</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-2xl font-black text-gray-900 mb-3 group-hover:text-yellow-600 transition-colors duration-300">Grilled to Perfection</h3>
                                <p class="text-gray-700 leading-relaxed font-medium">Dipanggang dengan teknik khusus menggunakan arang berkualitas tinggi dan suhu yang tepat untuk menghasilkan tekstur crispy outside, juicy inside.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 p-8 bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 group border border-orange-100">
                            <div class="flex-shrink-0">
                                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <span class="text-2xl">💯</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-2xl font-black text-gray-900 mb-3 group-hover:text-green-600 transition-colors duration-300">100% Halal & Fresh</h3>
                                <p class="text-gray-700 leading-relaxed font-medium">Menggunakan ayam kampung pilihan dari peternak lokal terpercaya dengan sertifikasi halal MUI dan standar kebersihan terjamin.</p>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <div data-aos="fade-up" data-aos-delay="400">
                        <a href="https://wa.me/6289633798626?text=Halo Ayam Bakar Mindset! Saya tertarik dengan menu signature Anda dan ingin tahu lebih lanjut tentang paket spesial yang tersedia 🔥🍗" 
                           class="inline-flex items-center px-10 py-5 bg-gradient-to-r from-orange-600 to-red-600 text-white font-black text-lg rounded-full hover:from-orange-700 hover:to-red-700 transform hover:scale-105 transition-all duration-300 shadow-xl hover:shadow-2xl group">
                            <svg class="w-6 h-6 mr-3 group-hover:animate-pulse" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                            KONSULTASI GRATIS
                            <svg class="w-5 h-5 ml-3 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Visual Side -->
                <div class="relative" data-aos="fade-left" data-aos-duration="1000">
                    @if($umkm->logo)
                        <div class="relative group">
                            <!-- Glow Effect -->
                            <div class="absolute inset-0 bg-gradient-to-r from-orange-400 to-red-400 rounded-3xl blur-2xl opacity-30 scale-110 group-hover:opacity-50 transition-opacity duration-500"></div>
                            <img src="{{ asset('storage/' . $umkm->logo) }}" alt="Ayam Bakar Mindset" 
                                 class="relative w-full max-w-lg mx-auto rounded-3xl shadow-2xl transform hover:scale-105 transition-transform duration-700 group-hover:shadow-3xl">
                        </div>
                    @else
                        <div class="relative w-full max-w-lg mx-auto group">
                            <!-- Glow Effect -->
                            <div class="absolute inset-0 bg-gradient-to-r from-orange-400 to-red-400 rounded-3xl blur-2xl opacity-30 scale-110 group-hover:opacity-50 transition-opacity duration-500"></div>
                            <div class="relative h-96 bg-gradient-to-br from-orange-500/20 to-red-500/20 rounded-3xl flex items-center justify-center backdrop-blur-sm border border-orange-200/50 group-hover:bg-gradient-to-br group-hover:from-orange-500/30 group-hover:to-red-500/30 transition-all duration-500">
                                <div class="text-center">
                                    <div class="text-8xl mb-4 group-hover:scale-110 transition-transform duration-500">🍗</div>
                                    <div class="text-2xl font-black text-gray-800 group-hover:text-orange-600 transition-colors duration-300">AYAM BAKAR</div>
                                    <div class="text-xl font-bold text-orange-600 group-hover:text-red-600 transition-colors duration-300">MINDSET</div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Floating Stats Cards -->
                    <div class="absolute -top-6 -left-6 bg-white rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-110 group cursor-pointer" data-aos="fade-up" data-aos-delay="200">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                                <span class="text-xl">🔥</span>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-gray-900 group-hover:text-green-600 transition-colors duration-300">10+</div>
                                <div class="text-sm text-gray-600 font-medium">Tahun Pengalaman</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="absolute -bottom-6 -right-6 bg-white rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-110 group cursor-pointer" data-aos="fade-up" data-aos-delay="400">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                                <span class="text-xl">🍗</span>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-gray-900 group-hover:text-orange-600 transition-colors duration-300">24/7</div>
                                <div class="text-sm text-gray-600 font-medium">Siap Saji</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
        </div>

        <!-- About Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-20">
            <!-- Left Content -->
            <div data-aos="fade-right">
                <div class="space-y-8">
                    @if($umkm->history)
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Sejarah Kami</h3>
                            <p class="text-gray-600 text-lg leading-relaxed">{{ $umkm->history }}</p>
                        </div>
                    </div>
                    @endif

                    @if($umkm->vision)
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Visi Kami</h3>
                            <p class="text-gray-600 text-lg leading-relaxed">{{ $umkm->vision }}</p>
                        </div>
                    </div>
                    @endif

                    @if($umkm->mission)
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-16 h-16 bg-gradient-to-r from-orange-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Misi Kami</h3>
                            <p class="text-gray-600 text-lg leading-relaxed">{{ $umkm->mission }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Right Content - Statistics & Values -->
            <div data-aos="fade-left">
                <div class="bg-white rounded-3xl p-8 shadow-2xl border border-gray-100">
                    <h3 class="text-3xl font-bold text-gray-900 mb-8 text-center">Mengapa Memilih Kami?</h3>
                    
                    <div class="grid grid-cols-2 gap-6 mb-8">
                        <div class="text-center p-4 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl">
                            <div class="text-3xl font-bold text-blue-600 mb-2">{{ $featuredProducts->count() }}+</div>
                            <div class="text-gray-600 font-medium">Produk Unggulan</div>
                        </div>
                        <div class="text-center p-4 bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl">
                            <div class="text-3xl font-bold text-green-600 mb-2">{{ $testimonials->count() }}+</div>
                            <div class="text-gray-600 font-medium">Testimoni Positif</div>
                        </div>
                        <div class="text-center p-4 bg-gradient-to-br from-orange-50 to-red-50 rounded-2xl">
                            <div class="text-3xl font-bold text-orange-600 mb-2">100%</div>
                            <div class="text-gray-600 font-medium">Halal</div>
                        </div>
                        <div class="text-center p-4 bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl">
                            <div class="text-3xl font-bold text-purple-600 mb-2">24/7</div>
                            <div class="text-gray-600 font-medium">Siap Melayani</div>
                        </div>
                    </div>
                    
                    <!-- Features List -->
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Kualitas Produk Terjamin</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Harga Bersaing</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Pelayanan Ramah dan Profesional</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Pengiriman Cepat dan Aman</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Quick Order Script -->
<script>
function quickOrder(productName, price, whatsapp) {
    const message = `Halo! Saya tertarik dengan produk *${productName}* (${price}). Bisakah saya mendapatkan informasi lebih lanjut?`;
    const whatsappUrl = `https://wa.me/${whatsapp}?text=${encodeURIComponent(message)}`;
    window.open(whatsappUrl, '_blank');
}
</script>

<!-- Testimonials Section -->
@if($testimonials->count() > 0)
<section id="testimonials" class="py-24 bg-gradient-to-br from-orange-50 via-red-50 to-yellow-50 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-30">
        <div class="absolute top-20 left-20 w-72 h-72 bg-orange-200 rounded-full mix-blend-multiply filter blur-xl animate-pulse"></div>
        <div class="absolute bottom-20 right-20 w-72 h-72 bg-red-200 rounded-full mix-blend-multiply filter blur-xl animate-pulse delay-1000"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-20" data-aos="fade-up">
            <div class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-100 to-red-100 rounded-full text-orange-700 text-sm font-black mb-4 border border-orange-200 shadow-lg">
                <span class="text-xl mr-3">🔥</span>
                Testimoni Pelanggan
            </div>
            <h2 class="text-4xl lg:text-6xl font-black text-gray-900 mb-6">
                Kata <span class="bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">Mereka</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Kepercayaan dan kepuasan pelanggan adalah prioritas utama kami
            </p>
        </div>

        <!-- Testimonials Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            @foreach($testimonials as $index => $testimonial)
                <div class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-500 border border-gray-100 transform hover:-translate-y-2 relative overflow-hidden" 
                     data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    
                    <!-- Quote Icon -->
                    <div class="absolute top-6 right-6 text-4xl text-orange-100 group-hover:text-orange-200 transition-colors duration-300">
                        "
                    </div>
                    
                    <!-- Stars Rating -->
                    <div class="flex items-center mb-6">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $testimonial->rating)
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endif
                        @endfor
                        <span class="ml-2 text-sm font-medium text-gray-600">({{ $testimonial->rating }}/5)</span>
                    </div>
                    
                    <!-- Testimonial Message -->
                    <blockquote class="text-gray-700 text-lg leading-relaxed mb-8 italic">
                        "{{ $testimonial->message }}"
                    </blockquote>
                    
                    <!-- Customer Info -->
                    <div class="flex items-center pt-6 border-t border-gray-100">
                        @if($testimonial->customer_image)
                            <img src="{{ asset('storage/' . $testimonial->customer_image) }}" 
                                 alt="{{ $testimonial->customer_name }}" 
                                 class="w-14 h-14 rounded-full object-cover mr-4 ring-4 ring-orange-100">
                        @else
                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-orange-500 to-red-600 flex items-center justify-center mr-4 ring-4 ring-orange-100">
                                <span class="text-white font-bold text-lg">{{ substr($testimonial->customer_name, 0, 1) }}</span>
                            </div>
                        @endif
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-900 text-lg">{{ $testimonial->customer_name }}</h4>
                            <p class="text-gray-500 text-sm">Pelanggan Setia</p>
                        </div>
                        
                        <!-- Verified Badge -->
                        @if($testimonial->is_featured)
                        <div class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Terverifikasi
                        </div>
                        @endif
                    </div>
                    
                    <!-- Bottom Accent -->
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-orange-500 via-red-500 to-yellow-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                </div>
            @endforeach
        </div>

        <!-- Statistics -->
        <div class="bg-white rounded-3xl p-12 shadow-2xl border border-gray-100" data-aos="fade-up">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                <div class="space-y-2">
                    <div class="text-4xl font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent">
                        {{ $testimonials->count() }}+
                    </div>
                    <div class="text-gray-600 font-medium">Total Testimoni</div>
                </div>
                <div class="space-y-2">
                    <div class="text-4xl font-bold bg-gradient-to-r from-red-600 to-orange-600 bg-clip-text text-transparent">
                        {{ number_format($testimonials->avg('rating'), 1) }}
                    </div>
                    <div class="text-gray-600 font-medium">Rating Rata-rata</div>
                </div>
                <div class="space-y-2">
                    <div class="text-4xl font-bold bg-gradient-to-r from-yellow-600 to-orange-600 bg-clip-text text-transparent">
                        {{ $testimonials->where('rating', 5)->count() }}
                    </div>
                    <div class="text-gray-600 font-medium">Testimoni 5 Bintang</div>
                </div>
                <div class="space-y-2">
                    <div class="text-4xl font-bold bg-gradient-to-r from-orange-600 to-yellow-600 bg-clip-text text-transparent">
                        98%
                    </div>
                    <div class="text-gray-600 font-medium">Kepuasan Pelanggan</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif


<!-- Contact Section -->
<section id="contact" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Hubungi Kami</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Kami siap melayani Anda dengan sepenuh hati
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div>
                <div class="space-y-8">
                    <!-- Address -->
                    <div class="group flex items-start p-6 bg-gradient-to-br from-orange-50 to-red-50 rounded-2xl hover:shadow-lg transition-all duration-300 border border-orange-100">
                        <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-orange-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="ml-5">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-orange-600 transition-colors duration-300">Alamat</h3>
                            <p class="text-gray-700 font-medium leading-relaxed">Lorong Pasundan, Lawang Kidul, Kec. Ilir Tim. II, Kota Palembang, Sumatera Selatan 30111</p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="group flex items-start p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl hover:shadow-lg transition-all duration-300 border border-blue-100">
                        <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div class="ml-5">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors duration-300">Telepon</h3>
                            <a href="tel:{{ $umkm->phone ?? '0896-3379-8626' }}" class="text-gray-700 font-medium hover:text-blue-600 transition-colors duration-300">{{ $umkm->phone ?? '0896-3379-8626' }}</a>
                        </div>
                    </div>

                    @if($umkm->email)
                    <!-- Email -->
                    <div class="group flex items-start p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl hover:shadow-lg transition-all duration-300 border border-purple-100">
                        <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="ml-5">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition-colors duration-300">Email</h3>
                            <a href="mailto:{{ $umkm->email }}" class="text-gray-700 font-medium hover:text-purple-600 transition-colors duration-300">{{ $umkm->email }}</a>
                        </div>
                    </div>
                    @endif

                    <!-- WhatsApp -->
                    <div class="group flex items-start p-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl hover:shadow-lg transition-all duration-300 border border-green-100">
                        <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                        </div>
                        <div class="ml-5">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-green-600 transition-colors duration-300">WhatsApp</h3>
                            <a href="https://wa.me/6289633798626?text=Halo%20Ayam%20Bakar%20Mindset!%20Saya%20tertarik%20dengan%20menu%20Anda%20🔥🍗" target="_blank" 
                               class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-green-700 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-green-500/25">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.017 1l-.011.002A10.986 10.986 0 001.021 12c0 1.967.516 3.813 1.421 5.418L1 23l5.682-1.491A10.959 10.959 0 0012.017 23C18.624 23 24 17.624 24 11.017S18.624 1 12.017 1z"/>
                                </svg>
                                Chat Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div>
                @if($umkm->maps_embed)
                    <div class="w-full h-80 rounded-lg overflow-hidden">
                        <iframe src="{{ $umkm->maps_embed }}" 
                                width="100%" height="100%" frameborder="0" 
                                style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                @else
                    <div class="w-full h-80 bg-gray-200 rounded-lg flex items-center justify-center">
                        <p class="text-gray-500">Peta belum tersedia</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
