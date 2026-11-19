<?php

namespace App\Http\Controllers;

class AuthController extends Controller
{
    /**
     * Tampilan Halaman Login
     */
    public function login()
    {
        return view('auth.login');
    }
}
