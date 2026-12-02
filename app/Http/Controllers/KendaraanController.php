<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KendaraanController extends Controller
{ 
    public function index()
    {
        // hanya ambil kendaraan milik user login

        $kendaraans = Kendaraan::get();

        return response()->json($kendaraans);
    }
}
