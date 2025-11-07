<?php

namespace App\Http\Controllers;

use App\Models\Library;
use App\Models\Perpustakaan;

class LibraryController extends Controller
{
    public function index()
    {
        $libraries = Perpustakaan::with('bukus')->get();
        return view('libraries.index', compact('libraries'));
    }
}