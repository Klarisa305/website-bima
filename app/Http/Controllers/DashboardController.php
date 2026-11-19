<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    /**
     * Tampilan Dashboard Utama
     */
    public function index()
    {
        return view('dashboard.index');
    }

    /**
     * Tampilan Halaman Upload / Kelola Dokumen
     */
    public function dokumen()
    {
        return view('dashboard.dokumen');
    }
}
