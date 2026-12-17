<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    // Isi dashboard (ringkasan status dan tabel "Perlu tindakan") dikerjakan di T-10.
    public function __invoke(): View
    {
        return view('dashboard');
    }
}
