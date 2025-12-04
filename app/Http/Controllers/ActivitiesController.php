<?php

namespace App\Http\Controllers;

use App\Models\Activities; // Import Model yang baru
use App\Models\User;
use Illuminate\Http\Request;

class ActivitiesController extends Controller
{
    /**
     * Menampilkan daftar aktivitas
     */
    public function index()
    {
        // Menggunakan Model 'Activities'
        $activities = Activities::with(['user'])->latest()->paginate(10);
        
        // Pastikan folder view bernama 'activities'
        return view('admin.activities.index', compact('activities'));
    }

    /**
     * Menampilkan form tambah data
     */
    public function create()
    {
        $users = User::all();

        return view('admin.activities.create', compact('users'));
    }

    /**
     * Menyimpan data baru
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id'       => 'required|exists:users,id',
            'proof_link'    => 'nullable|url',
            'points_awarded'=> 'required|integer|min:0',
            'activity_date' => 'required|date',
            'status'        => 'required|in:pending,approved,rejected',
        ]);

        // Simpan menggunakan Model Activities
        Activities::create($validatedData);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu aktivitas
     */
    // Type Hinting disesuaikan menjadi Activities
    public function show(Activities $activity)
    {
        return view('admin.activities.show', compact('activity'));
    }

    /**
     * Menampilkan form edit
     */
    public function edit(Activities $activity)
    {
        $users = User::all();
        return view('admin.activities.edit', compact('activity', 'users'));
    }

    /**
     * Memperbarui data
     */
    public function update(Request $request, Activities $activity)
    {
        $validatedData = $request->validate([
            'user_id'       => 'required|exists:users,id',
            'proof_link'    => 'nullable|url',
            'points_awarded'=> 'required|integer|min:0',
            'activity_date' => 'required|date',
            'status'        => 'required|in:pending,approved,rejected',
        ]);

        $activity->update($validatedData);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Aktivitas berhasil diperbarui!');
    }

    /**
     * Menghapus data
     */
    public function destroy(Activities $activity)
    {
        $activity->delete();

        return redirect()->route('admin.activities.index')
            ->with('success', 'Aktivitas berhasil dihapus!');
    }
}