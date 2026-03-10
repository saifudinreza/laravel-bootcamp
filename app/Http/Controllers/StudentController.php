<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class StudentController extends Controller

{
    public function indexS() 
    {
        $namestudents = [
            [
            'nim' => '044063785',
            'nama' => 'saifudin reza',
            'fakultas' => 'sistem informasi'
            ],
            [
            'nim' => '044063845',
            'nama' => 'Nabila khairani',
            'fakultas' => 'teknik informatika'
            ],
            [
            'nim' => '044063395',
            'nama' => 'kopet',
            'fakultas' => 'teknik industri'
            ]
        ];

        return response()->json([
            'status' => 'success',
            'message' => 'Data student berhasil diambil',
            'data' => $namestudents
        ], 200);
    }

    public function tampilkan($nim)
    {
        return 'Detail siswa dengan nim: ' . $nim;
    }

}
