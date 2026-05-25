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
                            🖼️ Manajemen Galeri
                        </div>

                        <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                            Galeri Kegiatan
                        </h1>

                        <p class="mt-3 text-slate-600">
                            Kelola foto kegiatan yayasan, RA, Madrasah Diniyah, dan Majelis Taklim.
                        </p>
                    </div>

                    <a href="{{ route('admin.gallery.create') }}"
                       class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-7 py-4 text-center font-black text-white shadow-xl shadow-emerald-600/25">
                        + Tambah Foto
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="mt-6 rounded-3xl border border-emerald-100 bg-emerald-100 px-6 py-5 font-black text-emerald-700 shadow-lg shadow-emerald-900/5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
                @if ($galleries->count())
                    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($galleries as $gallery)
                            <div class="admin-row group overflow-hidden rounded-[2rem] border border-emerald-100 bg-white shadow-xl shadow-emerald-900/5 transition hover:-translate-y-2 hover:shadow-2xl">
                                <div class="h-64 overflow-hidden bg-emerald-100">
                                    <img src="{{ asset($gallery->image) }}"
                                         class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                                </div>

                                <div class="p-6">
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="rounded-full bg-lime-300 px-4 py-2 text-xs font-black text-emerald-950">
                                            {{ $gallery->category ?? 'Umum' }}
                                        </span>

                                        @if ($gallery->is_published)
                                            <span class="rounded-full bg-emerald-100 px-4 py-2 text-xs font-black text-emerald-700">
                                                Published
                                            </span>
                                        @else
                                            <span class="rounded-full bg-yellow-100 px-4 py-2 text-xs font-black text-yellow-700">
                                                Draft
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="mt-5 text-xl font-black text-slate-900">
                                        {{ $gallery->title }}
                                    </h3>

                                    <div class="mt-6 flex gap-3">
                                        <a href="{{ route('admin.gallery.edit', $gallery) }}"
                                           class="rounded-full bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-emerald-600/20">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.gallery.destroy', $gallery) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus foto ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="rounded-full bg-red-500 px-5 py-3 text-sm font-black text-white shadow-lg shadow-red-500/20">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $galleries->links() }}
                    </div>
                @else
                    <div class="rounded-[2rem] bg-emerald-50 p-12 text-center">
                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-white text-4xl shadow-lg">
                            🖼️
                        </div>

                        <h3 class="mt-5 text-2xl font-black text-slate-900">
                            Belum ada foto galeri
                        </h3>

                        <p class="mt-2 text-slate-500">
                            Tambahkan dokumentasi kegiatan pertama untuk ditampilkan di website.
                        </p>

                        <a href="{{ route('admin.gallery.create') }}"
                           class="mt-6 inline-flex rounded-full bg-emerald-600 px-7 py-4 font-black text-white shadow-lg shadow-emerald-600/20">
                            + Tambah Foto
                        </a>
                    </div>
                @endif
            </div>
        </main>
    </div>
</section>
@endsection