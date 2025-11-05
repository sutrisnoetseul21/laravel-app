<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'Laravel') }}</title>
    
    {{-- 1. Tailwind CSS (Untuk desain dashboard-user.html) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- 2. Bootstrap Icons (Untuk ikon sidebar) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    {{-- 3. Bootstrap CSS (PENTING! Agar header navbar tidak rusak) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Style Sidebar dari dashboard-user.html */
        body { box-sizing: border-box; }
        .sidebar-item { transition: all 0.2s ease; }
        .sidebar-item:hover {
            background-color: #f8fafc; /* gray-50 */
            transform: translateX(4px);
        }
        .sidebar-item.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
        }
        .sidebar-item.active:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }
    </style>
</head>
<body class="bg-gray-100 min-h-full">
    
    {{-- HEADER (dari partials/navbar.blade.php) AKAN MUNCUL DI SINI --}}
    @include('partials.navbar') 

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden sticky top-8">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900">Menu Navigasi</h3>
                    </div>
                    <nav class="p-2">
                        <a href="{{ route('user.dashboard') }}" 
                           class="sidebar-item flex items-center px-4 py-3 rounded-lg mb-1 text-sm font-medium text-gray-700 hover:text-gray-900 {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-box-seam-fill text-lg mr-3"></i>
                            Paket Belajar Saya
                        </a>
                        
                        @if($showScheduledExamLink)
                            <a href="{{ route('scheduled_exam.entry') }}" 
                               class="sidebar-item flex items-center px-4 py-3 rounded-lg mb-1 text-sm font-medium text-gray-700 hover:text-gray-900 {{ request()->routeIs('scheduled_exam.entry') ? 'active' : '' }}">
                                <i class="bi bi-person-check-fill text-lg mr-3"></i>
                                Ujian Online (Token)
                                <span class="ml-auto bg-red-100 text-red-600 text-xs px-2 py-1 rounded-full">Live</span>
                            </a>
                        @endif

                        <a href="{{ route('user.history') }}" 
                           class="sidebar-item flex items-center px-4 py-3 rounded-lg mb-1 text-sm font-medium text-gray-700 hover:text-gray-900 {{ request()->routeIs('user.history') ? 'active' : '' }}">
                            <i class="bi bi-clock-history text-lg mr-3"></i>
                            Riwayat Ujian
                        </a>
                        
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 rounded-lg mb-1 text-sm font-medium text-gray-700 hover:text-gray-900">
                            <i class="bi bi-person-circle text-lg mr-3"></i>
                            Profil Saya
                        </a>
                        
                        <a href="{{ route('logout') }}"
                           class="sidebar-item flex items-center px-4 py-3 rounded-lg mb-1 text-sm font-medium text-gray-700 hover:text-gray-900"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-left text-lg mr-3"></i>
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </nav>
                </div>
            </aside>

            <div class="lg:col-span-3">
                @yield('content')
            </div>
            
        </div>
    </main>

    {{-- Script JS Bootstrap (dibutuhkan untuk dropdown navbar) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>