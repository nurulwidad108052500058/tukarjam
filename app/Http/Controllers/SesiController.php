<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Sesi;
use App\Models\User;
use App\Models\TransaksiKredit;
use Illuminate\Support\Facades\DB;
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

    public function batalkan(string $current_team, Sesi $sesi)
    {
        abort_unless(
            in_array(auth()->id(), [$sesi->pemberi_id, $sesi->penerima_id]),
            403
        );

        abort_if($sesi->status === 'selesai', 403);

        $sesi->update([
            'status' => 'dibatalkan',
        ]);

        return back()->with('success', 'Sesi berhasil dibatalkan.');
    }

    public function konfirmasiSelesai(string $current_team, Sesi $sesi)
    {
        DB::transaction(function () use ($sesi) {
            $sesi = Sesi::whereKey($sesi->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                in_array(auth()->id(), [$sesi->pemberi_id, $sesi->penerima_id]),
                403
            );

            abort_unless($sesi->status === 'diterima', 403);

            if (auth()->id() === $sesi->pemberi_id) {
                $sesi->konfirmasi_pemberi = true;
            } else {
                $sesi->konfirmasi_penerima = true;
            }

            $sesi->save();

            if ($sesi->konfirmasi_pemberi && $sesi->konfirmasi_penerima) {
                $users = User::whereIn('id', [
                    $sesi->pemberi_id,
                    $sesi->penerima_id,
                ])
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $pemberi = $users->get($sesi->pemberi_id);
                $penerima = $users->get($sesi->penerima_id);

                $saldoTersedia = $penerima->saldoTersedia() + $sesi->durasi_jam;

                abort_unless(
                    $saldoTersedia >= $sesi->durasi_jam,
                    400,
                    'Saldo penerima tidak mencukupi.'
                );

                $penerima->saldo_jam -= $sesi->durasi_jam;
                $pemberi->saldo_jam += $sesi->durasi_jam;

                $penerima->save();
                $pemberi->save();

                $debit = new TransaksiKredit();
                $debit->user_id = $penerima->id;
                $debit->sesi_id = $sesi->id;
                $debit->tipe = 'debit';
                $debit->jumlah_jam = $sesi->durasi_jam;
                $debit->saldo_setelah = $penerima->saldo_jam;
                $debit->keterangan = 'Pembayaran sesi ' . $sesi->id;
                $debit->save();

                $kredit = new TransaksiKredit();
                $kredit->user_id = $pemberi->id;
                $kredit->sesi_id = $sesi->id;
                $kredit->tipe = 'kredit';
                $kredit->jumlah_jam = $sesi->durasi_jam;
                $kredit->saldo_setelah = $pemberi->saldo_jam;
                $kredit->keterangan = 'Penerimaan sesi ' . $sesi->id;
                $kredit->save();

                $sesi->status = 'selesai';
                $sesi->save();
            }
        });

        return back()->with('success', 'Konfirmasi penyelesaian sesi berhasil dikirim.');
    }

    public function riwayatTransaksi(string $current_team): View
    {
        $transaksi = TransaksiKredit::with('sesi')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('sesi.riwayat-transaksi', compact('transaksi'));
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
