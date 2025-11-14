@extends('admin.layouts.admin')
@section('title', 'Edit Mata Pelajaran')
@section('content')
<div class="container">
    <h2>Edit Mata Pelajaran: {{ $subject->name }}</h2>
    <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="exam_category_id" class="form-label">Kategori Ujian</label>
            <select class="form-select" id="exam_category_id" name="exam_category_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $subject->exam_category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Nama Mata Pelajaran</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $subject->name }}" required>
        </div>
        <div class="mb-3">
            <label for="abbreviation" class="form-label">Singkatan (Opsional)</label>
            <input type="text" class="form-control" id="abbreviation" name="abbreviation" value="{{ $subject->abbreviation }}">
        </div>
        <div class="mb-3">
            <label for="priority" class="form-label">Prioritas Urutan</label>
            <input type="number" class="form-control" id="priority" name="priority" value="{{ $subject->priority ?? 999 }}" min="1">
            <small class="text-muted">Angka kecil = tampil lebih dulu (contoh: TWK=1, TIU=2, TKP=3)</small>
        </div>
        <div class="mb-3">
            <label for="passing_grade" class="form-label">Passing Grade (Angka, Opsional)</label>
            <input type="number" class="form-control" id="passing_grade" name="passing_grade" value="{{ $subject->passing_grade }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection