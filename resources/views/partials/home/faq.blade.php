<section id="faq" class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Frequently Asked Questions</h2>
            <p class="text-xl text-gray-600">Pertanyaan yang sering diajukan</p>
        </div>
        
        <div class="max-w-3xl mx-auto space-y-4">
            {{-- FAQ Item 1 --}}
            <div x-data="{ open: false }" class="border border-gray-200 rounded-lg">
                <button @click="open = !open" class="w-full text-left p-6 focus:outline-none">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800">Apakah materi selalu update sesuai kisi-kisi terbaru?</h3>
                        <span class="text-gray-500 transform transition-transform" :class="open ? 'rotate-45' : ''" x-text="open ? '−' : '+'"></span>
                    </div>
                </button>
                <div x-show="open" x-transition class="px-6 pb-6">
                    <p class="text-gray-600">Ya, tim kami selalu memantau dan mengupdate materi sesuai dengan kisi-kisi dan regulasi terbaru dari BKN.</p>
                </div>
            </div>
            
            {{-- FAQ Item 2 --}}
            <div x-data="{ open: false }" class="border border-gray-200 rounded-lg">
                <button @click="open = !open" class="w-full text-left p-6 focus:outline-none">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800">Berapa lama akses belajar yang diberikan?</h3>
                        <span class="text-gray-500 transform transition-transform" :class="open ? 'rotate-45' : ''" x-text="open ? '−' : '+'"></span>
                    </div>
                </button>
                <div x-show="open" x-transition class="px-6 pb-6">
                    <p class="text-gray-600">Akses belajar disesuaikan dengan paket yang dipilih, mulai dari 3 bulan hingga 12 bulan dengan berbagai fitur yang berbeda.</p>
                </div>
            </div>
            
            {{-- FAQ Item 3 --}}
            <div x-data="{ open: false }" class="border border-gray-200 rounded-lg">
                <button @click="open = !open" class="w-full text-left p-6 focus:outline-none">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800">Apakah ada garansi lulus?</h3>
                        <span class="text-gray-500 transform transition-transform" :class="open ? 'rotate-45' : ''" x-text="open ? '−' : '+'"></span>
                    </div>
                </button>
                <div x-show="open" x-transition class="px-6 pb-6">
                    <p class="text-gray-600">Paket Ultimate menyediakan garansi lulus dengan syarat dan ketentuan yang berlaku. Jika tidak lulus, akan ada program remedial gratis.</p>
                </div>
            </div>
        </div>
    </div>
</section>