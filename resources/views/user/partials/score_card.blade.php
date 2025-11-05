{{-- File partial ini menampilkan rincian skor dalam tabel Tailwind --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="p-6">
        <h4 class="text-lg font-semibold text-gray-800 mb-1">{{ $title }}</h4>
        <p class="text-sm text-gray-500 mb-4">
            Dikerjakan pada: {{ $attempt->created_at->format('d M Y, H:i') }}
        </p>

        <table class="w-full text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                    {{-- <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Benar</th> --}}
                    {{-- <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Salah</th> --}}
                    {{-- <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Passing Grade</th> --}}
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Nilai Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @php $counter = 1; @endphp
                @if($attempt->score_breakdown)
                    @foreach($attempt->score_breakdown as $pelajaran => $skor)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $counter++ }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $pelajaran }}</td>
                            {{-- (Kolom lain bisa ditambahkan jika datanya disimpan) --}}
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
            <tfoot class="bg-gray-100">
                <tr>
                    <td colspan="2" class="px-4 py-3 text-sm font-bold text-gray-800 uppercase">Total Nilai</td>
                    <td class="px-4 py-3 text-lg font-bold text-blue-600 text-right">{{ $attempt->score }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>