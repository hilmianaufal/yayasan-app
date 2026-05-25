<?php

namespace App\Http\Controllers;

use App\Models\PpdbRegistration;
use Illuminate\Http\Request;

class PpdbController extends Controller
{
    public function index()
    {
        return view('pages.ppdb');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_santri' => ['required', 'string', 'max:255'],
            'lembaga' => ['required', 'string', 'in:RA,Madrasah Diniyah'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'string', 'in:Laki-laki,Perempuan'],
            'nama_wali' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'alamat' => ['required', 'string'],
        ]);

        PpdbRegistration::create($validated);

        return redirect()
            ->route('ppdb.index')
            ->with('success', 'Pendaftaran berhasil dikirim. Admin yayasan akan segera menghubungi Anda.');
    }

    public function admin()
    {
        $registrations = PpdbRegistration::latest()->paginate(10);

        return view('admin.ppdb.index', compact('registrations'));
    }

    public function show(PpdbRegistration $registration)
    {
        return view('admin.ppdb.show', compact('registration'));
    }

    public function updateStatus(Request $request, PpdbRegistration $registration)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,diproses,diterima,ditolak'],
        ]);

        $registration->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.ppdb.show', $registration)
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}