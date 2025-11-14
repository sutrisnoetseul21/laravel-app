@extends('layouts.admin')
@section('title', 'Edit Kategori Paket')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Edit Kategori Paket</h1>
        <a href="{{ route('admin.package-categories.index') }}" class="text-sm text-blue-600 hover:underline">
            &larr; Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p class="font-bold">Terjadi Kesalahan:</p>
            <ul> @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6">
            <form action="{{ route('admin.package-categories.update', $packageCategory->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $packageCategory->name) }}" required
                           class="w-full px-3 py-2 border {{ $errors->has('name') ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Misal: SKD CPNS, PPPK Guru, Kedinasan">
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="mb-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (Opsional)</label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full px-3 py-2 border {{ $errors->has('description') ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Jelaskan sedikit tentang kategori ini">{{ old('description', $packageCategory->description) }}</textarea>
                    @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center space-x-3 border-t pt-4">
                    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition-colors"> Update Kategori </button>
                    <a href="{{ route('admin.package-categories.index') }}" class="bg-gray-200 text-gray-800 px-5 py-2 rounded-lg hover:bg-gray-300 transition-colors"> Batal </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection