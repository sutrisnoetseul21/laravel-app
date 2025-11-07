<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    {{-- Judul akan diambil dari @section('title') di file anak --}}
    <title>@yield('title') - Bimbel Excellent</title>

    {{-- Font Google --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Vite Assets (Tailwind CSS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-['Inter']">

    <div class="min-h-screen flex">
        {{-- LEFT SIDE - Branding (Hidden on mobile, shown on desktop) --}}
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-600 to-indigo-700 items-center justify-center p-12 relative overflow-hidden">
            {{-- Decorative circles --}}
            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-white opacity-10 rounded-full -ml-48 -mb-48"></div>
            
            <div class="relative z-10 text-white text-center">
                {{-- Logo --}}
                <div class="mb-8 flex justify-center">
                    <img src="{{ asset('images/logo-excellent1.png') }}" alt="Bimbel Excellent" class="h-20 w-auto drop-shadow-2xl">
                </div>
                
                {{-- Brand Name --}}
                <h1 class="text-5xl font-bold mb-6 drop-shadow-lg">
                    Bimbel Excellent
                </h1>
                
                {{-- Description --}}
                <p class="text-xl text-blue-100 leading-relaxed max-w-lg mx-auto mb-8">
                    Bimbel Excellent merupakan bimbel belajar terpercaya untuk persiapan tes CPNS dan PPPK dengan metode pembelajaran modern dan mentor berpengalaman.
                </p>
                
                {{-- Features --}}
                <div class="space-y-4 max-w-sm mx-auto">
                    <div class="flex items-center text-left bg-white rounded-lg p-4 shadow-lg">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <span class="text-2xl">📚</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Materi Terlengkap</h3>
                            <p class="text-sm text-gray-600">Update sesuai kisi-kisi terbaru</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center text-left bg-white rounded-lg p-4 shadow-lg">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <span class="text-2xl">👨‍🏫</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Mentor Berpengalaman</h3>
                            <p class="text-sm text-gray-600">Dibimbing ASN aktif</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center text-left bg-white rounded-lg p-4 shadow-lg">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <span class="text-2xl">📊</span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Analisis Mendalam</h3>
                            <p class="text-sm text-gray-600">Progress tracking lengkap</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT SIDE - Login Form (Full width on mobile, half on desktop) --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-12">
            <div class="w-full max-w-md">
                @yield('content')
            </div>
        </div>
    </div>

</body>
</html>