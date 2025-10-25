<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Ayam Bakar Mindset</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        /* Ensure mobile layout works correctly */
        @media (max-width: 1023px) {
            .mobile-sidebar-hidden {
                transform: translateX(-100%) !important;
            }
            
            .mobile-sidebar-visible {
                transform: translateX(0) !important;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-orange-50 via-red-50 to-yellow-50">
    <!-- Mobile Sidebar Overlay (Transparent) -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-transparent z-40 lg:hidden hidden transition-opacity duration-300" onclick="closeSidebar()"></div>

    <div class="lg:flex h-screen">
        <!-- Sidebar -->
        <div id="sidebar" class="bg-gradient-to-b from-gray-900 via-orange-900 to-red-900 text-white w-72 shadow-xl border-r border-orange-800/50 fixed lg:relative inset-y-0 left-0 z-50 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out lg:flex-shrink-0">
            <!-- Subtle Background Pattern -->
            <div class="absolute inset-0 bg-gradient-to-b from-orange-800/30 to-red-900/50"></div>
            
            <div class="relative z-10 h-full flex flex-col">
                <!-- Logo Section -->
                <div class="p-6 border-b border-orange-700/50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="relative">
                                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg">
                                    <span class="text-2xl">🍗</span>
                                </div>
                                <div class="absolute -top-1 -right-1 w-3 h-3 bg-yellow-400 rounded-full border-2 border-gray-900"></div>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-lg font-bold text-white">🔥 Ayam Bakar</h2>
                                <p class="text-orange-300 text-sm font-medium">{{ Auth::user()->name }}</p>
                            </div>
                        </div>
                        <!-- Mobile Close Button -->
                        <button id="sidebar-close" class="lg:hidden p-2 text-gray-400 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Navigation -->
                <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-orange-600 to-red-600 text-white shadow-lg' : 'text-orange-200 hover:bg-orange-800/50 hover:text-white' }}">
                        <span class="mr-3 text-lg transition-transform duration-200 group-hover:scale-105">📊</span>
                        <span>Dashboard</span>
                        @if(request()->routeIs('admin.dashboard'))
                            <div class="ml-auto w-2 h-2 bg-orange-200 rounded-full"></div>
                        @endif
                    </a>
                    
                
                    <a href="{{ route('admin.umkm-profile.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.umkm-profile.*') ? 'bg-gradient-to-r from-orange-600 to-red-600 text-white shadow-lg' : 'text-orange-200 hover:bg-orange-800/50 hover:text-white' }}">
                        <span class="mr-3 text-lg transition-transform duration-200 group-hover:scale-105">🏪</span>
                        <span>Profil Warung</span>
                        @if(request()->routeIs('admin.umkm-profile.*'))
                            <div class="ml-auto w-2 h-2 bg-orange-200 rounded-full"></div>
                        @endif
                    </a>
                    
                    <a href="{{ route('admin.products.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.products.*') ? 'bg-gradient-to-r from-orange-600 to-red-600 text-white shadow-lg' : 'text-orange-200 hover:bg-orange-800/50 hover:text-white' }}">
                        <span class="mr-3 text-lg transition-transform duration-200 group-hover:scale-105">🍽️</span>
                        <span>Menu Makanan</span>
                        @if(request()->routeIs('admin.products.*'))
                            <div class="ml-auto w-2 h-2 bg-orange-200 rounded-full"></div>
                        @endif
                    </a>
                    
                    <a href="{{ route('admin.testimonials.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.testimonials.*') ? 'bg-gradient-to-r from-orange-600 to-red-600 text-white shadow-lg' : 'text-orange-200 hover:bg-orange-800/50 hover:text-white' }}">
                        <span class="mr-3 text-lg transition-transform duration-200 group-hover:scale-105">⭐</span>
                        <span>Testimoni</span>
                        @if(request()->routeIs('admin.testimonials.*'))
                            <div class="ml-auto w-2 h-2 bg-orange-200 rounded-full"></div>
                        @endif
                    </a>
                </nav>
                
                <!-- Bottom Actions -->
                <div class="border-t border-orange-700/50 p-4 mt-auto">
                    <div class="space-y-2">
                        <a href="{{ route('home') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl text-orange-200 hover:bg-orange-800/50 hover:text-white transition-all duration-200">
                            <span class="mr-3 text-lg transition-transform duration-200 group-hover:scale-105">🏠</span>
                            <span>Lihat Website</span>
                        </a>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="group flex items-center w-full px-4 py-3 text-sm font-medium rounded-xl text-orange-200 hover:bg-red-600 hover:text-white transition-all duration-200">
                                <span class="mr-3 text-lg transition-transform duration-200 group-hover:scale-105">🚪</span>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex flex-col flex-1 w-full overflow-hidden">
            <!-- Header -->
            <header class="bg-white/80 backdrop-blur-lg shadow-xl border-b border-orange-200/50 relative overflow-hidden">
                <!-- Header Background Pattern -->
                <div class="absolute inset-0 bg-gradient-to-r from-orange-50/50 to-red-50/50"></div>
                <div class="absolute top-0 right-0 w-64 h-20 bg-gradient-to-l from-orange-200/20 to-transparent blur-2xl"></div>
                
                <div class="relative z-10 px-4 lg:px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <!-- Mobile Menu Button -->
                            <button id="mobile-menu-button" class="lg:hidden p-2 rounded-xl bg-gradient-to-r from-orange-600 to-red-600 text-white hover:from-orange-700 hover:to-red-700 transition-colors duration-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </button>
                            
                            <div>
                                <h1 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-orange-600 via-red-600 to-orange-800 bg-clip-text text-transparent">
                                    @yield('page-title', 'Dashboard')
                                </h1>
                                <p class="text-gray-600 text-sm mt-1 font-medium hidden sm:block">🔥 Kelola Ayam Bakar Mindset dengan mudah</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 lg:space-x-6">
                            <!-- Time Info - Hidden on small screens -->
                            <div class="hidden md:flex items-center space-x-4 bg-white/60 rounded-xl px-4 py-2 shadow-sm border border-white/50">
                                <div class="text-center">
                                    <div class="text-xs text-gray-500 font-medium uppercase tracking-wide">Hari ini</div>
                                    <div class="text-sm font-bold text-gray-800">{{ \Carbon\Carbon::now()->format('d M Y') }}</div>
                                </div>
                                <div class="w-px h-8 bg-gray-300"></div>
                                <div class="text-center">
                                    <div class="text-xs text-gray-500 font-medium uppercase tracking-wide">Waktu</div>
                                    <div class="text-sm font-bold text-gray-800" id="current-time">{{ \Carbon\Carbon::now()->format('H:i') }}</div>
                                </div>
                            </div>
                            
                            <!-- UMKM Info - Responsive -->
                            @php
                                $umkm_profile = Auth::user()->umkmProfile;
                            @endphp
                            <div class="flex items-center space-x-3 bg-gradient-to-r from-orange-50 to-red-50 rounded-xl px-3 lg:px-4 py-2 shadow-sm border border-orange-200/50">
                                @if($umkm_profile && $umkm_profile->logo)
                                    <img class="h-8 w-8 lg:h-10 lg:w-10 rounded-xl shadow-lg object-cover" src="{{ asset('storage/' . $umkm_profile->logo) }}" alt="{{ $umkm_profile->name ?? Auth::user()->name }}">
                                @else
                                    <div class="h-8 w-8 lg:h-10 lg:w-10 rounded-xl bg-gradient-to-r from-orange-500 to-red-600 shadow-lg flex items-center justify-center">
                                        <span class="text-white font-bold text-xs lg:text-sm">🍗</span>
                                    </div>
                                @endif
                                <div class="hidden sm:block">
                                    <div class="text-sm font-bold text-gray-800">{{ $umkm_profile->name ?? Auth::user()->name }}</div>
                                    <div class="text-xs text-gray-600">{{ $umkm_profile ? 'Owner UMKM' : 'Administrator' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gradient-to-br from-gray-50 via-blue-50/30 to-indigo-50/50 p-4 lg:p-8 relative">
                <!-- Background Elements -->
                <div class="absolute top-10 right-20 w-32 h-32 bg-blue-200/20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-20 left-20 w-40 h-40 bg-indigo-200/20 rounded-full blur-3xl"></div>
                <!-- Success Messages -->
                @if (session('success'))
                    <div class="relative z-10 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200/50 rounded-2xl p-6 mb-8 shadow-lg backdrop-blur-sm">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-sm font-bold text-green-900 mb-1">Berhasil!</h3>
                                <p class="text-sm text-green-800 font-medium">{{ session('success') }}</p>
                            </div>
                            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-green-400 hover:text-green-600 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Error Messages -->
                @if (session('error'))
                    <div class="relative z-10 bg-gradient-to-r from-red-50 to-rose-50 border border-red-200/50 rounded-2xl p-6 mb-8 shadow-lg backdrop-blur-sm">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-rose-500 rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-sm font-bold text-red-900 mb-1">Terjadi Kesalahan!</h3>
                                <p class="text-sm text-red-800 font-medium">{{ session('error') }}</p>
                            </div>
                            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-red-400 hover:text-red-600 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif

                <div class="relative z-10">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Enhanced JavaScript -->
    <script>
        // Global functions for mobile sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            sidebarOverlay.classList.toggle('hidden');
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        }
        
        function openSidebar() {
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Sidebar Toggle Functionality
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const sidebarClose = document.getElementById('sidebar-close');
            
            // Event listeners for mobile menu
            if (mobileMenuButton) {
                mobileMenuButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    toggleSidebar();
                });
            }
            
            if (sidebarClose) {
                sidebarClose.addEventListener('click', function(e) {
                    e.preventDefault();
                    closeSidebar();
                });
            }
            
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', function(e) {
                    e.preventDefault();
                    closeSidebar();
                });
            }
            
            // Close sidebar on mobile when clicking a menu item
            const sidebarLinks = document.querySelectorAll('#sidebar nav a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    // Close sidebar on mobile after clicking a link
                    if (window.innerWidth < 1024) {
                        setTimeout(() => {
                            closeSidebar();
                        }, 150);
                    }
                });
                
                // Desktop hover effects
                link.addEventListener('mouseenter', function() {
                    if (window.innerWidth >= 1024) {
                        this.style.transform = 'translateX(4px)';
                    }
                });
                
                link.addEventListener('mouseleave', function() {
                    if (window.innerWidth >= 1024) {
                        this.style.transform = 'translateX(0)';
                    }
                });
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) {
                    // Desktop - ensure sidebar is visible and overlay is hidden
                    sidebar.classList.remove('-translate-x-full');
                    sidebarOverlay.classList.add('hidden');
                } else {
                    // Mobile - ensure sidebar is hidden initially
                    sidebar.classList.add('-translate-x-full');
                    sidebarOverlay.classList.add('hidden');
                }
            });
            
            // Initialize proper state on load
            if (window.innerWidth < 1024) {
                sidebar.classList.add('-translate-x-full');
                sidebarOverlay.classList.add('hidden');
            }
            
            // Update current time every minute
            function updateTime() {
                const timeElement = document.getElementById('current-time');
                if (timeElement) {
                    const now = new Date();
                    timeElement.textContent = now.toLocaleTimeString('id-ID', { 
                        hour: '2-digit', 
                        minute: '2-digit' 
                    });
                }
            }
            
            // Update time initially and then every minute
            updateTime();
            setInterval(updateTime, 60000);
            
            // Auto-hide alerts after 8 seconds with smooth animation
            const alerts = document.querySelectorAll('[class*="bg-gradient-to-r from-green-50"], [class*="bg-gradient-to-r from-red-50"]');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'all 0.5s ease-out';
                    alert.style.transform = 'translateX(100%)';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, 8000);
            });
        });
    </script>
</body>
</html>
