<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Sendy Prayogo';

        return view('modul7.sapa', [
            'nama' => $nama,
        ]);
    }
}
