{{-- File partial ini menampilkan rincian skor dalam card modern seperti di ranking --}}
<div class="bg-white rounded-xl shadow-lg border-2 border-gray-200 card-enhanced">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h4 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    {{ $title }}
                </h4>
                <p class="text-sm text-gray-500 mt-1">
                    Dikerjakan pada: {{ $attempt->created_at->format('d M Y, H:i') }}
                </p>
            </div>
            <div class="text-center">
                <p class="text-xs text-gray-500 uppercase font-semibold">Total</p>
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-2 rounded-lg font-bold text-3xl shadow-md">
                    {{ $attempt->score }}
                </div>
            </div>
        </div>

        @if($attempt->score_breakdown)
            <div class="grid gap-3 mt-6">
                @php 
                    $counter = 1;
                    $colors = ['blue', 'green', 'purple', 'pink', 'indigo', 'yellow'];
                @endphp
                @foreach($attempt->score_breakdown as $pelajaran => $skor)
                @php
                    $color = $colors[($counter - 1) % count($colors)];
                @endphp
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-lg border-2 border-gray-200 hover:border-{{ $color }}-300 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-{{ $color }}-100 text-{{ $color }}-600 flex items-center justify-center font-bold text-sm">
                            {{ $counter++ }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $pelajaran }}</p>
                            <p class="text-xs text-gray-500">Mata Pelajaran</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="bg-gradient-to-r from-{{ $color }}-500 to-{{ $color }}-600 text-white px-5 py-2 rounded-lg font-bold text-xl shadow-md">
                            {{ $skor['score'] ?? 0 }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-6 text-center mt-6">
                <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-gray-500">Data rincian skor tidak tersedia</p>
            </div>
        @endif
    </div>
</div>