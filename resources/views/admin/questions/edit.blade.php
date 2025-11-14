@extends('layouts.admin')
@section('title', 'Edit Soal')

@push('styles')
<style>
    .ck-editor__editable {
        min-height: 300px;
    }
    .ck.ck-editor {
        border-radius: 0.5rem;
    }
</style>
@endpush

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Soal #{{ $question->id }}</h1>
            <p class="text-gray-600">Gunakan Rich Text Editor untuk formatting yang lebih baik</p>
        </div>
        <button type="button" onclick="toggleEditorHelp()" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-2 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition-all transform hover:scale-105 shadow-md flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>Panduan Editor</span>
        </button>
    </div>

    <!-- Info Box Editor -->
    <div id="editor-help" class="hidden mb-6 bg-gradient-to-br from-blue-50 to-indigo-50 border-l-4 border-blue-500 p-5 rounded-xl shadow-sm">
        <div class="flex items-start">
            <div class="bg-blue-500 rounded-lg p-2 mr-3">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-blue-900 mb-3 text-lg">📝 Fitur Rich Text Editor</h3>
                <ul class="text-sm text-blue-800 space-y-2 ml-4">
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>Upload Gambar:</strong> Klik icon gambar atau drag & drop langsung ke editor</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>Format Teks:</strong> Bold, italic, underline, strikethrough, warna, ukuran font</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>List & Tabel:</strong> Buat daftar bernomor, bullet points, atau tabel</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-4 h-4 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span><strong>Copy-Paste Gambar:</strong> Langsung paste gambar dari clipboard</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

     @if (session('error')) 
     <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-lg shadow-sm" role="alert">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <p class="font-medium">{{ session('error') }}</p>
        </div>
     </div>
     @endif

    <div class="bg-white rounded-xl shadow-lg border border-gray-200">
        <div class="px-6 py-4 bg-gradient-to-r from-indigo-50 to-purple-50 border-b-2 border-indigo-200">
            <h2 class="text-xl font-bold text-gray-800 flex items-center">
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg p-2 mr-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <span>Form Edit Soal</span>
            </h2>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.questions.update', $question->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Dropdown Mata Pelajaran --}}
                <div class="mb-6">
                    <label for="subject_id" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        Mata Pelajaran <span class="text-red-500 ml-1">*</span>
                    </label>
                    <select id="subject_id" name="subject_id" required class="w-full px-4 py-2.5 border-2 {{ $errors->has('subject_id') ? 'border-red-500 ring-2 ring-red-200' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($subjects as $subject) <option value="{{ $subject->id }}" {{ old('subject_id', $question->subject_id) == $subject->id ? 'selected' : '' }}> {{ $subject->name }} </option> @endforeach
                    </select>
                     @error('subject_id') <p class="text-red-500 text-sm mt-1 flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p> @enderror
                </div>
                
                {{-- Tag Soal --}}
                <div class="mb-6">
                    <label for="tag" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        Tag Soal <span class="text-gray-500 text-xs font-normal">(Opsional)</span>
                    </label>
                    <input type="text" id="tag" name="tag" value="{{ old('tag', $question->tag) }}" class="w-full px-4 py-2.5 border-2 {{ $errors->has('tag') ? 'border-red-500 ring-2 ring-red-200' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Contoh: Paket1, TKP2024, dll">
                    <p class="text-gray-500 text-xs mt-1.5 ml-1 flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        Tag membantu mengelompokkan soal, misal: TKP Paket 1, TWK 2024, dll.
                    </p>
                    @error('tag') <p class="text-red-500 text-sm mt-1 flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p> @enderror
                </div>

                {{-- Isi Pertanyaan --}}
                <div class="mb-4">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                        Isi Pertanyaan <span class="text-red-500">*</span>
                        <span class="text-xs text-gray-500 font-normal ml-2">(Gunakan editor untuk formatting & upload gambar)</span>
                    </label>
                    <textarea name="content" id="content">{{ old('content', $question->content) }}</textarea>
                    @error('content') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Gambar Pertanyaan --}}
                <div class="mb-6">
                    <label for="question_image" class="block text-sm font-medium text-gray-700 mb-2">Ganti Gambar Pertanyaan (Opsional, maks 2MB)</label>
                    @if ($question->image)
                        <div class="mt-2 mb-2 flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <p class="mb-1 text-xs text-gray-500">Gambar saat ini:</p>
                                <img id="existing_question_image" src="{{ asset('storage/' . $question->image) }}" alt="Question Image" class="border border-gray-300 p-1 rounded max-w-[150px] h-auto">
                            </div>
                            <div class="flex items-center">
                                <input class="form-checkbox h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500" type="checkbox" name="remove_question_image" id="remove_question_image" value="1">
                                <label class="ml-2 text-sm text-red-600" for="remove_question_image">Hapus gambar ini</label>
                            </div>
                        </div>
                    @endif
                    <input type="file" name="question_image" id="question_image" accept="image/*" onchange="previewImage(this, 'question_image_preview')"
                           class="w-full px-3 py-2 border {{ $errors->has('question_image') ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300' }} rounded-lg file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <small class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar.</small>
                    @error('question_image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    <div id="question_image_preview" class="mt-2 hidden"><img class="max-w-xs h-auto rounded border" alt="Preview Baru"></div>
                </div>

                <hr class="my-8 border-t-2 border-gray-200">

                <div class="flex items-center mb-4">
                    <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg p-2 mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Pilihan Jawaban & Skor <span class="text-red-500">*</span></h2>
                        <p class="text-gray-600 text-sm">Edit pilihan yang ada atau tambahkan di slot kosong (minimal 2 pilihan harus diisi)</p>
                    </div>
                </div>
                 @error('options') <p class="text-red-500 text-sm mb-3 flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p> @enderror

                @php $existingOptions = $question->options->keyBy(function($item, $key) { return $key; }); $totalOptionsToShow = 5; @endphp

                @for ($i = 0; $i < $totalOptionsToShow; $i++)
                    @php $option = $existingOptions->get($i); @endphp
                    <div class="mb-4 p-5 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl border-2 border-gray-300 shadow-sm">
                        <label class="block text-md font-bold text-gray-800 mb-3 flex items-center">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white text-sm mr-2">{{ chr(65 + $i) }}</span>
                            Pilihan {{ chr(65 + $i) }}
                        </label>
                        <input type="hidden" name="options[{{ $i }}][id]" value="{{ $option->id ?? '' }}">
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-3">
                            <div class="md:col-span-5"> {{-- Teks Opsi --}}
                                <label for="option_{{ $i }}_text" class="block text-sm font-semibold text-gray-700 mb-1.5">Teks Pilihan</label>
                                <input type="text" id="option_{{ $i }}_text" name="options[{{ $i }}][text]" value="{{ old('options.'.$i.'.text', $option->content ?? '') }}" class="w-full px-4 py-2.5 border-2 {{ $errors->has('options.'.$i.'.text') ? 'border-red-500 ring-2 ring-red-200' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Isi Pilihan Jawaban {{ chr(65 + $i) }}">
                                @error('options.'.$i.'.text') <p class="text-red-500 text-sm mt-1 flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p> @enderror
                            </div>
                            <div class="md:col-span-1"> {{-- Skor Opsi --}}
                                <label for="option_{{ $i }}_score" class="block text-sm font-semibold text-gray-700 mb-1.5">Skor</label>
                                <input type="number" id="option_{{ $i }}_score" name="options[{{ $i }}][score]" value="{{ old('options.'.$i.'.score', $option->score ?? 0) }}" min="0" required class="w-full px-4 py-2.5 border-2 {{ $errors->has('options.'.$i.'.score') ? 'border-red-500 ring-2 ring-red-200' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-center font-bold">
                                @error('options.'.$i.'.score') <p class="text-red-500 text-sm mt-1 flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p> @enderror
                            </div>
                        </div>
                         <div> {{-- Gambar Opsi --}}
                             <label for="option_{{ $i }}_image" class="block text-sm font-medium text-gray-700 mb-1">Ganti Gambar (Opsional, maks 2MB)</label>
                              @if ($option && $option->image)
                                <div class="mt-1 mb-2 flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <p class="mb-1 text-xs text-gray-500">Gambar saat ini:</p>
                                        <img id="existing_option_image_{{ $i }}" src="{{ asset('storage/' . $option->image) }}" alt="Option Image" class="border border-gray-300 p-1 rounded max-w-[100px] h-auto">
                                    </div>
                                    <div class="flex items-center">
                                        <input class="form-checkbox h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500" type="checkbox" name="options[{{ $i }}][remove_image]" id="remove_option_image_{{ $i }}" value="1">
                                        <label class="ml-2 text-sm text-red-600" for="remove_option_image_{{ $i }}">Hapus gambar ini</label>
                                    </div>
                                </div>
                              @endif
                             <input type="file" id="option_{{ $i }}_image" name="options[{{ $i }}][image]" accept="image/*" onchange="previewImage(this, 'option_{{ $i }}_image_preview')"
                                    class="w-full px-3 py-2 border {{ $errors->has('options.'.$i.'.image') ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300' }} rounded-lg file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                             <small class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar.</small>
                             @error('options.'.$i.'.image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                             <div id="option_{{ $i }}_image_preview" class="mt-2 hidden"><img class="max-w-[100px] h-auto rounded border" alt="Preview Baru"></div>
                         </div>
                    </div>
                @endfor

                <hr class="my-8 border-t-2 border-gray-200">

                <div class="flex items-center mb-4">
                    <div class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-lg p-2 mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Pembahasan <span class="text-gray-500 text-sm font-normal">(Opsional)</span></h2>
                        <p class="text-gray-600 text-sm">Tambahkan penjelasan jawaban untuk membantu siswa memahami</p>
                    </div>
                </div>
                {{-- Pembahasan Teks --}}
                <div class="mb-4">
                    <label for="explanation" class="block text-sm font-medium text-gray-700 mb-2">
                        Teks Pembahasan
                        <span class="text-xs text-gray-500 font-normal ml-2">(Gunakan editor untuk formatting & upload gambar)</span>
                    </label>
                    <textarea name="explanation" id="explanation">{{ old('explanation', $question->explanation->content ?? '') }}</textarea>
                    @error('explanation') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                 {{-- Gambar Pembahasan --}}
                 <div class="mb-6">
                    <label for="explanation_image" class="block text-sm font-medium text-gray-700 mb-2">Ganti Gambar Pembahasan (Opsional, maks 2MB)</label>
                    @if ($question->explanation && $question->explanation->image)
                        <div class="mt-2 mb-2 flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <p class="mb-1 text-xs text-gray-500">Gambar saat ini:</p>
                                <img id="existing_explanation_image" src="{{ asset('storage/' . $question->explanation->image) }}" alt="Explanation Image" class="border border-gray-300 p-1 rounded max-w-[150px] h-auto">
                            </div>
                            <div class="flex items-center">
                                <input class="form-checkbox h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500" type="checkbox" name="remove_explanation_image" id="remove_explanation_image" value="1">
                                <label class="ml-2 text-sm text-red-600" for="remove_explanation_image">Hapus gambar ini</label>
                            </div>
                        </div>
                    @endif
                    <input type="file" name="explanation_image" id="explanation_image" accept="image/*" onchange="previewImage(this, 'explanation_image_preview')"
                           class="w-full px-3 py-2 border {{ $errors->has('explanation_image') ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300' }} rounded-lg file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-yellow-50 file:text-yellow-700 hover:file:bg-yellow-100">
                     <small class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar.</small>
                    @error('explanation_image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    <div id="explanation_image_preview" class="mt-2 hidden"><img class="max-w-xs h-auto rounded border" alt="Preview Baru"></div>
                 </div>

                {{-- Tombol Aksi --}}
                <div class="flex items-center space-x-3 mt-8 pt-6 border-t-2 border-gray-200">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all transform hover:scale-105 shadow-md flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="font-semibold">Update Soal</span>
                    </button>
                    <a href="{{ route('admin.questions.index') }}" class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-6 py-3 rounded-lg hover:from-gray-600 hover:to-gray-700 transition-all transform hover:scale-105 shadow-md flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span class="font-semibold">Batal</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // CKEditor 5 Custom Upload Adapter
        class MyUploadAdapter {
            constructor(loader) {
                this.loader = loader;
            }

            upload() {
                return this.loader.file.then(file => new Promise((resolve, reject) => {
                    const data = new FormData();
                    data.append('file', file);

                    fetch('{{ route('admin.questions.upload-image') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: data
                    })
                    .then(response => response.json())
                    .then(result => {
                        resolve({
                            default: result.location
                        });
                    })
                    .catch(error => {
                        reject(error);
                    });
                }));
            }

            abort() {
                // Reject promise on abort
            }
        }

        function MyCustomUploadAdapterPlugin(editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                return new MyUploadAdapter(loader);
            };
        }

        // Initialize CKEditor for content
        const contentElement = document.querySelector('#content');
        if (contentElement) {
            ClassicEditor
                .create(contentElement, {
                    extraPlugins: [MyCustomUploadAdapterPlugin],
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', '|',
                            'fontSize', 'fontColor', 'fontBackgroundColor', '|',
                            'alignment', '|',
                            'bulletedList', 'numberedList', '|',
                            'indent', 'outdent', '|',
                            'link', 'imageUpload', 'insertTable', 'blockQuote', '|',
                            'undo', 'redo'
                        ]
                    },
                    image: {
                        toolbar: [
                            'imageTextAlternative', 'imageStyle:inline', 'imageStyle:block', 'imageStyle:side'
                        ]
                    },
                    table: {
                        contentToolbar: [
                            'tableColumn', 'tableRow', 'mergeTableCells'
                        ]
                    },
                    placeholder: 'Tulis pertanyaan soal di sini...'
                })
                .catch(error => {
                    console.error('Error initializing content editor:', error);
                });
        }

        // Initialize CKEditor for explanation
        const explanationElement = document.querySelector('#explanation');
        if (explanationElement) {
            ClassicEditor
                .create(explanationElement, {
                    extraPlugins: [MyCustomUploadAdapterPlugin],
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'underline', '|',
                            'fontSize', 'fontColor', '|',
                            'bulletedList', 'numberedList', '|',
                            'link', 'imageUpload', 'insertTable', '|',
                            'undo', 'redo'
                        ]
                    },
                    image: {
                        toolbar: [
                            'imageTextAlternative', 'imageStyle:inline', 'imageStyle:block'
                        ]
                    },
                    table: {
                        contentToolbar: [
                            'tableColumn', 'tableRow', 'mergeTableCells'
                        ]
                    },
                    placeholder: 'Tulis pembahasan jawaban di sini...'
                })
                .catch(error => {
                    console.error('Error initializing explanation editor:', error);
                });
        }
    });

    // Toggle editor help
    function toggleEditorHelp() {
        const helpBox = document.getElementById('editor-help');
        helpBox.classList.toggle('hidden');
    }

    // Script Preview Gambar untuk halaman edit
    function previewImage(input, previewId) {
        const previewContainer = document.getElementById(previewId);
        const previewImg = previewContainer ? previewContainer.querySelector('img') : null;
        if (!previewContainer || !previewImg) return;

        // Cari elemen gambar lama & checkbox hapus (jika ada)
        const baseId = input.id.replace('_image', ''); // e.g., question, option_0, explanation
        const existingImageEl = document.getElementById(`existing_${baseId}_image`);
        const removeCheckbox = document.getElementById(`remove_${baseId}_image`);

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewContainer.classList.remove('hidden');
                // Sembunyikan gambar lama jika ada preview baru
                if(existingImageEl) existingImageEl.closest('div.flex-shrink-0, div.mt-2').style.display = 'none'; // Sembunyikan parent div
                if(removeCheckbox) removeCheckbox.checked = false; // Uncheck 'hapus'
            };
            reader.readAsDataURL(input.files[0]);
        } else {
             // Jika file dibatalkan, tampilkan lagi gambar lama & sembunyikan preview
            previewImg.src = '';
            previewContainer.classList.add('hidden');
             if(existingImageEl) existingImageEl.closest('div.flex-shrink-0, div.mt-2').style.display = ''; // Tampilkan lagi parent div
        }
    }

    // Listener ke checkbox hapus
    document.querySelectorAll('input[name^="remove_"], input[name^="options"][name$="[remove_image]"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            // Dapatkan ID dasar (question, option_0, explanation)
            let baseId = '';
            if (this.name.startsWith('options')) { // Untuk opsi
                 const matches = this.name.match(/options\[(\d+)\]\[remove_image\]/);
                 if (matches) baseId = `option_${matches[1]}`;
            } else { // Untuk question atau explanation
                 baseId = this.id.replace('remove_', '');
            }
            if(!baseId) return;

            const existingImageEl = document.getElementById(`existing_${baseId}_image`);
            const fileInputId = baseId + '_image';
            const fileInput = document.getElementById(fileInputId);
            const previewId = `${fileInputId}_preview`;
            const previewContainer = document.getElementById(previewId);

            if (existingImageEl) {
                existingImageEl.closest('div.flex-shrink-0, div.mt-2').style.display = this.checked ? 'none' : '';
            }
             // Jika "hapus" dicentang, reset input file & previewnya
             if(this.checked) {
                 if(fileInput) fileInput.value = '';
                 if(previewContainer) {
                     previewContainer.classList.add('hidden');
                     const previewImg = previewContainer.querySelector('img');
                     if(previewImg) previewImg.src = '';
                 }
             }
        });
    });
</script>
@endpush