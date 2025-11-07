{{-- Exam List Component --}}
<div class="space-y-4">
    @forelse($exams as $exam)
        <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl p-5 shadow-md border border-gray-200 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                    {{ $loop->iteration }}
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-gray-900 text-lg">{{ $exam->title }}</h3>
                    <div class="flex items-center gap-4 mt-1">
                        <p class="text-sm text-gray-600 flex items-center">
                            <svg class="w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            {{ $exam->questions_count ?? $exam->questions->count() }} Soal
                        </p>
                        <p class="text-sm text-gray-600 flex items-center">
                            <svg class="w-4 h-4 mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $exam->duration }} Menit
                        </p>
                    </div>
                </div>
            </div>
            
            {{-- Subject Breakdown --}}
            @php
                $subjectBreakdown = $exam->questions
                    ->filter(function($question) {
                        return $question->subject !== null;
                    })
                    ->groupBy('subject_id')
                    ->map(function($questions) {
                        return [
                            'subject' => $questions->first()->subject,
                            'count' => $questions->count()
                        ];
                    });
            @endphp
            
            @if($subjectBreakdown->isNotEmpty())
                <div class="space-y-2 mt-3 pl-1">
                    @foreach($subjectBreakdown as $data)
                        @php
                            $subject = $data['subject'];
                            $count = $data['count'];
                            
                            // Determine badge color based on subject
                            $badgeClass = 'bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 border-gray-300';
                            
                            $subjectName = $subject->name ?? '';
                            $subjectAbbr = $subject->abbreviation ?? '';
                            
                            if (stripos($subjectName, 'TIU') !== false || stripos($subjectAbbr, 'TIU') !== false) {
                                $badgeClass = 'bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 border-blue-300';
                            } elseif (stripos($subjectName, 'TWK') !== false || stripos($subjectAbbr, 'TWK') !== false) {
                                $badgeClass = 'bg-gradient-to-r from-green-100 to-green-200 text-green-800 border-green-300';
                            } elseif (stripos($subjectName, 'TKP') !== false || stripos($subjectAbbr, 'TKP') !== false) {
                                $badgeClass = 'bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800 border-yellow-300';
                            } elseif (stripos($subjectName, 'TEKNIS') !== false || stripos($subjectAbbr, 'TEKNIS') !== false) {
                                $badgeClass = 'bg-gradient-to-r from-purple-100 to-purple-200 text-purple-800 border-purple-300';
                            }
                        @endphp
                        <div class="flex items-center justify-between text-sm bg-white rounded-lg p-2 border border-gray-100">
                            <span class="inline-flex items-center px-3 py-1 rounded-full font-semibold border {{ $badgeClass }}">
                                {{ $subject->abbreviation ?? $subject->name }}
                            </span>
                            <span class="text-gray-700 font-medium">{{ $count }} soal</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-center">
            <svg class="w-12 h-12 text-yellow-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <p class="text-sm text-yellow-800 font-medium">Belum ada materi ujian yang ditambahkan ke paket ini.</p>
        </div>
    @endforelse
</div>
