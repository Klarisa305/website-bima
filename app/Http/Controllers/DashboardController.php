<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard.index', [
            'projectCount' => Project::query()->count(),
            'partnerCount' => Partner::query()->count(),
        ]);
    }

    public function dokumen(): View
    {
        return view('dashboard.dokumen');
    }
}
