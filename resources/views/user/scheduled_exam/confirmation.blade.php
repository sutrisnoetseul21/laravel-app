<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Tes - {{ $exam->title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }
        .card-confirmation {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            animation: fadeInUp 0.6s ease;
            max-width: 700px;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .info-row {
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 0;
            transition: background 0.3s ease;
        }
        .info-row:hover {
            background: #f9fafb;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.875rem;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        .btn-start {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }
        .btn-start:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.5);
        }
        .btn-back {
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            background: #f3f4f6;
        }
        .header-icon {
            width: auto;
            max-width: 180px;
            height: auto;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 12px;
        }
    </style>
</head>
<body>
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="card-confirmation w-full p-6 md:p-8">
            <!-- Header Logo -->
            <div class="header-icon">
                <img src="{{ asset('images/logo-excellent.png') }}" alt="Logo Bimbel Excellent" class="w-full h-auto object-contain">
            </div>

            <!-- Title -->
            <h1 class="text-2xl font-bold text-center text-gray-800 mb-2">Konfirmasi Tes</h1>
            <p class="text-center text-gray-600 mb-6 text-sm">Periksa kembali informasi ujian Anda sebelum memulai</p>

            <!-- Info Section -->
            <div class="bg-gray-50 rounded-xl p-5 mb-6">
                <!-- Nama Peserta -->
                <div class="info-row">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-9 h-9 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 font-medium">Nama Peserta</div>
                                <div class="text-base font-bold text-gray-800 mt-0.5">{{ $user->name }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nama Tes -->
                <div class="info-row">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-9 h-9 bg-purple-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 font-medium">Nama Tes</div>
                                <div class="text-base font-bold text-gray-800 mt-0.5">{{ $exam->title }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Tes -->
                <div class="info-row">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-9 h-9 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 font-medium">Status Tes</div>
                                <div class="mt-1">
                                    <span class="status-badge">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        Tes Baru
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Waktu Tes -->
                <div class="info-row">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-9 h-9 bg-orange-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 font-medium">Waktu Tes</div>
                                <div class="text-base font-bold text-gray-800 mt-0.5">
                                    {{ \Carbon\Carbon::parse($scheduledExam->start_time)->translatedFormat('d F Y, H:i') }} WIB
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    s/d {{ \Carbon\Carbon::parse($scheduledExam->end_time)->translatedFormat('d F Y, H:i') }} WIB
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alokasi Waktu -->
                <div class="info-row">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-9 h-9 bg-red-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 font-medium">Alokasi Waktu Tes</div>
                                <div class="text-base font-bold text-gray-800 mt-0.5">{{ $exam->duration }} Menit</div>
                                <div class="text-xs text-gray-500 mt-0.5">{{ $exam->questions->count() }} Soal</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Important Note -->
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-3 mb-6 rounded-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs text-yellow-700 font-semibold">
                            Penting! Pastikan koneksi internet Anda stabil. Waktu akan mulai dihitung setelah Anda menekan tombol "Mulai Tes".
                        </p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('user.dashboard', ['section' => 'tes-serentak']) }}" 
                   class="btn-back flex-1 bg-white border-2 border-gray-300 text-gray-700 px-5 py-3 rounded-xl font-semibold text-center hover:bg-gray-50 transition-all text-sm">
                    ← Kembali
                </a>
                <form action="{{ route('scheduled_exam.start_confirmed', $scheduledExam->id) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" 
                            class="btn-start w-full text-white px-5 py-3 rounded-xl font-bold text-base hover:shadow-xl transition-all">
                        🚀 Mulai Tes
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
