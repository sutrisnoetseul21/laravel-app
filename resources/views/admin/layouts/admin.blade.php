<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Bimbel Excellent')</title>

    {{-- ✅ HANYA GUNAKAN VITE UNTUK LOAD TAILWIND DAN JS --}}
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>

<body class="bg-gray-50 text-gray-900 font-sans">

    <div class="flex min-h-screen" id="wrapper">
        {{-- Sidebar --}}
        @include('admin.partials.sidebar')
        
        {{-- Konten Utama --}}
        <div id="page-content-wrapper" class="flex-grow flex flex-col">
            {{-- Header --}}
            @include('admin.partials.header')

            {{-- Konten --}}
            <main class="p-6 flex-grow">
                @yield('content')
            </main>

            {{-- Footer --}}
            @include('admin.partials.footer')
        </div>
    </div>
@stack('scripts') {{-- <-- TAMBAHKAN BARIS INI --}}
</body>
</html>
