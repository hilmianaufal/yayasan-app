@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                🏫 Multi Lembaga
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                Data Lembaga
            </h1>

            <p class="mt-3 text-slate-600">
                Kelola halaman khusus untuk RA, Madrasah Diniyah, Majelis Taklim, TK, MI, SMP, atau lembaga lain.
            </p>
        </div>

        <a href="{{ route('admin.institutions.create') }}"
           class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-7 py-4 text-center font-black text-white shadow-xl shadow-emerald-600/25">
            + Tambah Lembaga
        </a>
    </div>
</div>

@if (session('success'))
    <div class="mt-6 rounded-3xl border border-emerald-100 bg-emerald-100 px-6 py-5 font-black text-emerald-700 shadow-lg shadow-emerald-900/5">
        {{ session('success') }}
    </div>
@endif

<div class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @if ($institutions->count())
        <div class="grid gap-6 xl:grid-cols-2">
            @foreach ($institutions as $institution)
                <div class="admin-row overflow-hidden rounded-[2rem] border border-emerald-100 bg-white shadow-xl shadow-emerald-900/5 transition hover:-translate-y-2 hover:shadow-2xl">
                    <div class="relative h-64 overflow-hidden bg-emerald-100">
                        @if ($institution->cover_image)
                            <img src="{{ asset($institution->cover_image) }}"
                                 class="h-full w-full object-cover transition duration-500 hover:scale-110">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-emerald-600 to-lime-500 text-7xl text-white">
                                🏫
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>

                        <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                            <span class="rounded-full bg-white/20 px-4 py-2 text-xs font-black backdrop-blur">
                                {{ $institution->type ?? 'Lembaga' }}
                            </span>

                            <h3 class="mt-4 text-3xl font-black">
                                {{ $institution->name }}
                            </h3>
                        </div>
                    </div>

                    <div class="p-6">
                        <p class="line-clamp-2 leading-7 text-slate-600">
                            {{ $institution->short_description ?? 'Belum ada deskripsi singkat.' }}
                        </p>

                        <div class="mt-5 flex flex-wrap gap-3">
                            @if ($institution->is_active)
                                <span class="rounded-full bg-emerald-100 px-4 py-2 text-sm font-black text-emerald-700">
                                    Aktif
                                </span>
                            @else
                                <span class="rounded-full bg-yellow-100 px-4 py-2 text-sm font-black text-yellow-700">
                                    Nonaktif
                                </span>
                            @endif

                            <span class="rounded-full bg-lime-100 px-4 py-2 text-sm font-black text-emerald-700">
                                /lembaga/{{ $institution->slug }}
                            </span>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('admin.institutions.edit', $institution) }}"
                               class="rounded-full bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-emerald-600/20">
                                Edit
                            </a>

                            <a href="/lembaga/{{ $institution->slug }}"
                               target="_blank"
                               class="rounded-full bg-emerald-100 px-5 py-3 text-sm font-black text-emerald-700">
                                Lihat
                            </a>

                            <form action="{{ route('admin.institutions.destroy', $institution) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus lembaga ini?')">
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
            {{ $institutions->links() }}
        </div>
    @else
        <div class="rounded-[2rem] bg-emerald-50 p-12 text-center">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-white text-4xl shadow-lg">
                🏫
            </div>

            <h3 class="mt-5 text-2xl font-black text-slate-900">
                Belum ada lembaga
            </h3>

            <p class="mt-2 text-slate-500">
                Tambahkan lembaga pertama seperti RA, Madrasah Diniyah, Majelis Taklim, TK, MI, atau SMP.
            </p>

            <a href="{{ route('admin.institutions.create') }}"
               class="mt-6 inline-flex rounded-full bg-emerald-600 px-7 py-4 font-black text-white shadow-lg shadow-emerald-600/20">
                + Tambah Lembaga
            </a>
        </div>
    @endif
</div>
@endsection