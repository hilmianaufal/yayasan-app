<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::latest()->paginate(12);

        return view('admin.downloads.index', compact('downloads'));
    }

    public function create()
    {
        return view('admin.downloads.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,zip', 'max:10240'],
        ]);

        $file = $request->file('file');

        $filename = time() . '_download_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('uploads/downloads'), $filename);

        $validated['file'] = 'uploads/downloads/' . $filename;
        $validated['file_type'] = strtoupper($file->getClientOriginalExtension());
        $validated['file_size'] = $file->getSize();
        $validated['is_active'] = $request->boolean('is_active');

        Download::create($validated);

        return redirect()
            ->route('admin.downloads.index')
            ->with('success', 'File berhasil diupload.');
    }

    public function edit(Download $download)
    {
        return view('admin.downloads.edit', compact('download'));
    }

    public function update(Request $request, Download $download)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,zip', 'max:10240'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('file')) {
            $this->deleteFile($download->file);

            $file = $request->file('file');

            $filename = time() . '_download_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('uploads/downloads'), $filename);

            $validated['file'] = 'uploads/downloads/' . $filename;
            $validated['file_type'] = strtoupper($file->getClientOriginalExtension());
            $validated['file_size'] = $file->getSize();
        }

        $download->update($validated);

        return redirect()
            ->route('admin.downloads.index')
            ->with('success', 'File berhasil diperbarui.');
    }

    public function destroy(Download $download)
    {
        $this->deleteFile($download->file);

        $download->delete();

        return back()->with('success', 'File berhasil dihapus.');
    }

    private function deleteFile(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }
}