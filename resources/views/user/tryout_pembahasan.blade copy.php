<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembahasan: {{ $exam->title }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
  body {
    background-color: #f5f7fa;
    font-family: "Poppins", sans-serif;
  }

  /* ✅ Wrapper fleksibel dan sejajar */
  .exam-wrapper {
    display: flex;
    gap: 1.5rem;
    max-width: 1200px;
    margin: 0 auto; /* hapus margin atas agar sejajar */
    padding: 2rem 1rem; /* tambahkan padding seragam */
    align-items: flex-start; /* pastikan sejajar atas */
  }

  .exam-content {
    flex: 3;
  }

  /* ✅ Sidebar sticky sejajar soal pertama */
  .exam-sidebar {
    flex: 1;
    position: sticky;
    top: 2rem; /* sejajar dengan padding atas konten */
    align-self: flex-start;
    background: #ffffff;
    border-radius: 1rem;
    box-shadow: 0 0 10px rgba(0,0,0,0.08);
    padding: 1rem;
    max-height: 85vh;
    overflow-y: auto;
  }

  .card {
    border-radius: 1rem;
    border: none;
  }

  .option-correct {
    border: 2px solid var(--bs-success);
    background-color: #d1e7dd;
  }

  .option-wrong {
    border: 2px solid var(--bs-danger);
    background-color: #f8d7da;
  }

  .explanation-box {
    background-color: #f8f9fa;
    border-left: 4px solid var(--bs-info);
  }

  /* Tombol nomor soal di sidebar */
  .question-nav-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .question-nav-item {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background-color: #e9ecef;
    color: #333;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease-in-out;
  }

  .question-nav-item:hover {
    background-color: #0d6efd;
    color: #fff;
  }

  /* Scrollbar sidebar kecil */
  .exam-sidebar::-webkit-scrollbar {
    width: 6px;
  }
  .exam-sidebar::-webkit-scrollbar-thumb {
    background: #adb5bd;
    border-radius: 10px;
  }

  /* Responsif (HP/tablet) */
  @media (max-width: 768px) {
    .exam-wrapper {
      flex-direction: column;
      padding: 1rem;
    }
    .exam-sidebar {
      position: static;
      max-height: none;
      order: -1;
      margin-bottom: 1rem;
    }
  }
</style>

</head>
<body>

<div class="exam-wrapper">

  {{-- ======================== --}}
  {{-- == KONTEN SOAL (KIRI) == --}}
  {{-- ======================== --}}
  <div class="exam-content">

    {{-- Tombol Kembali --}}
    <a href="{{ route('user.tryout.show', $exam->id) }}" class="text-decoration-none text-muted mb-3 d-inline-block">
      <i class="bi bi-chevron-left"></i> Kembali ke Hasil
    </a>

    <h3 class="fw-bold mb-2">Pembahasan: {{ $exam->title }}</h3>
    <p class="text-muted mb-4">Nilai Anda: <span class="badge bg-primary fs-6">{{ $testResult->score }}</span></p>

    {{-- Loop Semua Soal --}}
    @foreach($allQuestions as $index => $question)
    <div id="soal-{{ $index + 1 }}" class="card shadow-sm mb-4">
      <div class="card-body p-4">

        {{-- Info Soal --}}
        <div class="d-flex align-items-center justify-content-between mb-3">
          <p class="mb-0 text-muted">Soal Nomor {{ $index + 1 }}</p>
          <span class="badge bg-secondary">{{ $question->category->name ?? 'Umum' }}</span>
        </div>

        {{-- Konten Soal --}}
        <div class="question-content mb-4">
          {!! $question->content !!}
          @if($question->image)
            <img src="{{ asset('storage/' . $question->image) }}" alt="Gambar Soal" class="img-fluid mt-3 rounded">
          @endif
        </div>

        {{-- Pilihan Jawaban --}}
        <div class="answer-options mb-4">
          @php
              $userAnswerId = $userAnswers[$question->id] ?? null;
              $correctOptionId = null;
              $maxScore = 0;
              foreach($question->options as $opt) {
                  if ($opt->score > $maxScore) {
                      $maxScore = $opt->score;
                      $correctOptionId = $opt->id;
                  }
              }
          @endphp

          @foreach($question->options as $option)
          @php
              $isUserAnswer = $option->id == $userAnswerId;
              $isCorrect = $option->id == $correctOptionId;
              $optionClass = '';
              if ($isUserAnswer && $isCorrect) $optionClass = 'option-correct';
              elseif ($isUserAnswer && !$isCorrect) $optionClass = 'option-wrong';
              elseif (!$isUserAnswer && $isCorrect) $optionClass = 'option-correct';
          @endphp
          <div class="card mb-2 {{ $optionClass }}">
            <div class="card-body p-3">
              <div class="d-flex align-items-baseline">
                <span class="fw-bold me-2">{{ chr(64 + $loop->iteration) }}.</span>
                <span>
                  {!! $option->content !!}
                  @if($option->image)
                    <img src="{{ asset('storage/' . $option->image) }}" alt="Gambar Opsi" class="img-fluid mt-2">
                  @endif
                </span>
                @if($isCorrect)
                  <span class="badge bg-success ms-auto">Skor: {{ $option->score }}</span>
                @endif
              </div>
            </div>
          </div>
          @endforeach
        </div>

        {{-- Pembahasan --}}
        @if($question->explanation)
          <div class="explanation-box p-3 rounded">
            <h6 class="fw-bold text-info mb-2"><i class="bi bi-info-circle-fill"></i> Pembahasan:</h6>
            {!! $question->explanation->content !!}
          </div>
        @else
          <p class="text-muted fst-italic">Pembahasan untuk soal ini belum tersedia.</p>
        @endif

      </div>
    </div>
    @endforeach

  </div>

  {{-- ========================== --}}
  {{-- == SIDEBAR STICKY (KANAN) == --}}
  {{-- ========================== --}}
  <div class="exam-sidebar">
    <h5 class="fw-bold mb-3 text-center">Daftar Soal</h5>
    <div class="question-nav-grid">
      @foreach($allQuestions as $index => $question)
        <a href="#soal-{{ $index + 1 }}" class="question-nav-item">{{ $index + 1 }}</a>
      @endforeach
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
