<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpdbRegistration;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendaftar = PpdbRegistration::count();
        $pendaftarBaru = PpdbRegistration::where('status', 'baru')->count();
        $diterima = PpdbRegistration::where('status', 'diterima')->count();
        $ditolak = PpdbRegistration::where('status', 'ditolak')->count();

        $latestRegistrations = PpdbRegistration::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPendaftar',
            'pendaftarBaru',
            'diterima',
            'ditolak',
            'latestRegistrations'
        ));
    }
}