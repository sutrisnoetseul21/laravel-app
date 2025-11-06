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
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Soal</h1>
            <p class="text-sm text-gray-600 mt-1">Gunakan Rich Text Editor untuk formatting yang lebih baik</p>
        </div>
        <button type="button" onclick="toggleEditorHelp()" class="text-blue-600 hover:text-blue-700 text-sm font-medium flex items-center gap-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Panduan Editor
        </button>
    </div>

    <!-- Info Box Editor -->
    <div id="editor-help" class="hidden mb-4 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
        <h3 class="font-semibold text-blue-900 mb-2">📝 Fitur Rich Text Editor:</h3>
        <ul class="text-sm text-blue-800 space-y-1 ml-4">
            <li>✅ <strong>Upload Gambar:</strong> Klik icon gambar atau drag & drop langsung ke editor</li>
            <li>✅ <strong>Format Teks:</strong> Bold, italic, underline, strikethrough, warna, dll</li>
            <li>✅ <strong>List & Tabel:</strong> Buat daftar bernomor, bullet points, atau tabel</li>
            <li>✅ <strong>Link & Media:</strong> Insert link URL atau embed video</li>
            <li>✅ <strong>Copy-Paste Gambar:</strong> Langsung paste gambar dari clipboard</li>
        </ul>
    </div>

     @if (session('error')) <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert"><p>{{ session('error') }}</p></div> @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6">
            <form action="{{ route('admin.questions.update', $question->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Dropdown Mata Pelajaran --}}
                <div class="mb-4">
                    <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-2">Mata Pelajaran <span class="text-red-500">*</span></label>
                    <select id="subject_id" name="subject_id" required class="w-full px-3 py-2 border {{ $errors->has('subject_id') ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($subjects as $subject) <option value="{{ $subject->id }}" {{ old('subject_id', $question->subject_id) == $subject->id ? 'selected' : '' }}> {{ $subject->name }} </option> @endforeach
                    </select>
                     @error('subject_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                
                {{-- Tag Soal --}}
                <div class="mb-4">
                    <label for="tag" class="block text-sm font-medium text-gray-700 mb-2">Tag Soal (Opsional)</label>
                    <input type="text" id="tag" name="tag" value="{{ old('tag', $question->tag) }}" class="w-full px-3 py-2 border {{ $errors->has('tag') ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Mis: Paket1, TKP2024, dll">
                    <p class="text-gray-500 text-xs mt-1">Tag membantu mengelompokkan soal, misal: TKP Paket 1, TWK 2024, dll.</p>
                    @error('tag') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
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

                <hr class="my-6">

                <h2 class="text-lg font-semibold text-gray-800 mb-2">Pilihan Jawaban & Skor <span class="text-red-500">*</span></h2>
                <p class="text-gray-600 text-sm mb-4">Edit pilihan yang ada atau tambahkan di slot kosong (minimal 2 pilihan harus diisi).</p>
                 @error('options') <p class="text-red-500 text-sm mb-3">{{ $message }}</p> @enderror

                @php $existingOptions = $question->options->keyBy(function($item, $key) { return $key; }); $totalOptionsToShow = 5; @endphp

                @for ($i = 0; $i < $totalOptionsToShow; $i++)
                    @php $option = $existingOptions->get($i); @endphp
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <label class="block text-md font-semibold text-gray-700 mb-3">Pilihan {{ chr(65 + $i) }}</label>
                        <input type="hidden" name="options[{{ $i }}][id]" value="{{ $option->id ?? '' }}">
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-3">
                            <div class="md:col-span-5"> {{-- Teks Opsi --}}
                                <label for="option_{{ $i }}_text" class="sr-only">Teks Pilihan {{ chr(65 + $i) }}</label>
                                <input type="text" id="option_{{ $i }}_text" name="options[{{ $i }}][text]" value="{{ old('options.'.$i.'.text', $option->content ?? '') }}" class="w-full px-3 py-2 border {{ $errors->has('options.'.$i.'.text') ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Isi Pilihan Jawaban {{ chr(65 + $i) }}">
                                @error('options.'.$i.'.text') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="md:col-span-1"> {{-- Skor Opsi --}}
                                <label for="option_{{ $i }}_score" class="block text-sm font-medium text-gray-700 mb-1">Skor</label>
                                <input type="number" id="option_{{ $i }}_score" name="options[{{ $i }}][score]" value="{{ old('options.'.$i.'.score', $option->score ?? 0) }}" min="0" required class="w-full px-3 py-2 border {{ $errors->has('options.'.$i.'.score') ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('options.'.$i.'.score') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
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

                <hr class="my-6">

                 <h2 class="text-lg font-semibold text-gray-800 mb-2">Pembahasan (Opsional)</h2>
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
                <div class="flex items-center space-x-3 mt-6 border-t pt-4">
                    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition-colors"> Update Soal </button>
                    <a href="{{ route('admin.questions.index') }}" class="bg-gray-200 text-gray-800 px-5 py-2 rounded-lg hover:bg-gray-300 transition-colors"> Batal </a>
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