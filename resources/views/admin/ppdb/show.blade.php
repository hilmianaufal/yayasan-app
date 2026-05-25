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
                            👤 Detail Pendaftar
                        </div>

                        <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                            {{ $registration->nama_santri }}
                        </h1>

                        <p class="mt-3 text-slate-600">
                            Calon Santri {{ $registration->lembaga }}
                        </p>
                    </div>

                    <a href="{{ route('admin.ppdb.index') }}"
                       class="rounded-full bg-emerald-100 px-7 py-4 font-black text-emerald-700">
                        ← Kembali
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="mt-6 rounded-3xl border border-emerald-100 bg-emerald-100 px-6 py-5 font-black text-emerald-700 shadow-lg shadow-emerald-900/5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mt-8 grid gap-8 xl:grid-cols-3">
                <div class="admin-panel rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl xl:col-span-2">
                    <div class="mb-8 flex items-center gap-4">
                        <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-600 to-lime-500 text-3xl font-black text-white shadow-xl shadow-emerald-600/20">
                            {{ strtoupper(substr($registration->nama_santri, 0, 1)) }}
                        </div>

                        <div>
                            <h2 class="text-3xl font-black text-slate-950">
                                {{ $registration->nama_santri }}
                            </h2>
                            <p class="mt-1 text-slate-500">
                                Data lengkap calon santri
                            </p>
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="admin-card rounded-3xl border border-emerald-100 bg-emerald-50 p-6">
                            <p class="text-sm font-black text-emerald-700">Tempat, Tanggal Lahir</p>
                            <h3 class="mt-3 text-xl font-black text-slate-900">
                                {{ $registration->tempat_lahir }},
                                {{ \Carbon\Carbon::parse($registration->tanggal_lahir)->format('d M Y') }}
                            </h3>
                        </div>

                        <div class="admin-card rounded-3xl border border-emerald-100 bg-emerald-50 p-6">
                            <p class="text-sm font-black text-emerald-700">Jenis Kelamin</p>
                            <h3 class="mt-3 text-xl font-black text-slate-900">
                                {{ $registration->jenis_kelamin }}
                            </h3>
                        </div>

                        <div class="admin-card rounded-3xl border border-emerald-100 bg-emerald-50 p-6">
                            <p class="text-sm font-black text-emerald-700">Nama Wali</p>
                            <h3 class="mt-3 text-xl font-black text-slate-900">
                                {{ $registration->nama_wali }}
                            </h3>
                        </div>

                        <div class="admin-card rounded-3xl border border-emerald-100 bg-emerald-50 p-6">
                            <p class="text-sm font-black text-emerald-700">WhatsApp</p>
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', $registration->whatsapp) }}"
                               target="_blank"
                               class="mt-3 block text-xl font-black text-emerald-600 hover:text-emerald-800">
                                {{ $registration->whatsapp }}
                            </a>
                        </div>

                        <div class="admin-card rounded-3xl border border-emerald-100 bg-emerald-50 p-6 md:col-span-2">
                            <p class="text-sm font-black text-emerald-700">Alamat Lengkap</p>
                            <h3 class="mt-3 text-xl font-black leading-8 text-slate-900">
                                {{ $registration->alamat }}
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="admin-panel rounded-[2.5rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-8 text-white shadow-2xl shadow-emerald-600/20">
                    <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-white/20 text-4xl backdrop-blur">
                        📌
                    </div>

                    <h2 class="mt-6 text-3xl font-black">
                        Status PPDB
                    </h2>

                    <p class="mt-3 text-emerald-50">
                        Update progres pendaftaran calon santri.
                    </p>

                    @php
                        $statusClass = match($registration->status) {
                            'diterima' => 'bg-white text-emerald-700',
                            'ditolak' => 'bg-red-100 text-red-700',
                            'diproses' => 'bg-blue-100 text-blue-700',
                            default => 'bg-yellow-100 text-yellow-700',
                        };
                    @endphp

                    <div class="mt-8">
                        <span class="rounded-full px-5 py-3 text-sm font-black {{ $statusClass }}">
                            {{ ucfirst($registration->status) }}
                        </span>
                    </div>

                    <form action="{{ route('admin.ppdb.update-status', $registration) }}" method="POST" class="mt-8 space-y-5">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="mb-2 block text-sm font-black text-emerald-50">
                                Ubah Status
                            </label>

                            <select name="status"
                                    class="w-full rounded-2xl border border-white/30 bg-white px-5 py-4 font-black text-emerald-950 outline-none">
                                <option value="baru" @selected($registration->status == 'baru')>Baru</option>
                                <option value="diproses" @selected($registration->status == 'diproses')>Diproses</option>
                                <option value="diterima" @selected($registration->status == 'diterima')>Diterima</option>
                                <option value="ditolak" @selected($registration->status == 'ditolak')>Ditolak</option>
                            </select>
                        </div>

                        <button type="submit"
                                class="w-full rounded-full bg-white px-8 py-4 font-black text-emerald-700 shadow-xl transition hover:-translate-y-1">
                            Simpan Status
                        </button>
                    </form>

                    <div class="mt-8 border-t border-white/20 pt-8">
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $registration->whatsapp) }}"
                           target="_blank"
                           class="block rounded-2xl bg-white/20 px-5 py-4 text-center font-black backdrop-blur transition hover:bg-white/30">
                            💬 Chat WhatsApp →
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</section>
@endsection