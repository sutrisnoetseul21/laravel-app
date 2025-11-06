@extends('layouts.admin')
@section('title', 'Detail Soal')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Detail Soal</h1>
        <a href="{{ route('admin.questions.index') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors text-sm">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        {{-- Header: Mata Pelajaran & Tag --}}
        <div class="px-6 py-3 bg-gray-50 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <strong>Mata Pelajaran:</strong> {{ $question->subject->name ?? 'N/A' }}
                </div>
                @if($question->tag)
                    <div>
                        <strong>Tag:</strong> <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ $question->tag }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="p-6 space-y-6">
            {{-- Pertanyaan --}}
            <div>
                <h2 class="text-lg font-semibold text-gray-800 mb-2">Pertanyaan:</h2>
                <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <div class="text-gray-900 prose max-w-none">{!! safe_html($question->content) !!}</div>
                    @if ($question->image)
                        <div class="mt-4">
                            <p class="text-sm text-gray-600 mb-1">Gambar Pertanyaan:</p>
                            <img src="{{ asset('storage/' . $question->image) }}" alt="Gambar Pertanyaan" class="max-w-md h-auto rounded border border-gray-300">
                        </div>
                    @endif
                </div>
            </div>

            {{-- Pilihan Jawaban --}}
            <div>
                <h2 class="text-lg font-semibold text-gray-800 mb-2">Pilihan Jawaban:</h2>
                <div class="space-y-3">
                    @forelse($question->options as $index => $option)
                        <div class="p-4 rounded-lg border {{ $option->score > 0 ? 'bg-green-50 border-green-300' : 'bg-gray-50 border-gray-200' }}">
                            <div class="flex items-start justify-between">
                                <div class="flex-grow">
                                    <span class="font-bold text-gray-800">{{ chr(65 + $index) }}.</span>
                                    <span class="ml-2 text-gray-900 prose max-w-none inline">{!! safe_html($option->content ?? '(Tidak ada teks)') !!}</span>
                                    @if ($option->image)
                                        <div class="mt-2 ml-6">
                                            <p class="text-xs text-gray-500 mb-1">Gambar Opsi:</p>
                                            <img src="{{ asset('storage/' . $option->image) }}" alt="Gambar Opsi" class="max-w-[150px] h-auto rounded border border-gray-300">
                                        </div>
                                    @endif
                                </div>
                                <span class="ml-4 px-2 py-1 text-xs font-semibold rounded-full {{ $option->score > 0 ? 'bg-green-200 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    Skor: {{ $option->score }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">Soal ini belum memiliki pilihan jawaban.</p>
                    @endforelse
                </div>
            </div>

             {{-- Pembahasan --}}
            <div>
                <h2 class="text-lg font-semibold text-gray-800 mb-2">Pembahasan:</h2>
                 @if ($question->explanation)
                    <div class="p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                        @if (!empty($question->explanation->content))
                            <div class="text-gray-900 prose max-w-none">{!! safe_html($question->explanation->content) !!}</div>
                        @endif
                        @if ($question->explanation->image)
                            <div class="mt-4 {{ !empty($question->explanation->content) ? 'pt-4 border-t border-yellow-300' : '' }}">
                                <p class="text-sm text-gray-600 mb-1">Gambar Pembahasan:</p>
                                <img src="{{ asset('storage/' . $question->explanation->image) }}" alt="Gambar Pembahasan" class="max-w-md h-auto rounded border border-gray-300">
                            </div>
                        @endif
                        @if (empty($question->explanation->content) && empty($question->explanation->image))
                             <p class="text-gray-500 italic">Pembahasan ada, tetapi konten dan gambar kosong.</p>
                        @endif
                    </div>
                @else
                    <p class="text-gray-500 italic">Tidak ada pembahasan untuk soal ini.</p>
                @endif
            </div>
        </div>

        {{-- Footer: Tombol Edit --}}
        <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-right">
            <a href="{{ route('admin.questions.edit', $question->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition-colors text-sm inline-flex items-center">
                 <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">...</svg>
                Edit Soal Ini
            </a>
        </div>
    </div>
</div>
@endsection