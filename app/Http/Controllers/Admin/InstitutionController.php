<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InstitutionController extends Controller
{
    public function index()
    {
        $institutions = Institution::latest()->paginate(10);

        return view('admin.institutions.index', compact('institutions'));
    }

    public function create()
    {
        return view('admin.institutions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'profile' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'featured_programs' => ['nullable', 'string'],
            'achievements' => ['nullable', 'string'],
            'activity_schedule' => ['nullable', 'string'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . time();
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $validated['logo'] = $this->uploadFile($request->file('logo'), 'logo');
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $this->uploadFile($request->file('cover_image'), 'cover');
        }

        Institution::create($validated);

        return redirect()
            ->route('admin.institutions.index')
            ->with('success', 'Lembaga berhasil ditambahkan.');
    }

    public function edit(Institution $institution)
    {
        return view('admin.institutions.edit', compact('institution'));
    }

    public function update(Request $request, Institution $institution)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'profile' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'featured_programs' => ['nullable', 'string'],
            'achievements' => ['nullable', 'string'],
            'activity_schedule' => ['nullable', 'string'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($institution->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . time();
        }

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $this->deleteFile($institution->logo);
            $validated['logo'] = $this->uploadFile($request->file('logo'), 'logo');
        }

        if ($request->hasFile('cover_image')) {
            $this->deleteFile($institution->cover_image);
            $validated['cover_image'] = $this->uploadFile($request->file('cover_image'), 'cover');
        }

        $institution->update($validated);

        return redirect()
            ->route('admin.institutions.index')
            ->with('success', 'Lembaga berhasil diperbarui.');
    }

    public function destroy(Institution $institution)
    {
        $this->deleteFile($institution->logo);
        $this->deleteFile($institution->cover_image);

        $institution->delete();

        return back()->with('success', 'Lembaga berhasil dihapus.');
    }

    private function uploadFile($file, string $prefix): string
    {
        $filename = time() . '_' . $prefix . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('uploads/institutions'), $filename);

        return 'uploads/institutions/' . $filename;
    }

    private function deleteFile(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }
}