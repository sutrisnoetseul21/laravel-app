@extends('admin.layouts.admin')
@section('title', 'Edit Grup')
@section('content')
<div class="container">
    <h2>Edit Grup: {{ $group->name }}</h2>
    <form action="{{ route('admin.groups.update', $group->id) }}" method="POST">
        @csrf
        @method('PUT')
         <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Grup <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $group->name) }}" required>
                     @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi (Opsional)</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3">{{ old('description', $group->description) }}</textarea>
                     @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary">Update Grup</button>
                <a href="{{ route('admin.groups.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection