<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Sesi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SesiController extends Controller
{
    public function create(string $current_team, Skill $skill): View
    {
        if (!$skill->is_aktif || $skill->user_id === auth()->id()) {
            abort(404);
        }

        return view('sesi.create', compact('skill'));
    }

    public function store(Request $request, string $current_team, Skill $skill)
    {
        if (!$skill->is_aktif || $skill->user_id === auth()->id()) {
            abort(404);
        }

        $validated = $request->validate([
            'jadwal_mulai' => 'required|date|after:now',
            'durasi_jam' => 'required|integer|min:1',
            'lokasi' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        $penerima = auth()->user();

        if ($penerima->saldoTersedia() < $validated['durasi_jam']) {
            return back()
                ->withInput()
                ->withErrors([
                    'durasi_jam' => 'Saldo jam kamu tidak mencukupi.',
                ]);
        }

        Sesi::create([
            'skill_id' => $skill->id,
            'pemberi_id' => $skill->user_id,
            'penerima_id' => $penerima->id,
            'jadwal_mulai' => $validated['jadwal_mulai'],
            'durasi_jam' => $validated['durasi_jam'],
            'lokasi' => $validated['lokasi'],
            'status' => 'diajukan',
            'konfirmasi_pemberi' => false,
            'konfirmasi_penerima' => false,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()
            ->route('katalog.show', [
                'current_team' => $current_team,
                'skill' => $skill->id,
            ])
            ->with('success', 'Pengajuan sesi berhasil dikirim.');
    }
}
