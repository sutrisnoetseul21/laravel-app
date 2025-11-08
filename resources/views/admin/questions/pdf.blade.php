<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Lembar Soal - Bimbel Excellent</title>
    <style>
        @page {
            margin: 2cm 1.5cm;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 12px;
            border-bottom: 2px solid #000;
        }
        
        .header h1 {
            font-size: 18pt;
            font-weight: bold;
            margin: 0 0 8px 0;
            text-transform: uppercase;
        }
        
        .header h2 {
            font-size: 14pt;
            font-weight: bold;
            margin: 0 0 6px 0;
        }
        
        .header h3 {
            font-size: 12pt;
            font-weight: bold;
            margin: 0;
            color: #000;
        }
        
        .section-header {
            margin-top: 20px;
            margin-bottom: 12px;
            padding-bottom: 5px;
            border-bottom: 1px solid #000;
        }
        
        .section-header table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .section-header td {
            padding: 2px 0;
            font-size: 11pt;
        }
        
        .section-header .label {
            font-weight: bold;
            width: 130px;
        }
        
        .question-block {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        
        .question-number {
            font-weight: bold;
            font-size: 12pt;
            margin-bottom: 5px;
        }
        
        .question-text {
            margin-bottom: 10px;
            text-align: justify;
            margin-left: 0;
        }
        
        .question-image {
            text-align: center;
            margin: 10px 0;
        }
        
        .question-image img {
            max-width: 100%;
            max-height: 280px;
            border: 1px solid #000;
        }
        
        .options {
            margin-left: 0;
            margin-top: 8px;
        }
        
        .option-item {
            margin-bottom: 6px;
            page-break-inside: avoid;
        }
        
        .option-letter {
            font-weight: bold;
            display: inline-block;
            width: 35px;
        }
        
        .option-text {
            display: inline;
        }
        
        .option-image {
            margin-left: 35px;
            margin-top: 5px;
            text-align: center;
        }
        
        .option-image img {
            max-width: 80%;
            max-height: 180px;
            border: 1px solid #000;
        }
        
        .answer-key {
            margin-top: 12px;
            padding: 8px;
            border: 1px solid #000;
            page-break-inside: avoid;
        }
        
        .answer-key .label {
            font-weight: bold;
        }
        
        .explanation {
            margin-top: 10px;
            padding: 8px;
            border: 1px solid #000;
            page-break-inside: avoid;
        }
        
        .explanation .label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .explanation-text {
            text-align: justify;
        }
        
        .explanation-image {
            text-align: center;
            margin-top: 8px;
        }
        
        .explanation-image img {
            max-width: 100%;
            max-height: 230px;
            border: 1px solid #000;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 2px solid #000;
            text-align: center;
            page-break-inside: avoid;
        }
        
        .footer h3 {
            font-size: 14pt;
            font-weight: bold;
            margin: 0 0 8px 0;
            color: #000;
        }
        
        .footer p {
            margin: 4px 0;
            font-size: 10pt;
            color: #000;
        }
        
        .copyright {
            margin-top: 12px;
            padding: 10px;
            border: 2px solid #000;
            font-weight: bold;
            color: #000;
            text-align: center;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="header">
        <h1>LEMBAR SOAL</h1>
        <h2>
            @if(count($selectedSubjects) == 1)
                {{ $selectedSubjects[0] }}
            @elseif(count($selectedSubjects) == 2)
                {{ $selectedSubjects[0] }} dan {{ $selectedSubjects[1] }}
            @elseif(count($selectedSubjects) > 2)
                @foreach($selectedSubjects as $index => $subject)
                    @if($index == count($selectedSubjects) - 1)
                        dan {{ $subject }}
                    @elseif($index < count($selectedSubjects) - 1)
                        {{ $subject }}, 
                    @endif
                @endforeach
            @else
                Semua Mata Pelajaran
            @endif
        </h2>
        <h3>Bimbel Excellent</h3>
    </div>

    {{-- Content --}}
    @php
        $questionNumber = 1;
        $currentSubject = null;
        $currentTag = null;
    @endphp

    @foreach($questions as $question)
        {{-- Section Header (jika ada perubahan subject atau tag) --}}
        @if($currentSubject != $question->subject_id || $currentTag != $question->tag)
            @php
                $currentSubject = $question->subject_id;
                $currentTag = $question->tag;
            @endphp
            
            <div class="section-header">
                <table>
                    <tr>
                        <td class="label">Mata Pelajaran</td>
                        <td>: {{ $question->subject->name ?? 'Tidak ada' }}</td>
                    </tr>
                    <tr>
                        <td class="label">TAG Soal</td>
                        <td>: {{ $question->tag ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        @endif

        {{-- Question Block --}}
        <div class="question-block">
            <div class="question-number">{{ $questionNumber }}.</div>
            <div class="question-text">
                @if($question->content)
                    {!! nl2br(e($question->content)) !!}
                @else
                    <em style="color: #999;">[Teks soal tidak tersedia]</em>
                @endif
            </div>
            
            @if($question->image)
            <div class="question-image">
                @php
                    $imagePath = public_path('storage/' . $question->image);
                @endphp
                @if(file_exists($imagePath))
                    <img src="{{ $imagePath }}" alt="Gambar Soal">
                @endif
            </div>
            @endif
            
            {{-- Options --}}
            <div class="options">
                @if($question->options && $question->options->count() > 0)
                    @foreach($question->options as $index => $option)
                    <div class="option-item">
                        <span class="option-letter">{{ chr(65 + $index) }}.</span>
                        <span class="option-text">
                            @if($option->content)
                                {!! nl2br(e($option->content)) !!}
                            @else
                                <em style="color: #999;">[Teks opsi tidak tersedia]</em>
                            @endif
                        </span>
                        
                        @if($option->image)
                        <div class="option-image">
                            @php
                                $optionImagePath = public_path('storage/' . $option->image);
                            @endphp
                            @if(file_exists($optionImagePath))
                                <img src="{{ $optionImagePath }}" alt="Gambar Opsi {{ chr(65 + $index) }}">
                            @endif
                        </div>
                        @endif
                    </div>
                    @endforeach
                @else
                    <p style="color: #999; font-style: italic;">[Tidak ada pilihan jawaban]</p>
                @endif
            </div>
            
            {{-- Answer Key (if enabled) --}}
            @if($includeAnswers)
                @php
                    // Jawaban benar adalah yang scorenya paling tinggi
                    $correctOption = $question->options->sortByDesc('score')->first();
                    $correctIndex = $question->options->search(function($opt) use ($correctOption) {
                        return $opt->id === $correctOption->id;
                    });
                    $correctLetter = $correctIndex !== false ? chr(65 + $correctIndex) : '-';
                @endphp
                
                <div class="answer-key">
                    <span class="label">Jawaban:</span> <strong>{{ $correctLetter }}</strong>
                    @if($correctOption && $correctOption->score)
                        (Skor: {{ $correctOption->score }})
                    @endif
                </div>
                
                {{-- Explanation (if available) --}}
                @if($question->explanation && $question->explanation->content)
                <div class="explanation">
                    <div class="label">Pembahasan:</div>
                    <div class="explanation-text">
                        {!! nl2br(e($question->explanation->content)) !!}
                    </div>
                    
                    @if($question->explanation->image)
                    <div class="explanation-image">
                        @php
                            $explImagePath = public_path('storage/' . $question->explanation->image);
                        @endphp
                        @if(file_exists($explImagePath))
                            <img src="{{ $explImagePath }}" alt="Gambar Pembahasan">
                        @endif
                    </div>
                    @endif
                </div>
                @endif
            @endif
        </div>

        @php $questionNumber++; @endphp
    @endforeach

    {{-- Footer --}}
    <div class="footer">
        <h3>Bimbel Excellent</h3>
        <p>Lembaga Bimbingan Belajar Persiapan Tes CPNS & Kedinasan</p>
        <p>Website: www.bimbelexcellent.com | Email: info@bimbelexcellent.com</p>
        
        <div class="copyright">
            DOKUMEN INI ADALAH HAK CIPTA BIMBEL EXCELLENT<br>
            DILARANG KERAS MENYEBARKAN, MEMPERBANYAK, ATAU MENGGUNAKAN<br>
            UNTUK KEPENTINGAN KOMERSIAL TANPA IZIN TERTULIS
        </div>
    </div>
</body>
</html>
