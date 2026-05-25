@extends('layouts.auth')

@section('content')
<section class="relative min-h-screen overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 text-slate-900">
    <div class="absolute -left-40 top-0 h-[520px] w-[520px] rounded-full bg-emerald-300/30 blur-3xl"></div>
    <div class="absolute right-0 top-40 h-[520px] w-[520px] rounded-full bg-lime-300/30 blur-3xl"></div>
    <div class="absolute bottom-0 left-1/2 h-[420px] w-[420px] rounded-full bg-yellow-200/30 blur-3xl"></div>

    <div class="relative flex min-h-screen">
@include('layouts.admin.sidebar')

        <main class="flex-1 p-5 md:p-8 lg:p-10">
            <div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
                    <div>
                        <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                            ✨ Dashboard Admin Premium
                        </div>

                        <h1 class="mt-5 text-4xl font-black leading-tight text-slate-950 md:text-6xl">
                            Selamat Datang 👋
                        </h1>

                        <p class="mt-3 max-w-2xl text-slate-600">
                            Pantau PPDB, berita, dan aktivitas yayasan dalam satu tampilan modern.
                        </p>
                    </div>

                    <a href="{{ route('admin.ppdb.index') }}"
                       class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-7 py-4 text-center font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
                        Kelola PPDB →
                    </a>
                </div>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <div class="admin-stat rounded-[2rem] border border-white bg-white/80 p-7 shadow-xl shadow-emerald-900/5 backdrop-blur-xl">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-3xl">👥</div>
                    <p class="mt-6 text-sm font-bold text-slate-500">Total Pendaftar</p>
                    <h2 class="mt-2 text-5xl font-black text-emerald-600">{{ $totalPendaftar }}</h2>
                </div>

                <div class="admin-stat rounded-[2rem] border border-white bg-white/80 p-7 shadow-xl shadow-emerald-900/5 backdrop-blur-xl">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-100 text-3xl">⏳</div>
                    <p class="mt-6 text-sm font-bold text-slate-500">Status Baru</p>
                    <h2 class="mt-2 text-5xl font-black text-yellow-500">{{ $pendaftarBaru }}</h2>
                </div>

                <div class="admin-stat rounded-[2rem] border border-white bg-white/80 p-7 shadow-xl shadow-emerald-900/5 backdrop-blur-xl">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-lime-100 text-3xl">✅</div>
                    <p class="mt-6 text-sm font-bold text-slate-500">Diterima</p>
                    <h2 class="mt-2 text-5xl font-black text-emerald-600">{{ $diterima }}</h2>
                </div>

                <div class="admin-stat rounded-[2rem] border border-white bg-white/80 p-7 shadow-xl shadow-emerald-900/5 backdrop-blur-xl">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-100 text-3xl">❌</div>
                    <p class="mt-6 text-sm font-bold text-slate-500">Ditolak</p>
                    <h2 class="mt-2 text-5xl font-black text-red-500">{{ $ditolak }}</h2>
                </div>
            </div>

            <div class="mt-8 grid gap-8 xl:grid-cols-3">
                <div class="admin-panel rounded-[2.5rem] border border-white bg-white/80 p-7 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl xl:col-span-2">
                    <div class="mb-6 flex flex-col justify-between gap-4 md:flex-row md:items-center">
                        <div>
                            <h2 class="text-2xl font-black text-slate-950">Pendaftar Terbaru</h2>
                            <p class="mt-1 text-sm text-slate-500">Data terakhir dari form PPDB.</p>
                        </div>

                        <a href="{{ route('admin.ppdb.index') }}" class="w-fit rounded-full bg-emerald-100 px-5 py-3 text-sm font-black text-emerald-700">
                            Semua Data
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse ($latestRegistrations as $registration)
                            <a href="{{ route('admin.ppdb.show', $registration) }}"
                               class="admin-row block rounded-3xl border border-emerald-100 bg-emerald-50/70 p-5 transition hover:-translate-y-1 hover:bg-white hover:shadow-xl hover:shadow-emerald-900/5">
                                <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-xl shadow-sm">
                                            🎓
                                        </div>

                                        <div>
                                            <h3 class="font-black text-slate-900">{{ $registration->nama_santri }}</h3>
                                            <p class="mt-1 text-sm text-slate-500">
                                                {{ $registration->lembaga }} • {{ $registration->nama_wali }}
                                            </p>
                                        </div>
                                    </div>

                                    <span class="w-fit rounded-full bg-lime-300 px-4 py-2 text-sm font-black text-emerald-950">
                                        {{ ucfirst($registration->status) }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="rounded-3xl bg-emerald-50 p-8 text-center text-slate-500">
                                Belum ada pendaftar.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="admin-panel rounded-[2.5rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-7 text-white shadow-2xl shadow-emerald-600/20">
                    <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-white/20 text-4xl backdrop-blur">
                        ⚡
                    </div>

                    <h2 class="mt-6 text-3xl font-black">Quick Actions</h2>
                    <p class="mt-3 text-emerald-50">
                        Akses cepat untuk mengelola website yayasan.
                    </p>

                    <div class="mt-8 space-y-4">
                        <a href="{{ route('admin.ppdb.index') }}" class="block rounded-2xl bg-white/20 px-5 py-4 font-black backdrop-blur transition hover:bg-white/30">
                            📝 Kelola Data PPDB →
                        </a>

                        <a href="{{ route('admin.news.index') }}" class="block rounded-2xl bg-white/20 px-5 py-4 font-black backdrop-blur transition hover:bg-white/30">
                            📰 Kelola Berita →
                        </a>

                        <a href="/ppdb" target="_blank" class="block rounded-2xl bg-white/20 px-5 py-4 font-black backdrop-blur transition hover:bg-white/30">
                            🎯 Lihat Form PPDB →
                        </a>

                        <a href="/" target="_blank" class="block rounded-2xl bg-white/20 px-5 py-4 font-black backdrop-blur transition hover:bg-white/30">
                            🌐 Buka Website →
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</section>
@endsection