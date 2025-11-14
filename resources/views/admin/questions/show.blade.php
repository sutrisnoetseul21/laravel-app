@extends('layouts.admin')
@section('title', 'Detail Soal')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Detail Soal #{{ $question->id }}</h1>
            <p class="text-gray-600">Informasi lengkap tentang soal ini</p>
        </div>
        <a href="{{ route('admin.questions.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-5 py-2.5 rounded-lg hover:from-gray-600 hover:to-gray-700 transition-all transform hover:scale-105 shadow-md flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        {{-- Header: Mata Pelajaran & Tag --}}
        <div class="px-6 py-4 bg-gradient-to-r from-indigo-50 to-purple-50 border-b-2 border-indigo-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg p-2">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="text-sm text-gray-600 font-medium">Mata Pelajaran</span>
                        <p class="text-lg font-bold text-gray-800">{{ $question->subject->name ?? 'N/A' }}</p>
                    </div>
                </div>
                @if($question->tag)
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        <span class="px-3 py-1.5 text-sm font-bold rounded-full bg-gradient-to-r from-teal-500 to-cyan-600 text-white shadow-md">{{ $question->tag }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="p-6 space-y-6">
            {{-- Pertanyaan --}}
            <div>
                <div class="flex items-center mb-3">
                    <div class="bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg p-2 mr-3">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Pertanyaan</h2>
                </div>
                <div class="p-5 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl border-2 border-blue-200 shadow-sm">
                    <div class="text-gray-900 prose max-w-none">{!! safe_html($question->content) !!}</div>
                    @if ($question->image)
                        <div class="mt-4 pt-4 border-t border-blue-200">
                            <p class="text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Gambar Pertanyaan:
                            </p>
                            <img src="{{ asset('storage/' . $question->image) }}" alt="Gambar Pertanyaan" class="max-w-lg h-auto rounded-lg border-2 border-blue-300 shadow-md">
                        </div>
                    @endif
                </div>
            </div>

            {{-- Pilihan Jawaban --}}
            <div>
                <div class="flex items-center mb-3">
                    <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg p-2 mr-3">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Pilihan Jawaban</h2>
                </div>
                <div class="space-y-3">
                    @forelse($question->options as $index => $option)
                        <div class="p-4 rounded-xl border-2 transition-all {{ $option->score > 0 ? 'bg-gradient-to-r from-green-50 to-emerald-50 border-green-400 shadow-md' : 'bg-gray-50 border-gray-300' }}">
                            <div class="flex items-start justify-between">
                                <div class="flex-grow">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full font-bold text-white text-sm mr-2 {{ $option->score > 0 ? 'bg-gradient-to-br from-green-500 to-emerald-600 shadow-sm' : 'bg-gradient-to-br from-gray-400 to-gray-500' }}">
                                        {{ chr(65 + $index) }}
                                    </span>
                                    <span class="text-gray-900 prose max-w-none inline">{!! safe_html($option->content ?? '(Tidak ada teks)') !!}</span>
                                    @if ($option->image)
                                        <div class="mt-3 ml-9">
                                            <p class="text-xs font-semibold text-gray-600 mb-2 flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                Gambar Opsi:
                                            </p>
                                            <img src="{{ asset('storage/' . $option->image) }}" alt="Gambar Opsi" class="max-w-[200px] h-auto rounded-lg border-2 border-gray-300 shadow-sm">
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4 flex flex-col items-end space-y-1">
                                    <span class="px-3 py-1 text-xs font-bold rounded-full shadow-sm {{ $option->score > 0 ? 'bg-gradient-to-r from-green-500 to-emerald-600 text-white' : 'bg-gradient-to-r from-blue-400 to-blue-500 text-white' }}">
                                        Skor: {{ $option->score }}
                                    </span>
                                    @if($option->score > 0)
                                        <span class="inline-flex items-center px-2 py-0.5 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                            </svg>
                                            Benar
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 italic">Soal ini belum memiliki pilihan jawaban.</p>
                    @endforelse
                </div>
            </div>

             {{-- Pembahasan --}}
            <div>
                <div class="flex items-center mb-3">
                    <div class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-lg p-2 mr-3">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Pembahasan</h2>
                </div>
                 @if ($question->explanation)
                    <div class="p-5 bg-gradient-to-br from-yellow-50 to-amber-50 rounded-xl border-2 border-yellow-300 shadow-sm">
                        @if (!empty($question->explanation->content))
                            <div class="text-gray-900 prose max-w-none">{!! safe_html($question->explanation->content) !!}</div>
                        @endif
                        @if ($question->explanation->image)
                            <div class="mt-4 {{ !empty($question->explanation->content) ? 'pt-4 border-t border-yellow-300' : '' }}">
                                <p class="text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Gambar Pembahasan:
                                </p>
                                <img src="{{ asset('storage/' . $question->explanation->image) }}" alt="Gambar Pembahasan" class="max-w-lg h-auto rounded-lg border-2 border-yellow-400 shadow-md">
                            </div>
                        @endif
                        @if (empty($question->explanation->content) && empty($question->explanation->image))
                             <p class="text-gray-500 italic flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Pembahasan ada, tetapi konten dan gambar kosong.
                             </p>
                        @endif
                    </div>
                @else
                    <div class="p-5 bg-gray-50 rounded-xl border-2 border-gray-200">
                        <p class="text-gray-500 italic flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            Tidak ada pembahasan untuk soal ini.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Footer: Tombol Edit --}}
        <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100 border-t-2 border-gray-200 flex items-center justify-between">
            <div class="text-sm text-gray-600">
                <span class="font-semibold">ID Soal:</span> #{{ $question->id }}
            </div>
            <a href="{{ route('admin.questions.edit', $question->id) }}" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-5 py-2.5 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all transform hover:scale-105 shadow-md inline-flex items-center space-x-2">
                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                 </svg>
                <span>Edit Soal</span>
            </a>
        </div>
    </div>
</div>
@endsection