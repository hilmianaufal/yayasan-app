@extends('layouts.auth')

@section('content')
<section class="relative min-h-screen overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 text-slate-900">
    <div class="absolute -left-40 top-0 h-[520px] w-[520px] rounded-full bg-emerald-300/30 blur-3xl"></div>
    <div class="absolute right-0 top-40 h-[520px] w-[520px] rounded-full bg-lime-300/30 blur-3xl"></div>

    <div class="relative flex min-h-screen">
        @include('layouts.admin.sidebar')

        <main class="flex-1 p-5 md:p-8 lg:p-10">
            <div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
                    <div>
                        <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                            📝 Manajemen PPDB
                        </div>

                        <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                            Data Pendaftar
                        </h1>

                        <p class="mt-3 text-slate-600">
                            Kelola calon santri RA dan Madrasah Diniyah.
                        </p>
                    </div>

                    <a href="{{ route('ppdb.index') }}" target="_blank"
                       class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-7 py-4 text-center font-black text-white shadow-xl shadow-emerald-600/25">
                        Buka Form PPDB →
                    </a>
                </div>
            </div>

            <div class="admin-panel mt-8 overflow-hidden rounded-[2.5rem] border border-white bg-white/80 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
                <div class="flex flex-col justify-between gap-4 border-b border-emerald-100 p-6 md:flex-row md:items-center">
                    <div>
                        <h2 class="text-2xl font-black text-slate-950">Daftar Pendaftaran</h2>
                        <p class="mt-1 text-sm text-slate-500">Klik detail untuk melihat data lengkap dan mengubah status.</p>
                    </div>

                    <a href="{{ route('admin.dashboard') }}" class="w-fit rounded-full bg-emerald-100 px-5 py-3 text-sm font-black text-emerald-700">
                        ← Dashboard
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1100px] text-left">
                        <thead class="bg-emerald-50 text-slate-600">
                            <tr>
                                <th class="px-6 py-5 text-sm">No</th>
                                <th class="px-6 py-5 text-sm">Santri</th>
                                <th class="px-6 py-5 text-sm">Lembaga</th>
                                <th class="px-6 py-5 text-sm">JK</th>
                                <th class="px-6 py-5 text-sm">Wali</th>
                                <th class="px-6 py-5 text-sm">WhatsApp</th>
                                <th class="px-6 py-5 text-sm">Status</th>
                                <th class="px-6 py-5 text-sm">Tanggal</th>
                                <th class="px-6 py-5 text-sm">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-emerald-50">
                            @forelse ($registrations as $registration)
                                <tr class="admin-row transition hover:bg-emerald-50/70">
                                    <td class="px-6 py-5 text-sm text-slate-500">
                                        {{ $loop->iteration + ($registrations->currentPage() - 1) * $registrations->perPage() }}
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-xl">
                                                🎓
                                            </div>
                                            <div>
                                                <p class="font-black text-slate-900">{{ $registration->nama_santri }}</p>
                                                <p class="text-sm text-slate-500">
                                                    {{ $registration->tempat_lahir }},
                                                    {{ \Carbon\Carbon::parse($registration->tanggal_lahir)->format('d M Y') }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5">
                                        <span class="rounded-full bg-lime-300 px-4 py-2 text-sm font-black text-emerald-950">
                                            {{ $registration->lembaga }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5 text-slate-600">{{ $registration->jenis_kelamin }}</td>
                                    <td class="px-6 py-5 text-slate-600">{{ $registration->nama_wali }}</td>

                                    <td class="px-6 py-5">
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $registration->whatsapp) }}"
                                           target="_blank"
                                           class="font-black text-emerald-600 hover:text-emerald-800">
                                            {{ $registration->whatsapp }}
                                        </a>
                                    </td>

                                    <td class="px-6 py-5">
                                        @php
                                            $statusClass = match($registration->status) {
                                                'diterima' => 'bg-emerald-100 text-emerald-700',
                                                'ditolak' => 'bg-red-100 text-red-700',
                                                'diproses' => 'bg-blue-100 text-blue-700',
                                                default => 'bg-yellow-100 text-yellow-700',
                                            };
                                        @endphp
                                        <span class="rounded-full px-4 py-2 text-sm font-black {{ $statusClass }}">
                                            {{ ucfirst($registration->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5 text-sm text-slate-500">
                                        {{ $registration->created_at->format('d M Y H:i') }}
                                    </td>

                                    <td class="px-6 py-5">
                                        <a href="{{ route('admin.ppdb.show', $registration) }}"
                                           class="rounded-full bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-emerald-600/20">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-16 text-center text-slate-500">
                                        Belum ada data pendaftaran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-emerald-100 p-6">
                    {{ $registrations->links() }}
                </div>
            </div>
        </main>
    </div>
</section>
@endsection