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
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      background-attachment: fixed;
      min-height: 100vh;
    }
    .question-number {
      transition: all 0.3s ease;
      position: relative;
    }
    .question-number:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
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
      background: linear-gradient(135deg, #10b981, #059669);
      color: white;
      box-shadow: 0 4px 6px rgba(16, 185, 129, 0.3);
    }
    .question-current {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
      color: white;
      box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.4);
      transform: scale(1.1);
    }
    .question-flagged {
      background: linear-gradient(135deg, #f59e0b, #d97706);
      color: white;
      animation: pulse-warning 2s infinite;
    }
    @keyframes pulse-warning {
      0%, 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
      50% { box-shadow: 0 0 0 8px rgba(245, 158, 11, 0); }
    }
    .question-unanswered {
      background: white;
      color: #374151;
      border: 2px solid #e5e7eb;
    }
    .subject-filter.active {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
      color: white;
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
      transform: translateY(-2px);
    }
    .card-main {
      background: white;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      animation: fadeInUp 0.5s ease;
    }
    .card-sidebar {
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .option-card {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      border: 2px solid #e5e7eb;
    }
    .option-card:hover {
      border-color: #3b82f6;
      background: #f0f9ff;
      transform: translateX(4px);
    }
    .option-card.selected {
      background: linear-gradient(135deg, #dbeafe, #bfdbfe);
      border-color: #3b82f6;
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
    .timer-warning {
      animation: pulse-red 1s infinite;
    }
    @keyframes pulse-red {
      0%, 100% { background-color: #fee2e2; }
      50% { background-color: #fecaca; }
    }
    @keyframes scale-in {
      0% { opacity: 0; transform: scale(0.9); }
      100% { opacity: 1; transform: scale(1); }
    }
    .animate-scale-in {
      animation: scale-in 0.3s ease-out;
    }
  </style>
</head>
<body class="font-sans text-gray-800 min-h-screen">

  <!-- Header Ujian (Enhanced) -->
  <header class="bg-white shadow-lg sticky top-0 z-50 border-b-4 border-blue-500">
    <div class="container mx-auto px-6 py-4">
      <div class="flex items-center justify-between">
        <!-- Logo dan Info Ujian -->
        <div class="flex items-center space-x-6">
          <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
              <img src="{{ asset('images/logo-excellent1.png') }}" alt="Logo" class="w-10 h-10 rounded-lg">
            </div>
            <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Bimbel Excellent</span>
          </div>
          
          <div class="border-l-2 border-gray-300 pl-6">
            <div class="flex items-center space-x-2 mb-1">
              <span class="text-base font-bold text-gray-800 uppercase">{{ $testResult->user->name }}</span>
              <span class="text-gray-400">-</span>
              <h1 class="text-lg font-bold text-gray-800 uppercase">Ujian {{ $exam->title }}</h1>
            </div>
            <div class="flex items-center space-x-4 text-sm text-gray-600">
              <span class="flex items-center space-x-1">
                <span class="text-lg">⏱️</span>
                <span>{{ $exam->duration }} menit</span>
              </span>
              <span class="flex items-center space-x-1">
                <span class="text-lg">📝</span>
                <span>{{ $totalQuestions }} soal</span>
              </span>
            </div>
          </div>
        </div>

        <!-- Timer dan Tombol Selesai -->
        <div class="flex items-center space-x-4">
          <div class="bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-300 rounded-xl px-6 py-3 shadow-md">
            <div class="text-xs text-blue-600 font-semibold uppercase tracking-wide">Sisa Waktu</div>
            <div id="timer" class="text-2xl font-bold text-blue-800">--:--:--</div>
          </div>
          <form id="finishForm" action="{{ route('tryout.finish', $testResult->id) }}" method="POST">
            @csrf
            <button id="finishBtn" type="button" 
                    class="bg-gradient-to-r from-red-500 to-red-600 text-white px-8 py-3.5 rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-300 font-bold shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center space-x-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span>Selesai Ujian</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <div class="container mx-auto px-6 py-8">
    <div class="grid lg:grid-cols-4 gap-6">
      <!-- Soal Area -->
      <section class="lg:col-span-3">
        <div class="card-main">
          <!-- Question Header -->
          <div class="border-b-2 border-gray-100 p-6 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex items-center justify-between">
              <div class="flex items-center space-x-3">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">
                  Soal <span id="qNo">...</span> dari <span>{{ $totalQuestions }}</span>
                </div>
                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">
                  <span id="qSubject">...</span>
                </div>
              </div>
              <div class="text-sm font-semibold text-gray-500">
                <span id="answeredCountTop" class="text-green-600">0</span> terjawab
              </div>
            </div>
          </div>

          <!-- Question Content -->
          <div class="p-8">
            <div id="qText" class="question-text text-xl font-semibold text-gray-800 mb-8 leading-relaxed">Memuat soal...</div>
            <div id="options" class="options-list space-y-4"></div>
          </div>

          <!-- Navigation Controls -->
          <div class="border-t-2 border-gray-100 p-6 bg-gradient-to-r from-white to-gray-50">
            <div class="flex items-center justify-between">
              <button id="prevBtn" 
                      class="bg-gradient-to-r from-gray-200 to-gray-300 text-gray-700 px-8 py-3 rounded-xl hover:from-gray-300 hover:to-gray-400 transition-all duration-300 font-semibold shadow-md hover:shadow-lg transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed" 
                      disabled>
                ← Sebelumnya
              </button>
              
              <label class="flex items-center space-x-3 cursor-pointer bg-yellow-50 px-4 py-2 rounded-xl border-2 border-yellow-200 hover:bg-yellow-100 transition-colors">
                <input type="checkbox" id="flagRagu" class="w-5 h-5 text-yellow-600 focus:ring-yellow-500 rounded">
                <span class="text-sm font-semibold text-yellow-800">🚩 Ragu-ragu</span>
              </label>
              
              <button id="nextBtn" 
                      class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-3 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">
                Simpan & Lanjutkan →
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- Sidebar (Version 2) -->
      <aside class="lg:col-span-1">
        <!-- Petunjuk -->
        <div class="card-sidebar mb-6">
          <div class="p-5">
            <button id="togglePetunjuk" class="w-full flex items-center justify-between text-left group">
              <h3 class="font-bold text-gray-800 flex items-center space-x-2">
                <span class="text-xl">💡</span>
                <span>Petunjuk</span>
              </h3>
              <svg id="arrowPetunjuk" class="w-5 h-5 text-gray-500 transform transition-transform group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>
            
            <div id="petunjukContent" class="mt-4 text-sm text-gray-600 space-y-2 hidden">
              <div class="flex items-start space-x-2">
                <span class="text-blue-500">✓</span>
                <p>Pilih satu jawaban yang paling tepat</p>
              </div>
              <div class="flex items-start space-x-2">
                <span class="text-blue-500">✓</span>
                <p>Tandai "Ragu-ragu" jika tidak yakin</p>
              </div>
              <div class="flex items-start space-x-2">
                <span class="text-blue-500">✓</span>
                <p>Huruf di pojok nomor = jawaban Anda</p>
              </div>
              <div class="flex items-start space-x-2">
                <span class="text-blue-500">✓</span>
                <p>Klik nomor soal untuk berpindah</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Question Navigation -->
        <div class="card-sidebar">
          <div class="p-5">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-bold text-gray-800">Daftar Soal</h3>
            </div>
            
            <!-- Subject Tabs -->
            <div class="mb-4">
              <div id="subjectFilters" class="flex flex-wrap gap-2 text-xs">
                <!-- Will be generated dynamically -->
              </div>
            </div>

            <!-- Question Numbers Grid -->
            <div id="palette" class="grid grid-cols-5 gap-2 mb-4"></div>
            
            <!-- Legend - MOVED HERE -->
            <div class="pt-4 border-t border-gray-200">
              <div class="text-xs space-y-2">
                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-2">
                    <div class="w-6 h-6 rounded bg-gradient-to-br from-green-500 to-green-600"></div>
                    <span class="text-gray-600">Terjawab</span>
                  </div>
                  <span id="answeredCount" class="font-bold text-green-600">0</span>
                </div>
                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-2">
                    <div class="w-6 h-6 rounded bg-gradient-to-br from-yellow-500 to-yellow-600"></div>
                    <span class="text-gray-600">Ragu-ragu</span>
                  </div>
                  <span id="flaggedCount" class="font-bold text-yellow-600">0</span>
                </div>
                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-2">
                    <div class="w-6 h-6 rounded bg-white border-2 border-gray-300"></div>
                    <span class="text-gray-600">Belum dijawab</span>
                  </div>
                  <span id="unansweredCount" class="font-bold text-gray-600">{{ $totalQuestions }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </aside>
    </div>
  </div>

<script>
  // Data dari Laravel
  const questions = {!! json_encode($questionsForJs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!};
  const totalQuestions = {{ $totalQuestions }};
  const saveUrl = "{{ route('tryout.save.ajax', $testResult->id) }}";
  const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const endTime = new Date('{{ $endTime->toIso8601String() }}');
  const startedAt = new Date('{{ $testResult->started_at->toIso8601String() }}');
  const maxDurationSeconds = 3 * 60 * 60; // 3 jam dalam detik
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
    allBtn.className = 'subject-filter active px-4 py-2 rounded-lg transition-all duration-300 font-semibold text-sm';
    allBtn.textContent = '📚 Semua';
    allBtn.onclick = () => filterBySubject('all', allBtn);
    filtersContainer.appendChild(allBtn);
    
    // Add button for each unique subject
    subjects.forEach(subject => {
      const btn = document.createElement('button');
      btn.className = 'subject-filter bg-white border-2 border-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:border-blue-300 transition-all duration-300 font-semibold text-sm';
      btn.textContent = subject;
      // Find full name for title
      const questionWithSubject = questions.find(q => q.subject === subject);
      btn.title = questionWithSubject?.subject_full || subject;
      btn.onclick = () => filterBySubject(subject, btn);
      filtersContainer.appendChild(btn);
    });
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
      label.className = 'option-card flex items-center space-x-4 p-5 rounded-xl cursor-pointer';
      
      const isSelected = currentAnswers[questionId] == option.id;
      if (isSelected) {
        label.classList.add('selected');
      }

      const optionLetter = String.fromCharCode(65 + index);
      label.innerHTML = `
        <div class="flex-shrink-0">
          <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center font-bold text-lg ${isSelected ? 'bg-blue-600 text-white border-blue-600' : 'bg-gray-100 text-gray-700 border-gray-300'}">
            ${optionLetter}
          </div>
        </div>
        <div class="flex-1">
          <p class="text-gray-800 font-medium">${option.text}</p>
          ${option.image ? `<img src="${option.image}" alt="Gambar Opsi" class="mt-3 rounded-lg border-2 border-gray-200 max-w-md h-auto shadow-sm">` : ''}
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
    const unanswered = totalQuestions - answered;
    
    document.getElementById('answeredCount').textContent = answered;
    document.getElementById('answeredCountTop').textContent = answered;
    document.getElementById('flaggedCount').textContent = flaggedQuestions.size;
    document.getElementById('unansweredCount').textContent = unanswered;
  }

  function startTimer() {
    const timerElement = document.getElementById('timer');
    
    // Fungsi untuk auto-finish jika waktu habis atau sudah lebih dari 3 jam
    const checkAutoFinish = () => {
      const now = new Date();
      const elapsedSeconds = Math.floor((now.getTime() - startedAt.getTime()) / 1000);
      
      // Cek apakah sudah lebih dari 3 jam sejak mulai
      if (elapsedSeconds >= maxDurationSeconds) {
        console.log('Auto-finish: Sudah lebih dari 3 jam sejak mulai ujian');
        showAutoFinishNotification('Waktu pengerjaan melebihi 3 jam. Ujian akan diselesaikan otomatis.');
        setTimeout(() => {
          document.getElementById('finishForm').submit();
        }, 3000);
        return true;
      }
      
      // Cek apakah waktu ujian sudah habis
      if (timeLeft <= 0) {
        console.log('Auto-finish: Waktu ujian habis');
        timerElement.textContent = "00:00:00";
        showAutoFinishNotification('Waktu ujian habis. Ujian akan diselesaikan otomatis.');
        setTimeout(() => {
          document.getElementById('finishForm').submit();
        }, 2000);
        return true;
      }
      
      return false;
    };
    
    const updateTimer = () => {
      // Cek auto-finish terlebih dahulu
      if (checkAutoFinish()) {
        return;
      }
      
      const hours = Math.floor(timeLeft / 3600);
      const minutes = Math.floor((timeLeft % 3600) / 60);
      const seconds = timeLeft % 60;
      timerElement.textContent = `${String(hours).padStart(2,'0')}:${String(minutes).padStart(2,'0')}:${String(seconds).padStart(2,'0')}`;
      
      // Warning 5 minutes - add timer-warning class
      if (timeLeft <= 300) {
        timerElement.parentElement.classList.add('timer-warning');
        timerElement.classList.add('text-red-800');
      }
      
      // Critical notification at 5 minutes
      if (timeLeft === 300) {
        showNotification('⚠️ Waktu tersisa 5 menit!', 'warning');
      }
      
      timeLeft--;
    };
    
    updateTimer();
    setInterval(updateTimer, 1000);
    
    // Cek setiap 30 detik apakah sudah lebih dari 3 jam
    setInterval(() => {
      const now = new Date();
      const elapsedSeconds = Math.floor((now.getTime() - startedAt.getTime()) / 1000);
      if (elapsedSeconds >= maxDurationSeconds) {
        showAutoFinishNotification('Waktu pengerjaan melebihi 3 jam. Ujian akan diselesaikan otomatis.');
        setTimeout(() => {
          document.getElementById('finishForm').submit();
        }, 3000);
      }
    }, 30000); // Cek setiap 30 detik
  }

  function filterBySubject(subject, clickedButton) {
    currentFilter = subject;
    
    // Update active button
    document.querySelectorAll('.subject-filter').forEach(btn => {
      btn.classList.remove('active');
      btn.classList.add('bg-white', 'border-2', 'border-gray-200', 'text-gray-700');
      btn.classList.remove('bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white', 'border-0');
    });
    clickedButton.classList.add('active');
    clickedButton.classList.remove('bg-white', 'border-2', 'border-gray-200', 'text-gray-700');
    clickedButton.classList.add('bg-gradient-to-r', 'from-blue-600', 'to-blue-700', 'text-white', 'border-0');
    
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
    modal.className = 'fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex items-center justify-center z-50 p-4';
    modal.innerHTML = `
      <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all animate-scale-in">
        <div class="p-8">
          <!-- Icon Header -->
          <div class="flex justify-center mb-6">
            <div class="w-20 h-20 bg-gradient-to-br from-orange-100 to-orange-200 rounded-full flex items-center justify-center shadow-lg">
              <svg class="w-12 h-12 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
              </svg>
            </div>
          </div>
          
          <!-- Title -->
          <h3 class="text-2xl font-bold text-gray-800 text-center mb-6">Konfirmasi Selesai Ujian</h3>
          
          <!-- Statistics -->
          <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-6 mb-6 space-y-4">
            <div class="flex items-center justify-between p-3 bg-white rounded-lg shadow-sm">
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                </div>
                <span class="text-gray-700 font-medium">Soal Terjawab</span>
              </div>
              <span class="text-2xl font-bold text-green-600">${answeredCount}</span>
            </div>
            
            <div class="flex items-center justify-between p-3 bg-white rounded-lg shadow-sm">
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                  </svg>
                </div>
                <span class="text-gray-700 font-medium">Belum Terjawab</span>
              </div>
              <span class="text-2xl font-bold text-red-600">${unansweredCount}</span>
            </div>
            
            <div class="flex items-center justify-between p-3 bg-white rounded-lg shadow-sm">
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-full flex items-center justify-center">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path>
                  </svg>
                </div>
                <span class="text-gray-700 font-medium">Ragu-ragu</span>
              </div>
              <span class="text-2xl font-bold text-yellow-600">${flaggedQuestions.size}</span>
            </div>
          </div>
          
          <!-- Warning Text -->
          <div class="bg-orange-50 border-l-4 border-orange-500 p-4 mb-6 rounded-r-lg">
            <p class="text-orange-800 text-sm font-medium">
              <strong>Perhatian:</strong> Setelah menyelesaikan ujian, Anda tidak dapat mengubah jawaban lagi.
            </p>
          </div>
          
          <!-- Action Buttons -->
          <div class="flex space-x-3">
            <button onclick="this.closest('.fixed').remove()" 
                    class="flex-1 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 py-3.5 px-4 rounded-xl hover:from-gray-200 hover:to-gray-300 transition-all duration-300 font-bold shadow-md hover:shadow-lg transform hover:scale-105 flex items-center justify-center space-x-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
              </svg>
              <span>Lanjut Ujian</span>
            </button>
            <button onclick="submitExam()" 
                    class="flex-1 bg-gradient-to-r from-red-500 to-red-600 text-white py-3.5 px-4 rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-300 font-bold shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center space-x-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span>Ya, Selesai</span>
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
    successModal.className = 'fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex items-center justify-center z-50 p-4';
    successModal.innerHTML = `
      <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all animate-scale-in">
        <div class="p-8">
          <!-- Success Icon with Animation -->
          <div class="flex justify-center mb-6">
            <div class="w-24 h-24 bg-gradient-to-br from-green-100 to-green-200 rounded-full flex items-center justify-center shadow-lg animate-pulse">
              <svg class="w-16 h-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
          
          <!-- Success Message -->
          <h3 class="text-2xl font-bold text-gray-800 text-center mb-4">Ujian Berhasil Diselesaikan!</h3>
          <p class="text-gray-600 text-center mb-8">Jawaban Anda telah tersimpan dengan aman. Hasil ujian sedang diproses...</p>
          
          <!-- Loading Indicator -->
          <div class="flex items-center justify-center space-x-3">
            <div class="animate-spin rounded-full h-8 w-8 border-b-3 border-green-600"></div>
            <span class="text-gray-600 font-medium">Mengalihkan ke hasil...</span>
          </div>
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

  function showAutoFinishNotification(message) {
    // Remove any existing auto-finish modal
    const existing = document.querySelector('.auto-finish-modal');
    if (existing) existing.remove();
    
    const modal = document.createElement('div');
    modal.className = 'auto-finish-modal fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm flex items-center justify-center z-50 p-4';
    modal.innerHTML = `
      <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all animate-scale-in">
        <div class="p-8">
          <!-- Warning Icon -->
          <div class="flex justify-center mb-6">
            <div class="w-24 h-24 bg-gradient-to-br from-red-100 to-red-200 rounded-full flex items-center justify-center shadow-lg">
              <svg class="w-16 h-16 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
          
          <!-- Title -->
          <h3 class="text-2xl font-bold text-red-800 text-center mb-4">⏰ Waktu Habis</h3>
          
          <!-- Message -->
          <p class="text-gray-700 text-center text-lg mb-8">${message}</p>
          
          <!-- Loading Indicator -->
          <div class="bg-gradient-to-r from-red-50 to-orange-50 rounded-xl p-6">
            <div class="flex items-center justify-center space-x-3">
              <div class="animate-spin rounded-full h-8 w-8 border-b-3 border-red-600"></div>
              <span class="text-red-700 font-semibold">Mengumpulkan ujian...</span>
            </div>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(modal);
  }
</script>

</body>
</html>
```
</script>

</body>
</html>