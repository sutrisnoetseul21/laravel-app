{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Title akan dinamis, defaultnya 'Admin Panel' --}}
    <title>@yield('title', 'Admin Panel') - Bimbel Excellent</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Alpine.js cloak CSS --}}
    <style>
        [x-cloak] { display: none !important; }
    </style>
    
    {{-- Memuat Aset dari Vite --}}
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    
    {{-- Slot untuk script per halaman (jika perlu) --}}
    @stack('scripts')
</head>
<body class="bg-gray-50" x-data="{ sidebarOpen: true }">
    
    {{-- Memuat Header Partial --}}
    @include('admin.partials.header')

    <div class="flex h-screen">
        
        {{-- Memuat Sidebar Partial --}}
        @include('admin.partials.sidebar')

        <div class="flex-1 overflow-auto">
            <div class="p-6">
                {{-- Di sinilah konten halaman (misal: dashboard) akan diisi --}}
                @yield('content')
            </div>
        </div>
    </div>
    
</body>
</html>