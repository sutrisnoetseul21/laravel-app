@extends('layouts.admin')
@section('title', 'Edit Jadwal Tes')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Edit Jadwal: {{ Str::limit($scheduledExam->title, 20) }}</h1>
        <a href="{{ route('admin.scheduled-exams.index') }}" class="text-sm text-blue-600 hover:underline">
            &larr; Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-md" role="alert">
            <p class="font-bold">Terjadi Kesalahan:</p>
            <ul class="list-disc list-inside"> @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <form action="{{ route('admin.scheduled-exams.update', $scheduledExam->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="p-6 space-y-6">
                {{-- Informasi Ujian --}}
                <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <h4 class="text-lg font-semibold text-blue-800 mb-3">📋 Informasi Tes Serentak</h4>
                    
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Sesi Ujian <span class="text-red-500">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $scheduledExam->title) }}" required class="w-full px-3 py-2 border {{ $errors->has('title') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                        @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="exam_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Template Ujian <span class="text-red-500">*</span></label>
                        <select name="exam_id" id="exam_id" class="w-full px-3 py-2 border {{ $errors->has('exam_id') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500" required>
                            <option value="">-- Pilih Ujian --</option>
                            @foreach ($exams as $exam)
                                <option value="{{ $exam->id }}" {{ old('exam_id', $scheduledExam->exam_id) == $exam->id ? 'selected' : '' }}>
                                    {{ $exam->title }} (Paket: {{ $exam->package->title ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('exam_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Pengaturan Waktu --}}
                 <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                    <h4 class="text-lg font-semibold text-green-800 mb-3">⚙️ Pengaturan Waktu & Status</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Waktu Mulai --}}
                        <div>
                            <label for="start_time" class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai <span class="text-red-500">*</span></label>
                            <input type="datetime-local" id="start_time" name="start_time" value="{{ old('start_time', \Carbon\Carbon::parse($scheduledExam->start_time)->format('Y-m-d\TH:i')) }}" required class="w-full px-3 py-2 border {{ $errors->has('start_time') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                            @error('start_time')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        {{-- Waktu Selesai --}}
                        <div>
                            <label for="end_time" class="block text-sm font-medium text-gray-700 mb-1">Waktu Selesai <span class="text-red-500">*</span></label>
                            <input type="datetime-local" id="end_time" name="end_time" value="{{ old('end_time', \Carbon\Carbon::parse($scheduledExam->end_time)->format('Y-m-d\TH:i')) }}" required class="w-full px-3 py-2 border {{ $errors->has('end_time') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                            @error('end_time')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    {{-- Status --}}
                    <div class="mt-4">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                        <select id="status" name="status" required class="w-full px-3 py-2 border {{ $errors->has('status') ? 'border-red-500' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option value="pending" {{ old('status', $scheduledExam->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="ongoing" {{ old('status', $scheduledExam->status) == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="completed" {{ old('status', $scheduledExam->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                 </div>
            </div>
            
            <div class="px-6 py-4 bg-gray-50 border-t flex items-center space-x-3">
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium"> Update Jadwal </button>
                <a href="{{ route('admin.scheduled-exams.index') }}" class="bg-gray-200 text-gray-800 px-5 py-2 rounded-lg hover:bg-gray-300 transition-colors text-sm font-medium"> Batal </a>
            </div>
        </form>
    </div>
</div>
@endsection