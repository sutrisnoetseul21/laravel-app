<x-app-layout>

    @include('partials.home.header')

    @push('styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { box-sizing: border-box; font-family: 'Inter', sans-serif; }
    </style>
    @endpush

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="container mx-auto px-6">
            
            <a href="{{ route('user.tryout.show', $exam->id) }}" class="inline-flex items-center text-sm text-gray-600 hover:text-blue-600 mb-4 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Hasil
            </a>

            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="p-6 md:p-8">

                        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">{{ $exam->title }}</h2>
                                <p class="text-gray-600">Detail Perolehan (Pengerjaan Pertama)</p>
                            </div>
                            <div class="text-left md:text-right mt-3 md:mt-0">
                                <small class="text-gray-500 d-block">Total Nilai</small>
                                <span class="text-5xl font-bold text-blue-600">{{ $currentUserFirstAttempt->score }}</span>
                            </div>
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex justify-between items-center text-blue-800">
                            <span>Ranking Anda (berdasarkan pengerjaan pertama):</span>
                            <span class="font-bold text-lg">{{ $currentUserRank }} / {{ $totalParticipants }} Peserta</span>
                        </div>

                        <h4 class="text-xl font-bold text-gray-800 mt-6 mb-3">Rincian Nilai Akhir</h4>
                        
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Nilai Akhir</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @php $counter = 1; @endphp
                                    @if($currentUserFirstAttempt->score_breakdown)
                                        @foreach($currentUserFirstAttempt->score_breakdown as $pelajaran => $skor)
                                            <tr>
                                                <td class="px-4 py-3 text-sm text-gray-700">{{ $counter++ }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-700">{{ $pelajaran }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-800 font-bold text-right">{{ $skor['score'] ?? 0 }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                                Data rincian skor tidak tersedia.
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.home.footer')

</x-app-layout>