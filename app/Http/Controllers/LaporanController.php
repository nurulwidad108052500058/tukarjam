<?php

namespace App\Http\Controllers;

use App\Exports\SesiExport;
use App\Models\Sesi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanController extends Controller
{
    public function sertifikat(): Response
    {
        $totalJam = (int) Sesi::where('pemberi_id', auth()->id())
            ->where('status', 'selesai')
            ->sum('durasi_jam');

        return Pdf::loadView('laporan.sertifikat', ['user' => auth()->user(), 'totalJam' => $totalJam])
            ->download('sertifikat.pdf');
    }

    public function excel(): BinaryFileResponse
    {
        return Excel::download(new SesiExport((int) auth()->id()), 'sesi.xlsx');
    }
}
