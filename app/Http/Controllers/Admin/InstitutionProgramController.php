<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\InstitutionProgram;
use Illuminate\Http\Request;

class InstitutionProgramController extends Controller
{
    public function index()
    {
        $programs = InstitutionProgram::with('institution')
            ->latest()
            ->paginate(12);

        return view('admin.institution-programs.index', compact('programs'));
    }

    public function create()
    {
        $institutions = Institution::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.institution-programs.create', compact('institutions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_id' => ['required', 'exists:institutions,id'],
            'title' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        InstitutionProgram::create($validated);

        return redirect()
            ->route('admin.institution-programs.index')
            ->with('success', 'Program unggulan berhasil ditambahkan.');
    }

    public function edit(InstitutionProgram $institutionProgram)
    {
        $institutions = Institution::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.institution-programs.edit', [
            'program' => $institutionProgram,
            'institutions' => $institutions,
        ]);
    }

    public function update(Request $request, InstitutionProgram $institutionProgram)
    {
        $validated = $request->validate([
            'institution_id' => ['required', 'exists:institutions,id'],
            'title' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $institutionProgram->update($validated);

        return redirect()
            ->route('admin.institution-programs.index')
            ->with('success', 'Program unggulan berhasil diperbarui.');
    }

    public function destroy(InstitutionProgram $institutionProgram)
    {
        $institutionProgram->delete();

        return back()->with('success', 'Program unggulan berhasil dihapus.');
    }
}