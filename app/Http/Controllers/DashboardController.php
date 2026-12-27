<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        // Data contoh, diganti data sesi setelah PR Farisah di-merge
        $jamPerBulan = ['Sep' => 4, 'Okt' => 7, 'Nov' => 5, 'Des' => 9];
        $skillPopuler = ['Coding' => 8, 'Desain' => 5, 'Bahasa' => 3];

        return view('dashboard', compact('jamPerBulan', 'skillPopuler'));
    }
}
