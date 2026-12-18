<?php

namespace App\Http\Controllers;

use App\Models\KategoriSkill;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KategoriSkillController extends Controller
{
    public function index(string $current_team): View
    {
        $kategori = KategoriSkill::latest()->paginate(10);

        return view('kategori.index', compact('kategori'));
    }

    public function create(string $current_team): View
    {
        return view('kategori.create');
    }

    public function store(Request $request, string $current_team): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategori_skills,nama',
        ]);

        KategoriSkill::create($validated);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(string $current_team, KategoriSkill $kategori): View
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, string $current_team, KategoriSkill $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategori_skills,nama,'.$kategori->id,
        ]);

        $kategori->update($validated);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(string $current_team, KategoriSkill $kategori): RedirectResponse
    {
        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
