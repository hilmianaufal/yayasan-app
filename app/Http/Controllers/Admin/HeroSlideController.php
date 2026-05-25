<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;

class HeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::latest()->paginate(10);

        return view('admin.hero.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.hero.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required'],
            'subtitle' => ['nullable'],
            'button_text' => ['nullable'],
            'button_link' => ['nullable'],
            'image' => ['required', 'image'],
        ]);

        $file = $request->file('image');

        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('uploads/hero'), $filename);

        $validated['image'] = 'uploads/hero/' . $filename;
        $validated['is_active'] = $request->boolean('is_active');

        HeroSlide::create($validated);

        return redirect()->route('admin.hero.index')
            ->with('success', 'Hero slide berhasil ditambahkan.');
    }

    public function edit(HeroSlide $hero)
    {
        return view('admin.hero.edit', compact('hero'));
    }

    public function update(Request $request, HeroSlide $hero)
    {
        $validated = $request->validate([
            'title' => ['required'],
            'subtitle' => ['nullable'],
            'button_text' => ['nullable'],
            'button_link' => ['nullable'],
            'image' => ['nullable', 'image'],
        ]);

        if ($request->hasFile('image')) {

            if ($hero->image && file_exists(public_path($hero->image))) {
                unlink(public_path($hero->image));
            }

            $file = $request->file('image');

            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('uploads/hero'), $filename);

            $validated['image'] = 'uploads/hero/' . $filename;
        }

        $validated['is_active'] = $request->boolean('is_active');

        $hero->update($validated);

        return redirect()->route('admin.hero.index')
            ->with('success', 'Hero slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $hero)
    {
        if ($hero->image && file_exists(public_path($hero->image))) {
            unlink(public_path($hero->image));
        }

        $hero->delete();

        return back()->with('success', 'Hero slide berhasil dihapus.');
    }
}