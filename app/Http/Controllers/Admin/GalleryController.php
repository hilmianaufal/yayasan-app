<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Institution;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);

        return view('admin.gallery.index', compact('galleries'));
    }

public function create()
{
    $institutions = Institution::where('is_active', true)
        ->orderBy('name')
        ->get();

    return view('admin.gallery.create', compact('institutions'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable'],
            'institution_id' => ['nullable', 'exists:institutions,id'],
        ]);

        $file = $request->file('image');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('uploads/gallery'), $filename);

        $validated['image'] = 'uploads/gallery/' . $filename;
        $validated['is_published'] = $request->boolean('is_published');

        Gallery::create($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Galeri berhasil ditambahkan.');
    }

public function edit(Gallery $gallery)
{
    $institutions = Institution::where('is_active', true)
        ->orderBy('name')
        ->get();

    return view('admin.gallery.edit', compact('gallery', 'institutions'));
}

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable'],
            'institution_id' => ['nullable', 'exists:institutions,id'],
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image && file_exists(public_path($gallery->image))) {
                unlink(public_path($gallery->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('uploads/gallery'), $filename);

            $validated['image'] = 'uploads/gallery/' . $filename;
        }

        $validated['is_published'] = $request->boolean('is_published');

        $gallery->update($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image && file_exists(public_path($gallery->image))) {
            unlink(public_path($gallery->image));
        }

        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Galeri berhasil dihapus.');
    }
}