<?php

namespace App\Http\Controllers;

use App\Models\Sesi;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $jamPerBulan = Sesi::where('pemberi_id', auth()->id())
            ->where('status', 'selesai')
            ->orderBy('jadwal_mulai')
            ->get()
            ->groupBy(fn (Sesi $sesi) => Carbon::parse($sesi->jadwal_mulai)->format('M Y'))
            ->map(fn ($grup) => $grup->sum('durasi_jam'));

        $skillPopuler = Sesi::with('skill')->where('status', 'selesai')->get()
            ->groupBy(fn (Sesi $sesi) => $sesi->skill->title)
            ->map(fn ($grup) => $grup->count())
            ->sortDesc()
            ->take(5);

        $angka = [
            'Total User' => User::count(),
            'Total Sesi' => Sesi::count(),
            'Jam Tertukar' => Sesi::where('status', 'selesai')->sum('durasi_jam'),
        ];

        return view('dashboard', compact('jamPerBulan', 'skillPopuler', 'angka'));
    }
}
