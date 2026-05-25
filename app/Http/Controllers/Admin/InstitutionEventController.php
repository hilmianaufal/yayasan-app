<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\InstitutionEvent;
use Illuminate\Http\Request;

class InstitutionEventController extends Controller
{
    public function index()
    {
        $events = InstitutionEvent::with('institution')
            ->latest('event_date')
            ->paginate(12);

        return view('admin.institution-events.index', compact('events'));
    }

    public function create()
    {
        $institutions = Institution::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.institution-events.create', compact('institutions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_id' => ['nullable', 'exists:institutions,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
            'start_time' => ['nullable'],
            'end_time' => ['nullable'],
            'location' => ['nullable', 'string', 'max:255'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('poster')) {
            $validated['poster'] = $this->uploadPoster($request->file('poster'));
        }

        InstitutionEvent::create($validated);

        return redirect()
            ->route('admin.institution-events.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(InstitutionEvent $institutionEvent)
    {
        $institutions = Institution::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.institution-events.edit', [
            'event' => $institutionEvent,
            'institutions' => $institutions,
        ]);
    }

    public function update(Request $request, InstitutionEvent $institutionEvent)
    {
        $validated = $request->validate([
            'institution_id' => ['nullable', 'exists:institutions,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
            'start_time' => ['nullable'],
            'end_time' => ['nullable'],
            'location' => ['nullable', 'string', 'max:255'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('poster')) {
            $this->deletePoster($institutionEvent->poster);
            $validated['poster'] = $this->uploadPoster($request->file('poster'));
        }

        $institutionEvent->update($validated);

        return redirect()
            ->route('admin.institution-events.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(InstitutionEvent $institutionEvent)
    {
        $this->deletePoster($institutionEvent->poster);

        $institutionEvent->delete();

        return back()->with('success', 'Agenda berhasil dihapus.');
    }

    private function uploadPoster($file): string
    {
        $filename = time() . '_event_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('uploads/institution-events'), $filename);

        return 'uploads/institution-events/' . $filename;
    }

    private function deletePoster(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }
}