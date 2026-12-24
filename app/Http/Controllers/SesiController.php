<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Sesi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SesiController extends Controller
{
    public function index(string $current_team): View
    {
        $sesiSebagaiPemberi = Sesi::with(['skill', 'penerima'])
            ->where('pemberi_id', auth()->id())
            ->latest()
            ->get();

        $sesiSebagaiPenerima = Sesi::with(['skill', 'pemberi'])
            ->where('penerima_id', auth()->id())
            ->latest()
            ->get();

        return view('sesi.index', compact(
            'sesiSebagaiPemberi',
            'sesiSebagaiPenerima'
        ));
    }
    public function terima(string $current_team, Sesi $sesi)
    {
        abort_unless($sesi->pemberi_id === auth()->id(), 403);
        abort_unless($sesi->status === 'diajukan', 403);

        $sesi->update([
            'status' => 'diterima',
        ]);

        return back()->with('success', 'Pengajuan sesi berhasil diterima.');
    }

    public function tolak(string $current_team, Sesi $sesi)
    {
        abort_unless($sesi->pemberi_id === auth()->id(), 403);
        abort_unless($sesi->status === 'diajukan', 403);

        $sesi->update([
            'status' => 'ditolak',
        ]);

        return back()->with('success', 'Pengajuan sesi berhasil ditolak.');
    }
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
