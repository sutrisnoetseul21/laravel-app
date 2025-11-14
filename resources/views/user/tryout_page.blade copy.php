<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  {{-- (DINAMIS) Mengambil judul dari Exam --}}
  <title>{{ $exam->title }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}"> {{-- (BARU) Untuk AJAX --}}
  <style>
    /* ... (Semua CSS dari HTML Anda tetap di sini) ... */
    body {
        box-sizing: border-box;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100%;
    }
    .glass-effect {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .option.selected {
        border-color: #10b981;
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    }
    .palette-btn {
  position: relative; /* Tambahan penting */
  display: flex;
  align-items: center;
  justify-content: center;
}

    .palette-btn.answered {
        background-color: #d1fae5; border-color: #6ee7b7; color: #065f46;
    }
    .palette-btn.flagged {
        background-color: #fef3c7; border-color: #fcd34d; color: #92400e;
    }
    .palette-btn.current {
        background-color: #dbeafe; border-color: #93c5fd; color: #1e40af;
        transform: scale(1.1);
    }
    .palette-btn.unanswered {
        background-color: #e5e7eb; border-color: #d1d5db; color: #4b5563;
    }
    .palette-answer {
        font-size: 0.6rem; 
        position: absolute; 
        top: 2px; 
        right: 3px;
        font-weight: bold;
    }
    /* ... sisa CSS ... */
  </style>
</head>
<body class="font-sans text-gray-800">
  <div class="max-w-7xl mx-auto p-6">
    <header class="glass-effect rounded-2xl shadow-xl p-6 mb-6 floating-card">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
             <i class="bi bi-file-text-fill text-white text-3xl"></i> {{-- Ganti Ikon --}}
          </div>
          <div>
            {{-- (DINAMIS) Judul Ujian --}}
            <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
              {{ $exam->title }}
            </h1>
            <p class="text-gray-600 mt-1">{{ $exam->duration }} Menit Pengerjaan</p>
          </div>
        </div>
        
        <div class="flex items-center gap-4">
          <div class="glass-effect rounded-xl px-6 py-4 text-center shadow-lg">
            <div class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Sisa Waktu</div>
            {{-- (DINAMIS) Timer --}}
            <div id="timer" class="text-2xl font-bold text-red-600 timer-glow">--:--:--</div>
          </div>
          {{-- (DINAMIS) Tombol Selesai --}}
          <form id="finishForm" action="{{ route('tryout.finish', $testResult->id) }}" method="POST" onsubmit="return confirmFinish()">
            @csrf
            <button id="finishBtn" type="submit" class="btn-danger text-white px-6 py-3 rounded-xl font-semibold shadow-lg">
              🏁 Selesai
            </button>
          </form>
        </div>
      </div>
    </header>

    <main class="grid grid-cols-12 gap-6">
      <section class="col-span-8">
        <div class="glass-effect rounded-2xl shadow-xl p-8 question-card">
          <div class="flex items-start justify-between mb-6">
            <div>
              <div class="inline-flex items-center gap-2 bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                📝 Soal <span id="qNo">...</span> dari <span>{{ $totalQuestions }}</span>
              </div>
              {{-- (DINAMIS) Teks Soal --}}
              <div id="qText" class="mt-4 text-xl font-medium leading-relaxed text-gray-800">
                Memuat soal...
              </div>
            </div>
            <div class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-semibold">
              {{-- (DINAMIS) Kategori Soal --}}
              Materi: <span id="qSubject">...</span>
            </div>
          </div>

          {{-- (DINAMIS) Pilihan Jawaban --}}
          <div id="options" class="space-y-3"></div>

          {{-- (DINAMIS) Tombol Ragu-ragu --}}
          <div class="flex items-center gap-3 mt-6 p-4 bg-gray-50 rounded-xl">
            <label class="flex items-center gap-3 text-sm font-medium cursor-pointer">
              <input type="checkbox" id="flagRagu" class="w-5 h-5 text-amber-500 rounded focus:ring-amber-500" />
              <span class="text-amber-700">🤔 Tandai sebagai ragu-ragu</span>
            </label>
          </div>
        </div>

        <div class="flex items-center gap-4 mt-6">
          <button id="prevBtn" class="px-6 py-3 rounded-xl border-2 border-gray-300 hover:border-gray-400 font-semibold transition-all duration-300 hover:shadow-lg">
            ← Sebelumnya
          </button>
          {{-- (DIHAPUS) Tombol 'Simpan' dan 'Lewati' dihapus agar lebih simpel --}}
          <button id="nextBtn" class="btn-primary text-white px-6 py-3 rounded-xl font-semibold shadow-lg ml-auto">
            Simpan & Lanjut →
          </button>
        </div>
      </section>

      <aside class="col-span-4 space-y-6">
        {{-- Petunjuk (Bisa disembunyikan) --}}
        <div class="glass-effect rounded-2xl shadow-xl p-6">
          <button id="togglePetunjuk" class="w-full text-left font-bold text-gray-700 flex justify-between items-center text-lg">
            💡 Petunjuk Singkat
            <span id="arrowPetunjuk" class="text-2xl transition-transform duration-300">▼</span>
          </button>
          <div id="petunjukContent" class="mt-4 text-sm text-gray-700 space-y-3" style="display: none;"> {{-- Awalnya disembunyikan --}}
            {{-- ... (Isi petunjuk tetap sama) ... --}}
          </div>
        </div>

        <div class="glass-effect rounded-2xl shadow-xl p-6">
          <div class="flex justify-between items-center mb-4">
            <div class="text-lg font-bold text-gray-700">🎯 Palet Soal</div>
            <div id="answeredCount" class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
              0/{{ $totalQuestions }} selesai
            </div>
          </div>
          {{-- (DINAMIS) Palet Soal --}}
          <div id="palette" class="grid grid-cols-5 gap-3"></div>
          
          <div class="mt-6 space-y-2 text-xs">
             <div class="flex items-center gap-2">
                <div class="w-4 h-4 rounded border-2 unanswered"></div> <span>Belum dijawab</span>
             </div>
             <div class="flex items-center gap-2">
                <div class="w-4 h-4 rounded border-2 answered"></div> <span>Sudah dijawab</span>
             </div>
             <div class="flex items-center gap-2">
                <div class="w-4 h-4 rounded border-2 flagged"></div> <span>Ragu-ragu</span>
             </div>
             <div class="flex items-center gap-2">
                <div class="w-4 h-4 rounded border-2 current"></div> <span>Soal aktif</span>
             </div>
          </div>
        </div>
      </aside>
    </main>
  </div>

  <script>
    // --- (BARU) DATA DARI LARAVEL ---
    const questions = @json($questionsForJs);
    const totalQuestions = {{ $totalQuestions }};
    const saveUrl = "{{ route('tryout.save.ajax', $testResult->id) }}";
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // (DINAMIS) Waktu Selesai
    const endTime = new Date('{{ $endTime->toIso8601String() }}');
    let timeLeft = Math.floor((endTime.getTime() - new Date().getTime()) / 1000);
    
    // (DINAMIS) Jawaban Tersimpan
    let savedAnswers = @json($savedAnswers);
    let currentAnswers = {};
    let flaggedQuestions = new Set();

    // Inisialisasi jawaban dari server
    Object.keys(savedAnswers).forEach(qId => {
        currentAnswers[qId] = savedAnswers[qId].answer_id;
        if (savedAnswers[qId].is_flagged) {
            flaggedQuestions.add(parseInt(qId));
        }
    });
    // --- AKHIR DATA LARAVEL ---

    let currentQuestionIndex = 0;

    // Inisialisasi
    document.addEventListener('DOMContentLoaded', function() {
      initializeQuiz();
      startTimer();
      setupEventListeners();
    });

    function initializeQuiz() {
      createPalette();
      displayQuestion();
      updateAnsweredCount();
    }

    function createPalette() {
      const palette = document.getElementById('palette');
      palette.innerHTML = '';
      
      for (let i = 0; i < totalQuestions; i++) {
        const btn = document.createElement('button');
        btn.className = 'palette-btn w-12 h-12 rounded-lg font-semibold text-sm transition-all duration-300';
        btn.textContent = i + 1;
        btn.onclick = () => goToQuestion(i);
        palette.appendChild(btn);
      }
      updatePalette();
    }

    function updatePalette() {
      const buttons = document.querySelectorAll('.palette-btn');
      buttons.forEach((btn, index) => {
        const questionId = questions[index].id;
        btn.className = 'palette-btn w-12 h-12 rounded-lg font-semibold text-sm transition-all duration-300';
        
        // Hapus child 'span' jika ada
        const oldSpan = btn.querySelector('.palette-answer');
        if (oldSpan) btn.removeChild(oldSpan);

        if (index === currentQuestionIndex) {
          btn.classList.add('current');
        } else if (flaggedQuestions.has(questionId)) {
          btn.classList.add('flagged');
        } else if (currentAnswers[questionId] !== undefined && currentAnswers[questionId] !== null) {
          btn.classList.add('answered');
        } else {
          btn.classList.add('unanswered');
        }
        
        // Tampilkan jawaban
        if (currentAnswers[questionId] !== undefined && currentAnswers[questionId] !== null) {
            const answerSpan = document.createElement('span');
            answerSpan.className = 'palette-answer text-gray-700';
            // Cari index jawaban
            const optionIndex = questions[index].options.findIndex(opt => opt.id == currentAnswers[questionId]);
            if (optionIndex !== -1) {
                answerSpan.textContent = String.fromCharCode(65 + optionIndex);
                btn.appendChild(answerSpan);
            }
        }
      });
    }

    function displayQuestion() {
      const question = questions[currentQuestionIndex];
      const questionId = question.id;
      
      document.getElementById('qNo').textContent = currentQuestionIndex + 1;
      document.getElementById('qText').innerHTML = question.text; // Pakai innerHTML untuk render
      document.getElementById('qSubject').textContent = question.subject;
      
      // (Opsional) Tampilkan gambar jika ada
      if (question.image) {
          document.getElementById('qText').innerHTML += `<img src="${question.image}" class="mt-4 rounded-lg shadow-md" alt="Gambar Soal">`;
      }

      const optionsContainer = document.getElementById('options');
      optionsContainer.innerHTML = '';
      
      question.options.forEach((option, index) => {
        const optionDiv = document.createElement('div');
        optionDiv.className = 'option p-4 rounded-xl cursor-pointer bg-white shadow-md hover:shadow-lg';
        
        const isSelected = currentAnswers[questionId] == option.id;
        if (isSelected) {
          optionDiv.classList.add('selected');
        }
        
        optionDiv.innerHTML = `
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center font-bold text-sm ${isSelected ? 'bg-green-500 text-white border-green-500' : 'border-gray-300 text-gray-600'}">
              ${String.fromCharCode(65 + index)}
            </div>
            <span class="text-gray-800">${option.text}</span>
          </div>
        `;
        
        optionDiv.onclick = () => selectOption(questionId, option.id);
        optionsContainer.appendChild(optionDiv);
      });
      
      document.getElementById('flagRagu').checked = flaggedQuestions.has(questionId);
      document.getElementById('prevBtn').disabled = currentQuestionIndex === 0;
      document.getElementById('nextBtn').textContent = currentQuestionIndex === totalQuestions - 1 ? 'Simpan' : 'Simpan & Lanjut →';
    }

    function selectOption(questionId, optionId) {
      currentAnswers[questionId] = optionId;
      displayQuestion();
      updatePalette();
    }

    function goToQuestion(index) {
      currentQuestionIndex = index;
      displayQuestion();
      updatePalette();
    }

    // (BARU) Fungsi untuk save via AJAX
    async function saveAnswer(goToNext = false) {
        const questionId = questions[currentQuestionIndex].id;
        const answerId = currentAnswers[questionId] || null;
        const isFlagged = document.getElementById('flagRagu').checked;

        if (isFlagged) {
            flaggedQuestions.add(questionId);
        } else {
            flaggedQuestions.delete(questionId);
        }
        
        // Kirim ke server
        try {
            await fetch(saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    question_id: questionId,
                    answer_id: answerId,
                    is_flagged: isFlagged
                })
            });
        } catch (error) {
            console.error('Gagal menyimpan jawaban:', error);
            alert('Gagal menyimpan jawaban, cek koneksi Anda.');
        }

        updatePalette();
        updateAnsweredCount();
        
        if (goToNext && currentQuestionIndex < totalQuestions - 1) {
            currentQuestionIndex++;
            displayQuestion();
        }
    }

    function updateAnsweredCount() {
      const answered = Object.values(currentAnswers).filter(ans => ans !== null).length;
      document.getElementById('answeredCount').textContent = `${answered}/${totalQuestions} selesai`;
    }

    function startTimer() {
      const timerElement = document.getElementById('timer');
      
      const updateTimer = () => {
        if (timeLeft <= 0) {
          timerElement.textContent = "00:00:00";
          finishQuiz(true); // Paksa selesai
          return;
        }
        
        const hours = Math.floor(timeLeft / 3600);
        const minutes = Math.floor((timeLeft % 3600) / 60);
        const seconds = timeLeft % 60;
        
        timerElement.textContent = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        if (timeLeft <= 300) {
          timerElement.classList.add('text-red-600', 'timer-glow');
        }
        
        timeLeft--;
      };
      
      updateTimer();
      setInterval(updateTimer, 1000);
    }

    function setupEventListeners() {
      document.getElementById('prevBtn').onclick = () => {
        if (currentQuestionIndex > 0) {
          currentQuestionIndex--;
          displayQuestion();
          updatePalette();
        }
      };
      
      document.getElementById('nextBtn').onclick = () => saveAnswer(true);
      
      document.getElementById('flagRagu').onchange = () => saveAnswer(false);
      
      // Toggle petunjuk
      document.getElementById('togglePetunjuk').onclick = () => {
        const content = document.getElementById('petunjukContent');
        const arrow = document.getElementById('arrowPetunjuk');
        
        if (content.style.display === 'none') {
          content.style.display = 'block';
          arrow.style.transform = 'rotate(0deg)';
        } else {
          content.style.display = 'none';
          arrow.style.transform = 'rotate(-90deg)';
        }
      };
    }
    
    function confirmFinish() {
        const answered = Object.values(currentAnswers).filter(ans => ans !== null).length;
        return confirm(`Anda telah menjawab ${answered} dari ${totalQuestions} soal.\n\nApakah Anda yakin ingin mengakhiri ujian?`);
    }

    function finishQuiz(isTimeout = false) {
        if (isTimeout) {
            alert("Waktu Habis! Ujian akan diakhiri secara otomatis.");
            document.getElementById('finishForm').submit();
        } else {
            if (confirmFinish()) {
                document.getElementById('finishForm').submit();
            }
        }
    }
  </script>
</body>
</html>