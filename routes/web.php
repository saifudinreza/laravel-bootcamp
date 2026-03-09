<?php

use Illuminate\Support\Facades\Route;

Route::get('/sapa', function () {
    return view('halo', [
        'nama' => 'saifudin reza',
        'materi' => 'Laravel Routing'
    ]);
});
