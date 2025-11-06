@extends('layouts.admin')
@section('title', 'Hasil Tes & Peringkat')

@push('styles')
<style>
    /* ... (Style badge Anda dari sebelumnya) ... */
    .status-badge { display: inline-flex; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 600; border-radius: 9999px; }
    .status-badge-completed { background-color: #D1FAE5; color: #065F46; }
    .status-badge-started { background-color: #FEF3C7; color: #92400E; }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Laporan Hasil Tes & Peringkat</h1>
        <p class="text-gray-600">Cari hasil tes serentak menggunakan <strong>Kode Unik Arsip</strong>.</p>
    </div>

    {{-- Form Pencarian --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <form action="{{ route('admin.test-results.index') }}" method="GET">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-grow">
                    <label for="search_code" class="block text-sm font-medium text-gray-700 mb-1">Masukkan Kode Unik Ujian</label>
                    <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500" 
                           id="search_code" name="search_code" 
                           value="{{ $searchCode ?? '' }}" placeholder="Contoh: TES-SKD-BATCH-1-2025" required>
                </div>
                <div class="flex-shrink-0 pt-0 sm:pt-6">
                    <button class="w-full sm:w-auto bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium" type="submit">
                        Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Notifikasi Error --}}
    @if (session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- =================================== --}}
    {{-- == TAMPILKAN HASIL JIKA DITEMUKAN == --}}
    {{-- =================================== --}}
    @if($scheduledExam)
        
        {{-- (REVISI) Header Hasil + Tombol Ekspor --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4 gap-3">
            <h3 class="text-lg font-semibold text-gray-900">
                Hasil untuk: <span class="text-blue-600">{{ $scheduledExam->title }}</span>
            </h3>
            <div class="flex space-x-2">
                {{-- Tombol Ekspor Excel (mengirimkan search_code) --}}
                <a href="{{ route('admin.test-results.export.excel', ['search_code' => $scheduledExam->unique_code]) }}" 
                   class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center space-x-2 text-sm font-medium">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                   <span>Ekspor Excel</span>
                </a>
                 {{-- Tombol Cetak PDF (mengirimkan search_code) --}}
                <a href="{{ route('admin.test-results.export.pdf', ['search_code' => $scheduledExam->unique_code]) }}"
                   class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center space-x-2 text-sm font-medium">
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                   <span>Cetak PDF</span>
                </a>
            </div>
        </div>

        {{-- Card Info Ujian --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            {{-- ... (Isi card info ujian sama seperti sebelumnya) ... --}}
            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-4 text-sm">
                <div> <span class="font-medium text-gray-500">Template Ujian</span> <p class="text-gray-900">{{ $scheduledExam->exam->title ?? 'N/A' }}</p> </div>
                <div> <span class="font-medium text-gray-500">Kode Unik Arsip</span> <p class="text-gray-900 font-mono">{{ $scheduledExam->unique_code }}</p> </div>
                <div> <span class="font-medium text-gray-500">Token Peserta</span> <p class="text-gray-900 font-mono font-bold">{{ $scheduledExam->token }}</p> </div>
            </div>
        </div>

        {{-- Tabel Hasil & Peringkat --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            {{-- Live Monitoring Notice --}}
            <div class="bg-blue-50 border-b border-blue-200 px-6 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-sm text-blue-800">
                        <svg class="w-5 h-5 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                            <circle cx="10" cy="10" r="8" opacity="0.4"/>
                            <circle cx="10" cy="10" r="4"/>
                        </svg>
                        <span class="font-semibold">Live Monitoring Aktif</span>
                        <span class="text-blue-600">- Otomatis refresh setiap 10 detik</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <button id="toggleAutoRefresh" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium transition-colors">
                            Pause Auto-Refresh
                        </button>
                        <button id="manualRefresh" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-xs font-medium transition-colors">
                            🔄 Refresh Sekarang
                        </button>
                        <span id="lastUpdate" class="text-xs text-blue-600"></span>
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto" id="resultsTable">
                <table class="w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Peringkat</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nama Peserta</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nilai</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aktivitas Terakhir</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Waktu Mulai</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Waktu Selesai</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($results as $index => $result)
                            <tr class="hover:bg-gray-50 text-sm" data-user-id="{{ $result->user_id }}">
                                <td class="px-6 py-4 font-bold text-gray-900">#{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-semibold text-xs">
                                            {{ strtoupper(substr($result->user->name ?? 'U', 0, 2)) }}
                                        </div>
                                        <span class="font-medium">{{ $result->user->name ?? 'User Dihapus' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="score-value text-lg font-bold text-green-600">{{ number_format($result->score, 0) }}</span>
                                    @if($result->status == 'ongoing')
                                        <span class="ml-2 text-xs text-yellow-600 animate-pulse">● LIVE</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($result->status == 'completed')
                                        <span class="status-badge status-badge-completed">✓ Selesai</span>
                                    @else
                                        <span class="status-badge status-badge-started">⏳ Mengerjakan</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $result->last_activity_at ? \Carbon\Carbon::parse($result->last_activity_at)->diffForHumans() : '-' }}
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $result->started_at ? \Carbon\Carbon::parse($result->started_at)->isoFormat('DD MMM, HH:mm') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $result->finished_at ? \Carbon\Carbon::parse($result->finished_at)->isoFormat('DD MMM, HH:mm') : 'Belum Selesai' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada peserta yang mengikuti ujian ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
    
</div>
@endsection

@push('scripts')
<script>
    let autoRefreshEnabled = true;
    let refreshInterval = null;
    const searchCode = '{{ $searchCode ?? '' }}';
    
    // Update timestamp
    function updateTimestamp() {
        const now = new Date();
        const timestampEl = document.getElementById('lastUpdate');
        if (timestampEl) {
            timestampEl.textContent = 'Update: ' + now.toLocaleTimeString('id-ID');
        }
    }
    
    // Fetch dan update data tanpa reload halaman
    async function fetchLiveData() {
        if (!searchCode) {
            console.log('No search code, skipping fetch');
            return;
        }
        
        console.log('Fetching live data for:', searchCode);
        
        try {
            const url = `{{ route('admin.test-results.index') }}?search_code=${encodeURIComponent(searchCode)}&ajax=1`;
            console.log('Fetching from:', url);
            
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });
            
            if (!response.ok) {
                console.error('Response not ok:', response.status);
                throw new Error('Network response was not ok');
            }
            
            const data = await response.json();
            console.log('Received data:', data);
            
            updateTable(data.results);
            updateTimestamp();
            
        } catch (error) {
            console.error('Error fetching live data:', error);
        }
    }
    
    // Update tabel dengan data baru
    function updateTable(results) {
        const tbody = document.querySelector('#resultsTable tbody');
        if (!tbody) {
            console.error('Table tbody not found');
            return;
        }
        
        if (!results || results.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada peserta yang mengikuti ujian ini.</td></tr>';
            return;
        }
        
        console.log('Updating table with', results.length, 'results');
        
        let html = '';
        results.forEach((result, index) => {
            const oldRow = tbody.querySelector(`tr[data-user-id="${result.user_id}"]`);
            let oldScore = 0;
            let scoreChanged = false;
            
            if (oldRow) {
                const scoreEl = oldRow.querySelector('.score-value');
                if (scoreEl) {
                    oldScore = parseFloat(scoreEl.textContent.replace(/[.,]/g, ''));
                }
            }
            
            const newScore = parseFloat(result.score);
            scoreChanged = oldScore !== newScore && oldScore !== 0;
            
            html += `
                <tr class="hover:bg-gray-50 text-sm transition-colors ${scoreChanged ? 'bg-green-100' : ''}" data-user-id="${result.user_id}">
                    <td class="px-6 py-4 font-bold text-gray-900">#${index + 1}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-semibold text-xs">
                                ${result.user_initials}
                            </div>
                            <span class="font-medium">${result.user_name}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="score-value text-lg font-bold text-green-600 ${scoreChanged ? 'animate-pulse' : ''}">${result.score_formatted}</span>
                        ${result.status === 'ongoing' ? '<span class="ml-2 text-xs text-yellow-600 animate-pulse">● LIVE</span>' : ''}
                    </td>
                    <td class="px-6 py-4">
                        ${result.status === 'completed' 
                            ? '<span class="status-badge status-badge-completed">✓ Selesai</span>'
                            : '<span class="status-badge status-badge-started">⏳ Mengerjakan</span>'}
                    </td>
                    <td class="px-6 py-4 text-gray-600">${result.last_activity_human || '-'}</td>
                    <td class="px-6 py-4 text-gray-600">${result.started_at_formatted || '-'}</td>
                    <td class="px-6 py-4 text-gray-600">${result.finished_at_formatted || 'Belum Selesai'}</td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
        
        // Highlight yang berubah
        if (tbody.querySelectorAll('tr.bg-green-100').length > 0) {
            console.log('Score changes detected!');
            setTimeout(() => {
                tbody.querySelectorAll('tr.bg-green-100').forEach(row => {
                    row.classList.remove('bg-green-100');
                });
            }, 3000);
        }
    }
    
    // Start auto-refresh
    function startAutoRefresh() {
        console.log('Starting auto-refresh');
        if (refreshInterval) clearInterval(refreshInterval);
        refreshInterval = setInterval(fetchLiveData, 10000); // 10 detik
    }
    
    // Stop auto-refresh
    function stopAutoRefresh() {
        console.log('Stopping auto-refresh');
        if (refreshInterval) {
            clearInterval(refreshInterval);
            refreshInterval = null;
        }
    }
    
    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM Ready, search code:', searchCode);
        
        // Toggle auto-refresh button
        const toggleBtn = document.getElementById('toggleAutoRefresh');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                autoRefreshEnabled = !autoRefreshEnabled;
                console.log('Auto-refresh toggled:', autoRefreshEnabled);
                
                this.textContent = autoRefreshEnabled ? 'Pause Auto-Refresh' : 'Resume Auto-Refresh';
                
                if (autoRefreshEnabled) {
                    this.classList.remove('bg-gray-600');
                    this.classList.add('bg-blue-600', 'hover:bg-blue-700');
                    startAutoRefresh();
                } else {
                    this.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                    this.classList.add('bg-gray-600', 'hover:bg-gray-700');
                    stopAutoRefresh();
                }
            });
        }
        
        // Manual refresh button
        const manualBtn = document.getElementById('manualRefresh');
        if (manualBtn) {
            manualBtn.addEventListener('click', function() {
                console.log('Manual refresh triggered');
                this.textContent = '🔄 Refreshing...';
                this.disabled = true;
                
                fetchLiveData().finally(() => {
                    setTimeout(() => {
                        this.textContent = '🔄 Refresh Sekarang';
                        this.disabled = false;
                    }, 1000);
                });
            });
        }
        
        // Initialize
        if (searchCode) {
            updateTimestamp();
            startAutoRefresh();
            console.log('Auto-refresh initialized');
        } else {
            console.log('No search code, auto-refresh not started');
        }
    });
</script>
@endpush