<?php

namespace App\Http\Controllers;

use App\Models\Sesi;
use App\Models\Ulasan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function create(string $current_team, Sesi $sesi): View
    {
        $this->cekAkses($sesi);

        return view('ulasan.create', compact('sesi'));
    }

    public function store(Request $request, string $current_team, Sesi $sesi): RedirectResponse
    {
        $this->cekAkses($sesi);

        $data = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        Ulasan::create($data + [
            'sesi_id' => $sesi->id,
            'reviewer_id' => auth()->id(),
            'reviewee_id' => auth()->id() === $sesi->pemberi_id ? $sesi->penerima_id : $sesi->pemberi_id,
        ]);

        return redirect()->route('sesi.index', ['current_team' => $current_team]);
    }

    private function cekAkses(Sesi $sesi): void
    {
        abort_unless(in_array(auth()->id(), [$sesi->pemberi_id, $sesi->penerima_id]), 403);
        abort_unless($sesi->status === 'selesai', 403);
        abort_if($sesi->ulasans()->where('reviewer_id', auth()->id())->exists(), 403);
    }
}
