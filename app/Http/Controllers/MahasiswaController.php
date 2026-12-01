<?php

namespace App\Http\Controllers;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'Budi Santoso',
            'Siti Aminah',
            'Andi Pratama',
            'Dewi Lestari',
        ];

        return view('modul7.mahasiswa', [
            'mahasiswa' => $mahasiswa,
        ]);
    }
}