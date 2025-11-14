<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\Http\Request;
use App\Models\User; // <-- (BARU) Tambahkan ini

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request) // (BARU) Tambahkan Request $request
    {
        // (REVISI) Tambahkan filter dan withCount
        $query = Group::withCount('users')->latest(); // withCount('users') akan menghasilkan 'users_count'

        // (BARU) Logika Filter Pencarian
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        // (REVISI) Tambahkan paginasi
        $groups = $query->paginate(15)->withQueryString(); 

        // (BARU) Ambil data untuk stats cards
        $stats = [
            'total_groups' => Group::count(),
            'total_users' => User::count(), // Statistik terkait
        ];

        // (REVISI) Kirim 'groups' dan 'stats' ke view
        return view('admin.groups.index', compact('groups', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Hanya tampilkan view, tidak perlu data
        return view('admin.groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:groups', // Pastikan nama grup unik
            'description' => 'nullable|string|max:500',
        ]);

        // Buat grup baru
        Group::create($validated);

        // Redirect kembali ke index dengan pesan sukses
        return redirect()->route('admin.groups.index')->with('success', 'Grup baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource. (Kita belum butuh halaman Show terpisah)
     */
    public function show(Group $group)
    {
         return redirect()->route('admin.groups.edit', $group); // Arahkan ke edit saja
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Group $group)
    {
        return view('admin.groups.edit', compact('group'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Group $group)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:groups,name,'.$group->id,
            'description' => 'nullable|string',
        ]);

        $group->update($validated);
        return redirect()->route('admin.groups.index')->with('success', 'Grup berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group)
    {
        try {
            // Hapus relasi pivot dulu (opsional, tergantung onDelete di DB)
            // $group->users()->detach();
            // $group->scheduledExams()->detach();
            
            $group->delete();
            return redirect()->route('admin.groups.index')->with('success', 'Grup berhasil dihapus.');
        } catch (\Exception $e) {
            // Tangani error jika grup masih punya relasi (misal foreign key constraint)
             return back()->with('error', 'Gagal menghapus grup. Pastikan tidak ada user atau jadwal tes yang terkait.');
        }
    }

    /**
     * (REVISI) Menampilkan halaman kelola anggota grup dengan daftar user.
     */
    public function manageMembers(Request $request, Group $group)
    {
        // 1. Ambil semua ID anggota yang sudah ada di grup ini
        $memberIds = $group->users()->pluck('id');

        // 2. Buat query untuk mencari pengguna yang BUKAN anggota
        $nonMembersQuery = User::whereNotIn('id', $memberIds)->orderBy('name');

        // 3. (Opsional) Tambahkan fungsionalitas search untuk non-anggota
        if ($request->filled('search')) {
            $search = $request->search;
            $nonMembersQuery->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // 4. Ambil data pengguna (non-anggota) dengan paginasi
        $nonMembers = $nonMembersQuery->paginate(10)->withQueryString();

        // 5. Ambil data grup (dengan anggotanya) untuk ditampilkan
        $group->load('users'); // 'users' adalah relasi anggota saat ini

        return view('admin.groups.manage_members', compact('group', 'nonMembers'));
    }

    /**
     * (REVISI) Menambahkan user (bisa banyak) ke dalam grup.
     */
    public function addMember(Group $group, User $user)
    {
        // 'attach' akan menambahkan relasi di tabel pivot (group_user)
        $group->users()->attach($user->id);
        
        return back()->with('success', $user->name . ' berhasil ditambahkan ke grup.');
    }
    /**
     * (BARU) Menghapus user dari grup.
     */
    public function removeMember(Group $group, User $user) // Gunakan Route Model Binding
    {
        // Gunakan detach() untuk menghapus dari pivot table group_user
        $group->users()->detach($user->id);

        return back()->with('success', 'User berhasil dihapus dari grup.');
    }
}
