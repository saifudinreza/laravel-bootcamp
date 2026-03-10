<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function apiIndex()
    {
        $dataproduct = [
            [
                'id' => 1,
                'nama' => 'Laptop Gaming',
                'harga' => 15000000
            ],
            [
                'id' => 2,
                'nama' => 'Mouse wireless',
                'harga' => 250000
            ]
        ];

        // mengembalikan response JSON dengan status code 200 (ok)
        return response()->json([
            'status' => 'success',
            'message' => 'Data product berhasil diambil',
            'data' => $dataproduct
        ], 200);
    }

    public function show($id)
    {
        return 'Detail product dengan ID: ' . $id;
    }
}
