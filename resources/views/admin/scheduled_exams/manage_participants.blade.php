@extends('admin.layouts.admin')
@section('title', 'Kelola Peserta: ' . $scheduledExam->title)

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Kelola Peserta: <span class="text-primary">{{ $scheduledExam->title }}</span></h2>
        <a href="{{ route('admin.scheduled-exams.index') }}" class="btn btn-secondary">
             Kembali ke Jadwal
        </a>
    </div>

    @include('admin.partials.alerts')

    <div class="row">
        {{-- Kolom Kiri: Tambah Peserta --}}
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0">Tambah Peserta Baru</h5>
                </div>
                <div class="card-body">
                    {{-- Form Pencarian User --}}
                    <form method="GET" action="{{ route('admin.scheduled-exams.participants', $scheduledExam->id) }}" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari Nama atau Email User..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit">Cari</button>
                        </div>
                    </form>

                    {{-- Hasil Pencarian --}}
                    @if(request()->filled('search'))
                        @if($users->isEmpty())
                            <p class="text-muted">User tidak ditemukan atau sudah menjadi peserta.</p>
                        @else
                            <ul class="list-group">
                                @foreach($users as $user)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span>{{ $user->name }} ({{ $user->email }})</span>
                                        {{-- Form Tambah Peserta --}}
                                        <form action="{{ route('admin.scheduled-exams.addParticipant', $scheduledExam->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                                            <button type="submit" class="btn btn-sm btn-success">Tambahkan</button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @else
                         <p class="text-muted small">Ketik nama atau email user di atas untuk mencari.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Daftar Peserta Terdaftar --}}
        <div class="col-md-7">
             <div class="card shadow-sm border-0">
                <div class="card-header">
                     <h5 class="mb-0">Peserta Terdaftar ({{ $participants->total() }})</h5>
                </div>
                <div class="card-body p-0"> {{-- Hapus padding body --}}
                    @if($participants->isEmpty())
                        <p class="p-3 text-muted">Belum ada peserta terdaftar.</p>
                    @else
                        <ul class="list-group list-group-flush"> {{-- Pakai list group flush --}}
                            @foreach($participants as $participant)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ $participant->name }} ({{ $participant->email }})</span>
                                     {{-- Form Hapus Peserta --}}
                                    <form action="{{ route('admin.scheduled-exams.removeParticipant', [$scheduledExam->id, $participant->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini dari peserta?')">Hapus</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                 </div>
                 @if($participants->hasPages())
                 <div class="card-footer">
                    {{ $participants->links() }} {{-- Tampilkan Paginasi --}}
                 </div>
                 @endif
            </div>
        </div>
    </div>
</div>
@endsection