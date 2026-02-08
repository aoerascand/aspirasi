<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AspirasiController extends Controller
{
    /**
     * Menampilkan daftar aspirasi (Untuk Staff & Admin)
     */
    public function index()
    {
        // Staff dan Admin bisa melihat semua aspirasi yang masuk
        // Kita gunakan eager loading 'user' untuk mengambil data nama, kelas, jurusan siswa
        $aspirasis = Aspirasi::with('user')->latest()->get();
        return view('dashboard-staff', compact('aspirasis')); 
    }

    /**
     * Menampilkan form aspirasi (Untuk Siswa)
     */
    public function create()
    {
          return view('aspirasi.create'); 
    }

    /**
     * Menyimpan aspirasi ke database (Untuk Siswa)
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'judul' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        // 2. Simpan ke Database
        Aspirasi::create([
            'user_id' => Auth::id(), // Mengambil ID siswa yang sedang login
            'judul' => $request->judul,
            'pesan' => $request->pesan,
            'status' => 'pending', // Default status
        ]);

        // 3. Redirect kembali dengan pesan sukses
         return redirect()->back()->with('success', 'Aspirasi berhasil dikirim! Terima kasih.');
    }

    /**
     * Update status aspirasi (Untuk Staff)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,dibaca,selesai',
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status aspirasi berhasil diperbarui.');
    }
}