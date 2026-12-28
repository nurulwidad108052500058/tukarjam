<?php

namespace App\Http\Controllers;

use App\Models\KategoriSkill;
use App\Models\Skill;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request, string $current_team): View
    {
        $query = Skill::with([
            'user' => fn ($user) => $user->withAvg('ulasansDiterima', 'rating'),
            'kategori',
        ]);

        // Pencarian berdasarkan judul atau deskripsi
        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_skill_id', $request->kategori);
        }

        // Filter level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        $skills = $query->latest()->paginate(9)->withQueryString();
        $kategori = KategoriSkill::all();

        return view('katalog.index', compact('skills', 'kategori'));
    }

    public function show(string $current_team, Skill $skill): View
    {
        $skill->load([
            'user' => fn ($user) => $user->withAvg('ulasansDiterima', 'rating'),
            'kategori',
        ]);

        return view('katalog.show', compact('skill'));
    }
}
