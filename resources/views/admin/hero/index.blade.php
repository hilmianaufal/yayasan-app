@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                🎞️ Hero Slider
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                Banner Homepage
            </h1>

            <p class="mt-3 text-slate-600">
                Kelola slide utama yang tampil di halaman beranda.
            </p>
        </div>

        <a href="{{ route('admin.hero.create') }}"
           class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-7 py-4 text-center font-black text-white shadow-xl shadow-emerald-600/25">
            + Tambah Slide
        </a>
    </div>
</div>

@if (session('success'))
    <div class="mt-6 rounded-3xl border border-emerald-100 bg-emerald-100 px-6 py-5 font-black text-emerald-700 shadow-lg shadow-emerald-900/5">
        {{ session('success') }}
    </div>
@endif

<div class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @if ($slides->count())
        <div class="grid gap-6 xl:grid-cols-2">
            @foreach ($slides as $slide)
                <div class="admin-row overflow-hidden rounded-[2rem] border border-emerald-100 bg-white shadow-xl shadow-emerald-900/5">
                    <div class="relative h-72 overflow-hidden bg-emerald-100">
                        <img src="{{ asset($slide->image) }}"
                             class="h-full w-full object-cover">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>

                        <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                            <span class="rounded-full bg-white/20 px-4 py-2 text-xs font-black backdrop-blur">
                                {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>

                            <h3 class="mt-4 text-2xl font-black">
                                {{ $slide->title }}
                            </h3>

                            <p class="mt-2 line-clamp-2 text-sm text-white/80">
                                {{ $slide->subtitle }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between gap-4 p-6 md:flex-row md:items-center">
                        <div>
                            <p class="text-sm font-black text-emerald-700">
                                Tombol CTA
                            </p>

                            <p class="mt-1 text-slate-600">
                                {{ $slide->button_text ?? '-' }} → {{ $slide->button_link ?? '-' }}
                            </p>
                        </div>

                        <div class="flex gap-3">
                            <a href="{{ route('admin.hero.edit', $slide) }}"
                               class="rounded-full bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-emerald-600/20">
                                Edit
                            </a>

                            <form action="{{ route('admin.hero.destroy', $slide) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus slide ini?')">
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
            {{ $slides->links() }}
        </div>
    @else
        <div class="rounded-[2rem] bg-emerald-50 p-12 text-center">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-white text-4xl shadow-lg">
                🎞️
            </div>

            <h3 class="mt-5 text-2xl font-black text-slate-900">
                Belum ada hero slide
            </h3>

            <p class="mt-2 text-slate-500">
                Tambahkan slide pertama untuk membuat homepage lebih hidup.
            </p>

            <a href="{{ route('admin.hero.create') }}"
               class="mt-6 inline-flex rounded-full bg-emerald-600 px-7 py-4 font-black text-white shadow-lg shadow-emerald-600/20">
                + Tambah Slide
            </a>
        </div>
    @endif
</div>
@endsection