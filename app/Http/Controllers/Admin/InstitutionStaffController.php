<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\InstitutionStaff;
use Illuminate\Http\Request;

class InstitutionStaffController extends Controller
{
    public function index()
    {
        $staff = InstitutionStaff::with('institution')
            ->latest()
            ->paginate(12);

        return view('admin.institution-staff.index', compact('staff'));
    }

    public function create()
    {
        $institutions = Institution::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.institution-staff.create', compact('institutions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_id' => ['required', 'exists:institutions,id'],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $validated['photo'] = $this->uploadPhoto($request->file('photo'));
        }

        InstitutionStaff::create($validated);

        return redirect()
            ->route('admin.institution-staff.index')
            ->with('success', 'Guru / staff berhasil ditambahkan.');
    }

    public function edit(InstitutionStaff $institutionStaff)
    {
        $institutions = Institution::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.institution-staff.edit', [
            'staff' => $institutionStaff,
            'institutions' => $institutions,
        ]);
    }

    public function update(Request $request, InstitutionStaff $institutionStaff)
    {
        $validated = $request->validate([
            'institution_id' => ['required', 'exists:institutions,id'],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $this->deletePhoto($institutionStaff->photo);
            $validated['photo'] = $this->uploadPhoto($request->file('photo'));
        }

        $institutionStaff->update($validated);

        return redirect()
            ->route('admin.institution-staff.index')
            ->with('success', 'Guru / staff berhasil diperbarui.');
    }

    public function destroy(InstitutionStaff $institutionStaff)
    {
        $this->deletePhoto($institutionStaff->photo);

        $institutionStaff->delete();

        return back()->with('success', 'Guru / staff berhasil dihapus.');
    }

    private function uploadPhoto($file): string
    {
        $filename = time() . '_staff_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('uploads/institution-staff'), $filename);

        return 'uploads/institution-staff/' . $filename;
    }

    private function deletePhoto(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }
}