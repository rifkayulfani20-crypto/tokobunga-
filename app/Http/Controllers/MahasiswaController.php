<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // =========================
    // DATA (dummy mahasiswa)
    // =========================
    public function getData()
    {
        return [
            ['nama' => 'Budi Santoso', 'nim' => '12345', 'jurusan' => 'Teknik Informatika'],
            ['nama' => 'Siti Aminah', 'nim' => '12346', 'jurusan' => 'Sistem Informasi'],
            ['nama' => 'Andi Pratama', 'nim' => '12347', 'jurusan' => 'Teknik Informatika'],
            ['nama' => 'Rina Lestari', 'nim' => '12348', 'jurusan' => 'Manajemen Informatika'],
        ];
    }

    // =========================
    // TAMPILKAN VIEW
    // =========================
    public function tampilkan()
    {
        $data = $this->getData();

        return view('mahasiswa.index', compact('data'));
    }
}