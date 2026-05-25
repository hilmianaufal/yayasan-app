<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\InstitutionAchievement;
use Illuminate\Http\Request;

class InstitutionAchievementController extends Controller
{
    public function index()
    {
        $achievements = InstitutionAchievement::with('institution')
            ->latest()
            ->paginate(12);

        return view('admin.institution-achievements.index', compact('achievements'));
    }

    public function create()
    {
        $institutions = Institution::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.institution-achievements.create', compact('institutions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_id' => ['required', 'exists:institutions,id'],
            'title' => ['required', 'string', 'max:255'],
            'level' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $validated['photo'] = $this->uploadPhoto($request->file('photo'));
        }

        InstitutionAchievement::create($validated);

        return redirect()
            ->route('admin.institution-achievements.index')
            ->with('success', 'Prestasi lembaga berhasil ditambahkan.');
    }

    public function edit(InstitutionAchievement $institutionAchievement)
    {
        $institutions = Institution::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.institution-achievements.edit', [
            'achievement' => $institutionAchievement,
            'institutions' => $institutions,
        ]);
    }

    public function update(Request $request, InstitutionAchievement $institutionAchievement)
    {
        $validated = $request->validate([
            'institution_id' => ['required', 'exists:institutions,id'],
            'title' => ['required', 'string', 'max:255'],
            'level' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $this->deletePhoto($institutionAchievement->photo);
            $validated['photo'] = $this->uploadPhoto($request->file('photo'));
        }

        $institutionAchievement->update($validated);

        return redirect()
            ->route('admin.institution-achievements.index')
            ->with('success', 'Prestasi lembaga berhasil diperbarui.');
    }

    public function destroy(InstitutionAchievement $institutionAchievement)
    {
        $this->deletePhoto($institutionAchievement->photo);

        $institutionAchievement->delete();

        return back()->with('success', 'Prestasi lembaga berhasil dihapus.');
    }

    private function uploadPhoto($file): string
    {
        $filename = time() . '_achievement_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('uploads/institution-achievements'), $filename);

        return 'uploads/institution-achievements/' . $filename;
    }

    private function deletePhoto(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }
}