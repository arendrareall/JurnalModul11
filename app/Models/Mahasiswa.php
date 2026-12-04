<?php

namespace App\Models;

// Model sederhana (non-Eloquent): mengelola data mahasiswa yang disimpan di session
class Mahasiswa
{
    public static function simpan(string $nama, string $nim): void
    {
        session()->put('nama', $nama);
        session()->put('nim', $nim);
    }

    public static function ada(): bool
    {
        return session()->has('nama') && session()->has('nim');
    }

    public static function ambil(): array
    {
        return [
            'nama' => session('nama'),
            'nim'  => session('nim'),
        ];
    }

    public static function hapus(): void
    {
        session()->forget(['nama', 'nim']);
    }
}
