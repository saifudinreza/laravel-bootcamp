<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LatihanController extends Controller
{
    public function index(string $nama = 'saya')
    {
        $data = [
            'nama' => $nama,
            'materi' => 'Laravel Intro',
        ];

        return view('sapaan', $data);
    }
}
