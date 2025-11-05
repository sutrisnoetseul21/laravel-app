<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // <-- Pastikan model User dipanggil
use App\Models\TestResult; // <-- Panggil TestResult
use Illuminate\Http\Request;
use App\Models\Group;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request) // <-- (BARU) Tambahkan Request $request
    {
        // (REVISI) Eager load relasi 'groups' dan tambahkan filter
        $query = User::with('groups')->latest();

        // (BARU) Logika Filter Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // (BARU) Logika Filter Role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Ambil data user yang sudah difilter dan paginasi
        // withQueryString() agar filter tetap ada saat pindah halaman paginasi
        $users = $query->paginate(15)->withQueryString(); 

        // (BARU) Ambil data untuk stats cards
        $stats = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'user' => User::where('role', 'user')->count(),
            'groups' => Group::count(), // Asumsi Anda punya model Group
        ];

        // Kirim 'users' dan 'stats' ke view
        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() // <-- (BARU) Implementasi metode create()
    {
        // Ambil grup untuk ditampilkan di form
        $groups = Group::orderBy('name')->get();
        return view('admin.users.create', compact('groups'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) // <-- (BARU) Implementasi metode store()
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users', // Pastikan email unik
            'role' => 'required|in:admin,user', // Validasi role
            'password' => 'required|string|min:8|confirmed', // Wajib diisi & konfirmasi
            'groups' => 'nullable|array',
            'groups.*' => 'exists:groups,id'
        ]);

        // Buat user baru
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']), // Enkripsi password
        ]);

        // Tetapkan grup
        $user->groups()->sync($request->input('groups', []));

        // Redirect kembali ke index dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // Ambil semua hasil tes milik user ini
        // Muat juga relasi 'exam' agar kita bisa tahu nama ujiannya
        $results = TestResult::where('user_id', $user->id)
                             ->with('exam')
                             ->latest()
                             ->get();
                             
        return view('admin.users.show', compact('user', 'results'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Ambil semua grup yang tersedia
        $groups = \App\Models\Group::orderBy('name')->get(); // Pastikan Group dipanggil
        // Ambil ID grup yang sudah dimiliki user
        $userGroupIds = $user->groups()->pluck('id')->toArray(); // Relasi groups()

        // Kirim semua variabel yang dibutuhkan ke view
        return view('admin.users.edit', compact('user', 'groups', 'userGroupIds'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user) 
    {
        // (REVISI) Tambahkan validasi password
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'groups' => 'nullable|array', 
            'groups.*' => 'exists:groups,id',
            // (BARU) Validasi untuk password
            // 'nullable' berarti boleh kosong
            // 'confirmed' berarti harus ada field 'password_confirmation' yang cocok
            'password' => 'nullable|string|min:8|confirmed', 
        ]);

        // (REVISI) Siapkan data untuk di-update
        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        // (BARU) Cek jika admin mengisi password baru
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        // Update user dengan data yang sudah disiapkan
        $user->update($updateData);

        // Sinkronkan grup user
        $user->groups()->sync($request->input('groups', [])); 

        return redirect()->route('admin.users.index')->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
