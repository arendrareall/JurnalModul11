<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Halaman 1: menampilkan form input
    public function form()
    {
        return view('form');
    }

    // Menyimpan nama dan NIM ke session
    public function simpan(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|string|max:20',
        ]);

        Mahasiswa::simpan($validated['nama'], $validated['nim']);

        return redirect()->route('tampil');
    }

    // Halaman 2: menampilkan data dari session
    public function tampil()
    {
        if (!Mahasiswa::ada()) {
            return redirect()->route('form');
        }

        return view('tampil', Mahasiswa::ambil());
    }

    // Menghapus data dari session
    public function hapus()
    {
        Mahasiswa::hapus();

        return redirect()->route('form');
    }
}
