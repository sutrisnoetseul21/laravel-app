@extends('admin.layouts.admin')
@section('title', 'Tambah Mata Pelajaran')
@section('content')
<div class="container">
    <h2>Tambah Mata Pelajaran Baru</h2>
    <form action="{{ route('admin.subjects.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="exam_category_id" class="form-label">Kategori Ujian</label>
            <select class="form-select" id="exam_category_id" name="exam_category_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Nama Mata Pelajaran</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="abbreviation" class="form-label">Singkatan (Opsional)</label>
            <input type="text" class="form-control" id="abbreviation" name="abbreviation">
        </div>
        <div class="mb-3">
            <label for="priority" class="form-label">Prioritas Urutan</label>
            <input type="number" class="form-control" id="priority" name="priority" value="999" min="1">
            <small class="text-muted">Angka kecil = tampil lebih dulu (contoh: TWK=1, TIU=2, TKP=3)</small>
        </div>
        <div class="mb-3">
            <label for="passing_grade" class="form-label">Passing Grade (Angka, Opsional)</label>
            <input type="number" class="form-control" id="passing_grade" name="passing_grade">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection