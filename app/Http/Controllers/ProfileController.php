<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Menampilkan profil user yang sedang login (semua role).
    public function show()
    {
        $user = Auth::user();

        return view('profil', compact('user'));
    }
}
