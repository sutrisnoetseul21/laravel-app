{{-- 
  Gunakan layout app.blade.php sebagai bungkus.
  Variabel $packages dan $articles otomatis tersedia di sini 
  karena di-passing dari HomeController.
--}}
<x-app-layout>

    {{-- Memanggil Header --}}
    @include('partials.home.header')

    {{-- Memanggil Section Beranda --}}
    @include('partials.home.beranda')
    
    {{-- Memanggil Section Keunggulan --}}
    @include('partials.home.keunggulan')
    
    {{-- Memanggil Section Paket Belajar (mengirimkan var $packages) --}}
    @include('partials.home.paket', ['packages' => $packages])
    
    {{-- Memanggil Section Artikel (mengirimkan var $articles) --}}
    @include('partials.home.artikel', ['articles' => $articles])
    
    {{-- Memanggil Section Testimoni --}}
    @include('partials.home.testimoni')

    {{-- Memanggil Section FAQ --}}
    @include('partials.home.faq')
    
    {{-- Memanggil Footer --}}
    @include('partials.home.footer')

</x-app-layout>