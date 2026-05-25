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
                            📰 Manajemen Konten
                        </div>

                        <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                            Berita & Artikel
                        </h1>

                        <p class="mt-3 text-slate-600">
                            Kelola artikel, pengumuman, dan kabar kegiatan yayasan.
                        </p>
                    </div>

                    <a href="{{ route('admin.news.create') }}"
                       class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-7 py-4 text-center font-black text-white shadow-xl shadow-emerald-600/25">
                        + Tambah Berita
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="mt-6 rounded-3xl border border-emerald-100 bg-emerald-100 px-6 py-5 font-black text-emerald-700 shadow-lg shadow-emerald-900/5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="admin-panel mt-8 overflow-hidden rounded-[2.5rem] border border-white bg-white/80 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
                <div class="flex flex-col justify-between gap-4 border-b border-emerald-100 p-6 md:flex-row md:items-center">
                    <div>
                        <h2 class="text-2xl font-black text-slate-950">Daftar Berita</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Berita published akan tampil di website publik.
                        </p>
                    </div>

                    <a href="{{ route('admin.dashboard') }}" class="w-fit rounded-full bg-emerald-100 px-5 py-3 text-sm font-black text-emerald-700">
                        ← Dashboard
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] text-left">
                        <thead class="bg-emerald-50 text-slate-600">
                            <tr>
                                <th class="px-6 py-5 text-sm">Berita</th>
                                <th class="px-6 py-5 text-sm">Kategori</th>
                                <th class="px-6 py-5 text-sm">Status</th>
                                <th class="px-6 py-5 text-sm">Tanggal</th>
                                <th class="px-6 py-5 text-sm">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-emerald-50">
                            @forelse ($news as $item)
                                <tr class="admin-row transition hover:bg-emerald-50/70">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-xl">
                                                📰
                                            </div>

                                            <div>
                                                <p class="font-black text-slate-900">
                                                    {{ $item->title }}
                                                </p>

                                                <p class="mt-1 max-w-md truncate text-sm text-slate-500">
                                                    {{ $item->excerpt }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5">
                                        <span class="rounded-full bg-lime-300 px-4 py-2 text-sm font-black text-emerald-950">
                                            {{ $item->category ?? 'Umum' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5">
                                        @if ($item->is_published)
                                            <span class="rounded-full bg-emerald-100 px-4 py-2 text-sm font-black text-emerald-700">
                                                Published
                                            </span>
                                        @else
                                            <span class="rounded-full bg-yellow-100 px-4 py-2 text-sm font-black text-yellow-700">
                                                Draft
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5 text-sm text-slate-500">
                                        {{ $item->created_at->format('d M Y H:i') }}
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex gap-3">
                                            <a href="{{ route('admin.news.edit', $item) }}"
                                               class="rounded-full bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-emerald-600/20">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.news.destroy', $item) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin hapus berita ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button class="rounded-full bg-red-500 px-5 py-3 text-sm font-black text-white shadow-lg shadow-red-500/20">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center text-slate-500">
                                        Belum ada berita.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-emerald-100 p-6">
                    {{ $news->links() }}
                </div>
            </div>
        </main>
    </div>
</section>
@endsection