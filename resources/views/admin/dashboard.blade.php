@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Enhanced Welcome Card -->
    <div class="relative overflow-hidden bg-gradient-to-br from-orange-600 via-red-600 to-yellow-600 rounded-2xl shadow-2xl">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="absolute -top-4 -right-4 w-24 h-24 bg-white opacity-10 rounded-full"></div>
        <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-white opacity-10 rounded-full"></div>
        <div class="relative p-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-white mb-2">Selamat datang, Chef {{ Auth::user()->name }}! 🔥</h2>
                    <p class="text-orange-100 text-lg">Kelola Ayam Bakar Mindset dengan dashboard yang powerful dan intuitive</p>
                    <div class="mt-4 flex items-center space-x-4">
                        <div class="flex items-center text-orange-200">
                            <span class="text-lg mr-2">🍗</span>
                            <span class="text-sm font-medium">Warung Online</span>
                        </div>
                        <div class="flex items-center text-orange-200">
                            <span class="text-lg mr-2">📊</span>
                            <span class="text-sm font-medium">Real-time Data</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <!-- Total Products Card -->
        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
            <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-orange-400 to-red-600 rounded-bl-full opacity-10"></div>
            <div class="p-8">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-orange-500 to-red-600 shadow-lg transform group-hover:scale-110 transition-transform duration-300">
                        <span class="text-3xl">🍽️</span>
                    </div>
                    <div class="text-right">
                        <div class="text-4xl font-bold text-gray-900 mb-1">{{ $stats['total_products'] }}</div>
                        <div class="text-sm text-gray-600 font-medium">Total Menu</div>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex space-x-4 text-sm">
                        <span class="flex items-center text-green-600">
                            <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                            {{ $stats['active_products'] }} aktif
                        </span>
                        <span class="flex items-center text-amber-600">
                            <div class="w-2 h-2 bg-amber-500 rounded-full mr-2"></div>
                            {{ $stats['featured_products'] }} unggulan
                        </span>
                    </div>
                </div>
                <div class="mt-4 h-2 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-orange-500 to-red-600 rounded-full" style="width: {{ $stats['total_products'] > 0 ? ($stats['active_products'] / $stats['total_products']) * 100 : 0 }}%"></div>
                </div>
            </div>
        </div>


        <!-- Total Testimonials Card -->
        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
            <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-red-400 to-orange-600 rounded-bl-full opacity-10"></div>
            <div class="p-8">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-4 rounded-2xl bg-gradient-to-br from-red-500 to-orange-600 shadow-lg transform group-hover:scale-110 transition-transform duration-300">
                        <span class="text-3xl">⭐</span>
                    </div>
                    <div class="text-right">
                        <div class="text-4xl font-bold text-gray-900 mb-1">{{ $stats['total_testimonials'] }}</div>
                        <div class="text-sm text-gray-600 font-medium">Total Testimoni</div>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="text-sm">
                        <span class="flex items-center text-amber-600">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                            {{ $stats['featured_testimonials'] }} unggulan
                        </span>
                    </div>
                </div>
                <div class="mt-4">
                    @if($stats['total_testimonials'] > 0)
                        <div class="flex items-center text-xs text-gray-600">
                            <div class="flex-1 bg-gray-200 rounded-full h-2 mr-2">
                                <div class="bg-gradient-to-r from-red-500 to-orange-600 h-2 rounded-full" style="width: {{ ($stats['featured_testimonials'] / $stats['total_testimonials']) * 100 }}%"></div>
                            </div>
                            <span>{{ number_format(($stats['featured_testimonials'] / $stats['total_testimonials']) * 100, 1) }}% featured</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>



    <!-- Popular Products and Quick Actions - Enhanced -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Enhanced Popular Products -->
        <div class="bg-white rounded-2xl shadow-xl border border-orange-100 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-50 to-red-50 px-8 py-6 border-b border-orange-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">🍗 Menu Terpopuler</h3>
                        <p class="text-gray-600 text-sm">Menu dengan engagement tertinggi</p>
                    </div>
                    <div class="p-3 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl">
                        <span class="text-2xl">🔥</span>
                    </div>
                </div>
            </div>
            <div class="p-8">
                @if($popularProducts->count() > 0)
                    <div class="space-y-6">
                        @foreach($popularProducts as $index => $product)
                            <div class="group flex items-center justify-between p-4 rounded-2xl hover:bg-gradient-to-r hover:from-orange-50 hover:to-red-50 transition-all duration-300">
                                <div class="flex items-center space-x-4">
                                    <div class="relative">
                                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/60x60?text=No+Image' }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-14 h-14 rounded-2xl object-cover shadow-lg">
                                        <div class="absolute -top-2 -left-2 w-6 h-6 bg-gradient-to-br from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                                            <span class="text-white text-xs font-bold">{{ $index + 1 }}</span>
                                        </div>
                                        @if($product->is_featured)
                                            <div class="absolute -top-1 -right-1 w-5 h-5 bg-amber-400 rounded-full flex items-center justify-center">
                                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 group-hover:text-orange-600 transition-colors">{{ Str::limit($product->name, 20) }}</p>
                                        <p class="text-orange-600 font-medium text-sm">{{ $product->formatted_price }}</p>
                                        <div class="flex items-center mt-1">
                                            @if($product->is_featured)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 mr-2">
                                                    ⭐ Featured
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 mr-2">
                                                    Regular
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="flex items-center space-x-2 mb-1">
                                        <span class="text-lg">👀</span>
                                        <span class="text-lg font-bold text-gray-900">{{ number_format($product->views_count ?? 0) }}</span>
                                    </div>
                                    <p class="text-xs text-gray-500">views</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-gradient-to-br from-orange-100 to-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-4xl">🍽️</span>
                        </div>
                        <p class="text-gray-600 text-lg mb-2">Belum ada menu</p>
                        <p class="text-gray-500 text-sm mb-4">Mulai dengan menambahkan menu ayam bakar pertama Anda</p>
                        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-600 to-red-600 text-white font-medium rounded-xl hover:from-orange-700 hover:to-red-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                            <span class="text-lg mr-2">🍗</span>
                            Tambah Menu
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Enhanced Quick Actions -->
        <div class="bg-white rounded-2xl shadow-xl border border-orange-100 overflow-hidden">
            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 px-8 py-6 border-b border-orange-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">🚀 Aksi Cepat</h3>
                        <p class="text-gray-600 text-sm">Kelola warung ayam bakar dengan mudah dan efisien</p>
                    </div>
                    <div class="p-3 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl">
                        <span class="text-2xl">⚡</span>
                    </div>
                </div>
            </div>
            <div class="p-8">
                <div class="space-y-4">
                    <a href="{{ route('admin.products.create') }}" 
                       class="group flex items-center p-6 bg-gradient-to-r from-orange-50 to-red-50 hover:from-orange-100 hover:to-red-100 rounded-2xl transition-all duration-300 transform hover:scale-105 border border-orange-200">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <span class="text-2xl">🍗</span>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="font-bold text-gray-900 text-lg group-hover:text-orange-700 transition-colors">Tambah Menu Baru</p>
                            <p class="text-orange-600 text-sm font-medium">Tambahkan menu ayam bakar ke katalog</p>
                        </div>
                        <span class="text-orange-400 group-hover:text-orange-600 group-hover:translate-x-1 transition-all duration-300 text-xl">→</span>
                    </a>

                    <a href="{{ route('admin.umkm-profile.index') }}" 
                       class="group flex items-center p-6 bg-gradient-to-r from-yellow-50 to-orange-50 hover:from-yellow-100 hover:to-orange-100 rounded-2xl transition-all duration-300 transform hover:scale-105 border border-yellow-200">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <span class="text-2xl">🏪</span>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="font-bold text-gray-900 text-lg group-hover:text-yellow-700 transition-colors">Edit Profil Warung</p>
                            <p class="text-yellow-600 text-sm font-medium">Perbarui informasi Ayam Bakar Mindset</p>
                        </div>
                        <span class="text-yellow-400 group-hover:text-yellow-600 group-hover:translate-x-1 transition-all duration-300 text-xl">→</span>
                    </a>

                    <a href="{{ route('home') }}" target="_blank"
                       class="group flex items-center p-6 bg-gradient-to-r from-red-50 to-orange-50 hover:from-red-100 hover:to-orange-100 rounded-2xl transition-all duration-300 transform hover:scale-105 border border-red-200">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <span class="text-2xl">🌐</span>
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="font-bold text-gray-900 text-lg group-hover:text-red-700 transition-colors">Lihat Website</p>
                            <p class="text-red-600 text-sm font-medium">Preview website Ayam Bakar Mindset</p>
                        </div>
                        <span class="text-red-400 group-hover:text-red-600 group-hover:translate-x-1 transition-all duration-300 text-xl">↗️</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced UMKM Profile Overview -->
    @if($umkm_profile)
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden mt-8">
            <div class="bg-gradient-to-r from-teal-50 to-cyan-50 px-8 py-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">🏢 Profil Bisnis</h3>
                        <p class="text-gray-600 text-sm">Informasi lengkap tentang UMKM Anda</p>
                    </div>
                    <a href="{{ route('admin.umkm-profile.edit', $umkm_profile->id) }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-teal-600 to-cyan-600 text-white font-medium rounded-xl hover:from-teal-700 hover:to-cyan-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Profil
                    </a>
                </div>
            </div>
            <div class="p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2">
                        <div class="flex items-start space-x-4 mb-6">
                            <div class="p-3 bg-gradient-to-br from-teal-500 to-cyan-500 rounded-2xl">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-2xl font-bold text-gray-900 mb-2">{{ $umkm_profile->name }}</h4>
                                <p class="text-gray-600 text-base leading-relaxed">{{ Str::limit($umkm_profile->description, 200) }}</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="group p-4 bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl hover:from-gray-100 hover:to-gray-200 transition-all duration-300">
                                <div class="flex items-center space-x-3">
                                    <div class="p-2 bg-red-500 rounded-xl group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Alamat</p>
                                        <p class="text-sm font-semibold text-gray-900">{{ $umkm_profile->address }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="group p-4 bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl hover:from-gray-100 hover:to-gray-200 transition-all duration-300">
                                <div class="flex items-center space-x-3">
                                    <div class="p-2 bg-green-500 rounded-xl group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Telepon</p>
                                        <p class="text-sm font-semibold text-gray-900">{{ $umkm_profile->phone }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            @if($umkm_profile->email)
                                <div class="group p-4 bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl hover:from-gray-100 hover:to-gray-200 transition-all duration-300 sm:col-span-2">
                                    <div class="flex items-center space-x-3">
                                        <div class="p-2 bg-blue-500 rounded-xl group-hover:scale-110 transition-transform duration-300">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Email</p>
                                            <p class="text-sm font-semibold text-gray-900">{{ $umkm_profile->email }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex flex-col items-center justify-center">
                        <div class="relative group">
                            @if($umkm_profile->logo)
                                <div class="w-40 h-40 rounded-3xl overflow-hidden shadow-2xl border-4 border-white group-hover:scale-105 transition-all duration-500">
                                    <img src="{{ asset('storage/' . $umkm_profile->logo) }}" 
                                         alt="Logo {{ $umkm_profile->name }}" 
                                         class="w-full h-full object-cover">
                                </div>
                                <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-gradient-to-br from-teal-500 to-cyan-500 rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            @else
                                <div class="w-40 h-40 bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl flex items-center justify-center shadow-2xl border-4 border-white group-hover:scale-105 transition-all duration-500">
                                    <div class="text-center">
                                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                        <p class="text-xs text-gray-500 font-medium">No Logo</p>
                                    </div>
                                </div>
                                <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-500 rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="mt-6 text-center">
                            <p class="text-sm font-medium text-gray-600 mb-2">Status Bisnis</p>
                            <div class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-100 to-emerald-100 rounded-full">
                                <div class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></div>
                                <span class="text-green-800 text-sm font-semibold">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@endsection
