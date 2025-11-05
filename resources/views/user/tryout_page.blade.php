<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{{ $exam->title }}</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/tampilan-soal.css') }}">
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    .question-number {
      transition: all 0.3s ease;
      position: relative;
    }
    .question-number:hover {
      transform: scale(1.05);
    }
    .palette-answer {
      position: absolute;
      top: -6px;
      right: -6px;
      background: #3b82f6;
      color: white;
      font-size: 0.65rem;
      font-weight: 700;
      width: 16px;
      height: 16px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid white;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .question-answered {
      background: #10b981;
      color: white;
    }
    .question-current {
      background: #3b82f6;
      color: white;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
    }
    .question-flagged {
      background: #f59e0b;
      color: white;
    }
    .question-unanswered {
      background: #e5e7eb;
      color: #374151;
    }
    .subject-filter.active {
      background: #3b82f6;
      color: white;
    }
  </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

  <!-- Header Ujian (Style Versi 10) -->
  <header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4">
      <div class="flex items-center justify-between">
        <!-- Logo dan Info Ujian -->
        <div class="flex items-center space-x-6">
          <div class="flex items-center space-x-3">
            <img src="{{ asset('images/logo-excellent1.png') }}" alt="Logo Bimbel Excellent" class="w-10 h-10 rounded-lg">
            <span class="text-xl font-bold text-gray-800">Bimbel Excellent</span>
          </div>
          
          <div class="border-l border-gray-300 pl-6">
            <h1 class="text-lg font-bold text-gray-800">{{ $exam->title }}</h1>
            <div class="flex items-center space-x-4 text-sm text-gray-600">
              <span>⏱️ Total Waktu: {{ $exam->duration }} menit</span>
              <span>📝 Jumlah Soal: {{ $totalQuestions }}</span>
            </div>
          </div>
        </div>

        <!-- Timer dan Tombol Selesai -->
        <div class="flex items-center space-x-4">
          <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-2">
            <div class="text-sm text-blue-600 font-medium">Sisa Waktu</div>
            <div id="timer" class="text-xl font-bold text-blue-800">--:--:--</div>
          </div>
          <form id="finishForm" action="{{ route('tryout.finish', $testResult->id) }}" method="POST">
            @csrf
            <button id="finishBtn" type="button" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors font-semibold">
              Selesai
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <div class="container mx-auto px-6 py-6">
    <div class="grid lg:grid-cols-4 gap-6">
      <!-- Soal Area -->
      <section class="lg:col-span-3">
        <div class="bg-white rounded-xl shadow-sm">
          <!-- Question Header -->
          <div class="border-b border-gray-200 p-6">
            <div class="flex items-center justify-between">
              <div class="flex items-center space-x-4">
                <div class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                  Soal <span id="qNo">...</span> dari <span>{{ $totalQuestions }}</span>
                </div>
                <div class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                  <span id="qSubject">...</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Question Content -->
          <div class="p-6">
            <div id="qText" class="question-text text-lg font-semibold text-gray-800 mb-6">Memuat soal...</div>
            <div id="options" class="options-list space-y-3"></div>
          </div>

          <!-- Navigation Controls -->
          <div class="border-t border-gray-200 p-6">
            <div class="flex items-center justify-between">
              <button id="prevBtn" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition-colors font-semibold" disabled>
                ← Sebelumnya
              </button>
              
              <label class="flex items-center space-x-2 cursor-pointer">
                <input type="checkbox" id="flagRagu" class="text-yellow-600 focus:ring-yellow-500 rounded">
                <span class="text-sm font-medium text-gray-700">Ragu-ragu</span>
              </label>
              
              <button id="nextBtn" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                Simpan & Lanjutkan →
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- Sidebar (Style Versi 10) -->
      <aside class="lg:col-span-1">
        <!-- Petunjuk -->
        <div class="bg-white rounded-xl shadow-sm mb-6">
          <div class="p-4">
            <button id="togglePetunjuk" class="w-full flex items-center justify-between text-left">
              <h3 class="font-semibold text-gray-800">💡 Petunjuk Singkat</h3>
              <svg id="arrowPetunjuk" class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            
            <div id="petunjukContent" class="mt-4 text-sm text-gray-600 space-y-2 hidden">
              <p>• Pilih salah satu jawaban yang paling tepat</p>
              <p>• Klik "Ragu-ragu" jika tidak yakin dengan jawaban</p>
              <p>• Gunakan navigasi soal untuk berpindah</p>
              <p>• Huruf di pojok kanan atas nomor menunjukkan jawaban Anda</p>
              <p>• Pastikan semua soal terjawab sebelum selesai</p>
            </div>
          </div>
        </div>

        <!-- Question Navigation -->
        <div class="bg-white rounded-xl shadow-sm">
          <div class="p-4">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-gray-800">Daftar Soal</h3>
              <span class="text-sm font-semibold text-green-600"><span id="answeredCount">0</span>/{{ $totalQuestions }} selesai</span>
            </div>
            
            <!-- Subject Tabs -->
            <div class="mb-4">
              <div id="subjectFilters" class="flex flex-wrap gap-1 text-xs">
                <!-- Will be generated dynamically from questions data -->
              </div>
            </div>

            <!-- Question Numbers Grid -->
            <div id="palette" class="grid grid-cols-5 gap-2"></div>
          </div>
        </div>
      </aside>
    </div>
  </div>

<script>
  // Data dari Laravel
  const questions = @json($questionsForJs);
  const totalQuestions = {{ $totalQuestions }};
  const saveUrl = "{{ route('tryout.save.ajax', $testResult->id) }}";
  const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const endTime = new Date('{{ $endTime->toIso8601String() }}');
  let timeLeft = Math.floor((endTime.getTime() - new Date().getTime()) / 1000);

  let savedAnswers = @json($savedAnswers);
  let currentAnswers = {};
  let flaggedQuestions = new Set();

  Object.keys(savedAnswers).forEach(qId => {
    currentAnswers[qId] = savedAnswers[qId].answer_id;
    if (savedAnswers[qId].is_flagged) {
      flaggedQuestions.add(parseInt(qId));
    }
  });

  let currentQuestionIndex = 0;
  let currentFilter = 'all';

  document.addEventListener('DOMContentLoaded', function() {
    initializeQuiz();
    startTimer();
    setupEventListeners();
  });

  function initializeQuiz() {
    createSubjectFilters();
    createPalette();
    displayQuestion();
    updateAnsweredCount();
  }

  function createSubjectFilters() {
    // Get unique subjects from questions
    const subjects = [...new Set(questions.map(q => q.subject).filter(Boolean))];
    
    const filtersContainer = document.getElementById('subjectFilters');
    filtersContainer.innerHTML = '';
    
    // Add "Semua" button
    const allBtn = document.createElement('button');
    allBtn.className = 'subject-filter active bg-blue-600 text-white px-2 py-1 rounded transition-colors';
    allBtn.textContent = 'Semua';
    allBtn.onclick = () => filterBySubject('all', allBtn);
    filtersContainer.appendChild(allBtn);
    
    // Add button for each unique subject
    subjects.forEach(subject => {
      const btn = document.createElement('button');
      btn.className = 'subject-filter bg-gray-200 text-gray-700 px-2 py-1 rounded hover:bg-gray-300 transition-colors';
      // Shorten subject name if too long (e.g., "Tes Karakteristik Pribadi" -> "TKP")
      const shortName = getSubjectShortName(subject);
      btn.textContent = shortName;
      btn.title = subject; // Full name on hover
      btn.onclick = () => filterBySubject(subject, btn);
      filtersContainer.appendChild(btn);
    });
  }

  function getSubjectShortName(subject) {
    // skrip menyingkat subjek jika tidak disingkat maka langsng ke return terahir sisanya dikasih tanda komentar
    const words = subject.split(' ');
    if (words.length >= 2) {
      return words.map(w => w.charAt(0).toUpperCase()).join('');
    }
    return subject.length > 10 ? subject.substring(0, 10) + '...' : subject;
  }

  function createPalette() {
    const palette = document.getElementById('palette');
    palette.innerHTML = '';
    for (let i = 0; i < totalQuestions; i++) {
      const btn = document.createElement('button');
      btn.className = 'question-number w-10 h-10 rounded text-sm font-semibold question-unanswered';
      btn.dataset.index = i;
      btn.dataset.subject = questions[i].subject || '';
      btn.innerText = i + 1;
      btn.onclick = () => {
        saveAnswer(false);
        goToQuestion(i);
      };
      palette.appendChild(btn);
    }
    updatePalette();
  }

  function updatePalette() {
    const buttons = document.querySelectorAll('.question-number');
    buttons.forEach((btn, index) => {
      const questionId = questions[index].id;
      btn.className = 'question-number w-10 h-10 rounded text-sm font-semibold';
      
      // Status styling
      if (index === currentQuestionIndex) {
        btn.classList.add('question-current');
      } else if (flaggedQuestions.has(questionId)) {
        btn.classList.add('question-flagged');
      } else if (currentAnswers[questionId] !== undefined && currentAnswers[questionId] !== null) {
        btn.classList.add('question-answered');
      } else {
        btn.classList.add('question-unanswered');
      }

      // Remove old answer badge
      const old = btn.querySelector('.palette-answer');
      if (old) old.remove();

      // Add answer badge (huruf jawaban)
      if (currentAnswers[questionId] !== undefined && currentAnswers[questionId] !== null) {
        const optionIndex = questions[index].options.findIndex(opt => opt.id == currentAnswers[questionId]);
        if (optionIndex !== -1) {
          const answerSpan = document.createElement('span');
          answerSpan.className = 'palette-answer';
          answerSpan.textContent = String.fromCharCode(65 + optionIndex);
          btn.appendChild(answerSpan);
        }
      }

      // Filter display
      const subject = btn.dataset.subject;
      if (currentFilter === 'all' || subject === currentFilter) {
        btn.style.display = 'block';
      } else {
        btn.style.display = 'none';
      }
    });
  }

  function displayQuestion() {
    const question = questions[currentQuestionIndex];
    const questionId = question.id;

    document.getElementById('qNo').textContent = currentQuestionIndex + 1;
    document.getElementById('qSubject').textContent = question.subject || '';

    // Display question text and image
    const qText = document.getElementById('qText');
    qText.innerHTML = question.text;
    if (question.image) {
      qText.innerHTML += `<img src="${question.image}" alt="Gambar Soal" class="mt-4 rounded-lg border border-gray-200 max-w-full h-auto">`;
    }

    // Display options
    const optionsContainer = document.getElementById('options');
    optionsContainer.innerHTML = '';

    question.options.forEach((option, index) => {
      const label = document.createElement('label');
      label.className = 'flex items-start space-x-3 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors';
      
      const isSelected = currentAnswers[questionId] == option.id;
      if (isSelected) {
        label.classList.add('bg-blue-50', 'border-blue-500');
      }

      label.innerHTML = `
        <input type="radio" name="answer" value="${option.id}" ${isSelected ? 'checked' : ''} class="mt-1 text-blue-600 focus:ring-blue-500">
        <div class="flex-1">
          <div class="flex items-start space-x-2">
            <span class="font-semibold text-gray-700">${String.fromCharCode(65 + index)}.</span>
            <div>
              <p class="text-gray-800">${option.text}</p>
              ${option.image ? `<img src="${option.image}" alt="Gambar Opsi" class="mt-2 rounded border border-gray-200 max-w-xs h-auto">` : ''}
            </div>
          </div>
        </div>
      `;

      label.onclick = () => selectOption(questionId, option.id);
      optionsContainer.appendChild(label);
    });

    document.getElementById('flagRagu').checked = flaggedQuestions.has(questionId);
    document.getElementById('prevBtn').disabled = currentQuestionIndex === 0;
    document.getElementById('nextBtn').textContent = currentQuestionIndex === totalQuestions - 1 ? 'Simpan' : 'Simpan & Lanjutkan →';
    updatePalette();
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

  async function saveAnswer(goToNext = false) {
    const questionId = questions[currentQuestionIndex].id;
    const answerId = currentAnswers[questionId] || null;
    const isFlagged = document.getElementById('flagRagu').checked;

    if (isFlagged) flaggedQuestions.add(questionId); else flaggedQuestions.delete(questionId);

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
    }

    updatePalette();
    updateAnsweredCount();

    if (goToNext && currentQuestionIndex < totalQuestions - 1) {
      currentQuestionIndex++;
      displayQuestion();
    }
  }

  function updateAnsweredCount() {
    const answered = Object.values(currentAnswers).filter(ans => ans !== null && ans !== undefined).length;
    document.getElementById('answeredCount').textContent = `${answered}/${totalQuestions} selesai`;
  }

  function startTimer() {
    const timerElement = document.getElementById('timer');
    const updateTimer = () => {
      if (timeLeft <= 0) { 
        timerElement.textContent = "00:00:00";
        document.getElementById('finishForm').submit();
        return;
      }
      const hours = Math.floor(timeLeft / 3600);
      const minutes = Math.floor((timeLeft % 3600) / 60);
      const seconds = timeLeft % 60;
      timerElement.textContent = `${String(hours).padStart(2,'0')}:${String(minutes).padStart(2,'0')}:${String(seconds).padStart(2,'0')}`;
      
      // Warning 5 minutes
      if (timeLeft === 300) {
        timerElement.classList.add('text-red-600');
        showNotification('⚠️ Waktu tersisa 5 menit!', 'warning');
      }
      
      timeLeft--;
    };
    updateTimer();
    setInterval(updateTimer, 1000);
  }

  function filterBySubject(subject, clickedButton) {
    currentFilter = subject;
    
    // Update active button
    document.querySelectorAll('.subject-filter').forEach(btn => {
      btn.classList.remove('active', 'bg-blue-600', 'text-white');
      btn.classList.add('bg-gray-200', 'text-gray-700');
    });
    clickedButton.classList.add('active', 'bg-blue-600', 'text-white');
    clickedButton.classList.remove('bg-gray-200', 'text-gray-700');
    
    updatePalette();
  }

  function setupEventListeners() {
    document.getElementById('prevBtn').onclick = () => {
      if (currentQuestionIndex > 0) {
        saveAnswer(false);
        currentQuestionIndex--;
        displayQuestion();
      }
    };
    document.getElementById('nextBtn').onclick = () => saveAnswer(true);
    document.getElementById('flagRagu').onchange = () => saveAnswer(false);

    document.getElementById('togglePetunjuk').onclick = () => {
      const content = document.getElementById('petunjukContent');
      const arrow = document.getElementById('arrowPetunjuk');
      content.classList.toggle('hidden');
      if (content.classList.contains('hidden')) {
        arrow.style.transform = 'rotate(0deg)';
      } else {
        arrow.style.transform = 'rotate(180deg)';
      }
    };

    // Finish button
    document.getElementById('finishBtn').onclick = (e) => {
      e.preventDefault();
      showFinishPopup();
    };
  }

  function showFinishPopup() {
    const answeredCount = Object.values(currentAnswers).filter(ans => ans !== null && ans !== undefined).length;
    const unansweredCount = totalQuestions - answeredCount;
    
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    modal.innerHTML = `
      <div class="bg-white rounded-xl p-6 max-w-md mx-4">
        <div class="text-center">
          <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <span class="text-3xl">⚠️</span>
          </div>
          <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi Selesai Ujian</h3>
          <div class="text-left bg-gray-50 rounded-lg p-4 mb-4 space-y-2">
            <div class="flex justify-between">
              <span class="text-gray-600">Soal Terjawab:</span>
              <span class="font-semibold text-green-600">${answeredCount}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Belum Terjawab:</span>
              <span class="font-semibold text-red-600">${unansweredCount}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Ragu-ragu:</span>
              <span class="font-semibold text-yellow-600">${flaggedQuestions.size}</span>
            </div>
          </div>
          <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menyelesaikan ujian?</p>
          <div class="flex space-x-3">
            <button onclick="this.closest('.fixed').remove()" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
              Lanjut Ujian
            </button>
            <button onclick="submitExam()" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition-colors">
              Ya, Selesai
            </button>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(modal);
  }

  function submitExam() {
    document.querySelector('.fixed').remove();
    
    const successModal = document.createElement('div');
    successModal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    successModal.innerHTML = `
      <div class="bg-white rounded-xl p-6 max-w-md mx-4">
        <div class="text-center">
          <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <span class="text-3xl">✅</span>
          </div>
          <h3 class="text-xl font-bold text-gray-800 mb-2">Ujian Berhasil Diselesaikan</h3>
          <p class="text-gray-600 mb-6">Jawaban Anda telah tersimpan. Hasil ujian sedang diproses...</p>
        </div>
      </div>
    `;
    document.body.appendChild(successModal);
    
    setTimeout(() => {
      document.getElementById('finishForm').submit();
    }, 2000);
  }

  function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    const bgColor = type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500';
    notification.className = `fixed top-20 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50`;
    notification.textContent = message;
    document.body.appendChild(notification);
    setTimeout(() => {
      if (document.body.contains(notification)) {
        document.body.removeChild(notification);
      }
    }, 5000);
  }
</script>

</body>
</html>