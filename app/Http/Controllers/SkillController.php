<?php

namespace App\Http\Controllers;

use App\Models\KategoriSkill;
use App\Models\Skill;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SkillController extends Controller
{
    public function index(string $current_team): View
    {
        $skills = auth()->user()
            ->skills()
            ->with('kategori')
            ->latest()
            ->paginate(10);

        return view('skill.index', compact('skills'));
    }

    public function create(string $current_team): View
    {
        $kategori = KategoriSkill::all();

        return view('skill.create', compact('kategori'));
    }

    public function store(Request $request, string $current_team): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_skill_id' => 'required|exists:kategori_skills,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'level' => 'required|in:pemula,menengah,mahir',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('portofolio', 'public');
        }

        auth()->user()->skills()->create($validated);

        return redirect()->route('skill.index')
            ->with('success', 'Skill berhasil ditambahkan.');
    }

    public function edit(string $current_team, Skill $skill): View
    {
        abort_if($skill->user_id !== auth()->id(), 403);

        $kategori = KategoriSkill::all();

        return view('skill.edit', compact('skill', 'kategori'));
    }

    public function update(Request $request, string $current_team, Skill $skill): RedirectResponse
    {
        abort_if($skill->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'kategori_skill_id' => 'required|exists:kategori_skills,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'level' => 'required|in:pemula,menengah,mahir',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($skill->photo) {
                Storage::disk('public')->delete($skill->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('portofolio', 'public');
        }

        $skill->update($validated);

        return redirect()->route('skill.index')
            ->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy(string $current_team, Skill $skill): RedirectResponse
    {
        abort_if($skill->user_id !== auth()->id(), 403);

        if ($skill->photo) {
            Storage::disk('public')->delete($skill->photo);
        }

        $skill->delete();

        return redirect()->route('skill.index')
            ->with('success', 'Skill berhasil dihapus.');
    }
}
