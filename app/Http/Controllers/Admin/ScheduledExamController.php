<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScheduledExam;
use App\Models\Exam;
use App\Models\User; // <-- (BARU) Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Group;

class ScheduledExamController extends Controller
{
    public function index()
    {
        // Ganti 'get()' menjadi 'latest()->get()' agar data terbaru di atas
        $scheduledExams = ScheduledExam::with('exam')->latest()->get();
        return view('admin.scheduled_exams.index', compact('scheduledExams'));
    }

    public function create()
    {
        $exams = Exam::all(); //
        return view('admin.scheduled_exams.create', compact('exams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        // Cek duplikasi kode unik (jika perlu)
        $baseUniqueCode = Str::upper(Str::slug($request->title, '-') . '-' . now()->format('Ym'));
        $uniqueCode = $baseUniqueCode;
        $counter = 1;
        while (ScheduledExam::where('unique_code', $uniqueCode)->exists()) {
            $uniqueCode = $baseUniqueCode . '-' . $counter;
            $counter++;
        }
        
        // Cek duplikasi token
        $token = '';
        do {
            $token = Str::upper(Str::random(6));
        } while (ScheduledExam::where('token', $token)->exists());


        ScheduledExam::create([
            'exam_id' => $request->exam_id,
            'title' => $request->title,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'unique_code' => $uniqueCode,
            'token' => $token,
            'status' => 'pending',
        ]);

        return redirect()->route('admin.scheduled-exams.index')
                         ->with('success', 'Sesi ujian serentak berhasil dibuat.');
    }

    // (Method 'show' bisa dilewati untuk saat ini)
    public function show(ScheduledExam $scheduledExam)
    {
        // Nanti ini bisa dipakai untuk melihat detail & daftar peserta
        return abort(404);
    }

    /**
     * (BARU) Menampilkan form untuk mengedit jadwal.
     */
    public function edit(ScheduledExam $scheduledExam)
    {
        $exams = Exam::all(); //
        // $scheduledExam otomatis didapat dari Route-Model Binding
        return view('admin.scheduled_exams.edit', compact('scheduledExam', 'exams'));
    }

    /**
     * (BARU) Menyimpan perubahan dari form edit.
     */
    public function update(Request $request, ScheduledExam $scheduledExam)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'status' => 'required|in:pending,ongoing,completed', // Validasi status
        ]);

        $scheduledExam->update([
            'exam_id' => $request->exam_id,
            'title' => $request->title,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => $request->status,
            // Kita tidak update token atau kode unik saat edit
        ]);

        return redirect()->route('admin.scheduled-exams.index')
                         ->with('success', 'Jadwal ujian berhasil diperbarui.');
    }

    /**
     * (BARU) Menghapus jadwal ujian.
     */
    public function destroy(ScheduledExam $scheduledExam)
    {
        try {
            $scheduledExam->delete();
            return redirect()->route('admin.scheduled-exams.index')
                             ->with('success', 'Jadwal ujian berhasil dihapus.');
        } catch (\Exception $e) {
            // Jika ada relasi error (misal sudah ada yg tes), bisa ditangani di sini
            return redirect()->route('admin.scheduled-exams.index')
                             ->with('error', 'Gagal menghapus jadwal. Mungkin sudah ada data terkait.');
        }
    }
    /**
     * (BARU) Menampilkan halaman kelola peserta untuk sesi ujian.
     */
    public function manageParticipants(Request $request, ScheduledExam $scheduledExam)
    {
        // Ambil peserta yang sudah terdaftar
        $participants = $scheduledExam->allowedUsers()->paginate(15); // Ambil relasi allowedUsers

        // Ambil data user untuk pencarian (jika ada query search)
        $users = collect(); // Default koleksi kosong
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $users = User::where('role', 'user') // Hanya cari user biasa
                       ->where(function($query) use ($searchTerm) {
                            $query->where('name', 'like', "%{$searchTerm}%")
                                  ->orWhere('email', 'like', "%{$searchTerm}%");
                        })
                       ->whereDoesntHave('allowedScheduledExams', function($q) use ($scheduledExam) {
                            $q->where('scheduled_exam_id', $scheduledExam->id); // Filter yg belum jadi peserta
                        })
                       ->limit(10) // Batasi hasil pencarian
                       ->get();
        }

        return view('admin.scheduled_exams.manage_participants', compact('scheduledExam', 'participants', 'users'));
    }

    /**
     * (BARU) Menambahkan user sebagai peserta sesi ujian.
     */
    public function addParticipant(Request $request, ScheduledExam $scheduledExam)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        $userId = $request->input('user_id');

        // Gunakan attach() untuk menambahkan ke pivot table,
        // attach() otomatis mencegah duplikasi jika sudah ada.
        $scheduledExam->allowedUsers()->attach($userId); 

        return back()->with('success', 'User berhasil ditambahkan sebagai peserta.');
    }

    /**
     * (BARU) Menghapus user dari daftar peserta sesi ujian.
     */
    public function removeParticipant(ScheduledExam $scheduledExam, User $user) // Gunakan Route Model Binding
    {
        // Gunakan detach() untuk menghapus dari pivot table
        $scheduledExam->allowedUsers()->detach($user->id);

        return back()->with('success', 'User berhasil dihapus dari daftar peserta.');
    }
    /**
     * (BARU) Menampilkan halaman untuk mengelola GRUP yang ditugaskan ke sesi ujian.
     */
    public function manageAssignedGroups(Request $request, ScheduledExam $scheduledExam)
    {
        // Ambil grup yang sudah di-assign ke sesi ini
        $assignedGroups = $scheduledExam->assignedGroups()->paginate(15); // Ambil relasi assignedGroups()
        $assignedGroupIds = $assignedGroups->pluck('id')->toArray();

        // Ambil grup yang BELUM di-assign (untuk dropdown/pencarian)
        $availableGroups = collect();
         if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $availableGroups = Group::where('name', 'like', "%{$searchTerm}%")
                                    ->whereNotIn('id', $assignedGroupIds) // Filter yg sudah di-assign
                                    ->limit(10)
                                    ->get();
         } else {
             // Atau tampilkan semua jika tidak ada search (bisa jadi banyak)
             $availableGroups = Group::whereNotIn('id', $assignedGroupIds)->orderBy('name')->get();
         }


        return view('admin.scheduled_exams.manage_groups', compact('scheduledExam', 'assignedGroups', 'availableGroups')); // View baru
    }

    /**
     * (BARU) Menugaskan (assign) sebuah grup ke sesi ujian.
     */
    public function assignGroup(Request $request, ScheduledExam $scheduledExam)
    {
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id'
        ]);
        $groupId = $validated['group_id'];

        // Gunakan attach() untuk menambahkan ke pivot table group_scheduled_exam
        $scheduledExam->assignedGroups()->attach($groupId); 

        return back()->with('success', 'Grup berhasil ditugaskan ke sesi ujian ini.');
    }

    /**
     * (BARU) Menghapus penugasan grup dari sesi ujian.
     */
    public function removeGroup(ScheduledExam $scheduledExam, Group $group) // Parameter $group
    {
        // Gunakan detach() untuk menghapus dari pivot table group_scheduled_exam
        $scheduledExam->assignedGroups()->detach($group->id);

        return back()->with('success', 'Penugasan grup berhasil dihapus dari sesi ujian ini.');
    }
}