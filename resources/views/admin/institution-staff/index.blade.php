@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                👨‍🏫 Guru & Staff
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                Data Guru / Staff
            </h1>

            <p class="mt-3 text-slate-600">
                Kelola guru, ustadz, kepala lembaga, dan staff setiap lembaga.
            </p>
        </div>

        <a href="{{ route('admin.institution-staff.create') }}"
           class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-7 py-4 text-center font-black text-white shadow-xl shadow-emerald-600/25">
            + Tambah Staff
        </a>
    </div>
</div>

@if (session('success'))
    <div class="mt-6 rounded-3xl border border-emerald-100 bg-emerald-100 px-6 py-5 font-black text-emerald-700 shadow-lg shadow-emerald-900/5">
        {{ session('success') }}
    </div>
@endif

<div class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @if ($staff->count())
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($staff as $item)
                <div class="admin-row overflow-hidden rounded-[2rem] border border-emerald-100 bg-white shadow-xl shadow-emerald-900/5 transition hover:-translate-y-2 hover:shadow-2xl">
                    <div class="relative h-72 overflow-hidden bg-emerald-100">
                        @if ($item->photo)
                            <img src="{{ asset($item->photo) }}"
                                 class="h-full w-full object-cover transition duration-500 hover:scale-110">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-emerald-600 to-lime-500 text-7xl text-white">
                                👨‍🏫
                            </div>
                        @endif

                        <div class="absolute left-5 top-5">
                            @if ($item->is_active)
                                <span class="rounded-full bg-emerald-100 px-4 py-2 text-xs font-black text-emerald-700 shadow">
                                    Aktif
                                </span>
                            @else
                                <span class="rounded-full bg-yellow-100 px-4 py-2 text-xs font-black text-yellow-700 shadow">
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-6">
                        <span class="rounded-full bg-lime-100 px-4 py-2 text-xs font-black text-emerald-700">
                            {{ $item->institution?->name ?? '-' }}
                        </span>

                        <h3 class="mt-5 text-2xl font-black text-slate-900">
                            {{ $item->name }}
                        </h3>

                        <p class="mt-2 font-bold text-emerald-600">
                            {{ $item->position ?? 'Staff Lembaga' }}
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $item->subject ?? 'Bidang belum diisi' }}
                        </p>

                        <p class="mt-4 line-clamp-3 leading-7 text-slate-600">
                            {{ $item->bio ?? 'Belum ada deskripsi.' }}
                        </p>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('admin.institution-staff.edit', $item) }}"
                               class="rounded-full bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-emerald-600/20">
                                Edit
                            </a>

                            <form action="{{ route('admin.institution-staff.destroy', $item) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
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
            {{ $staff->links() }}
        </div>
    @else
        <div class="rounded-[2rem] bg-emerald-50 p-12 text-center">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-white text-4xl shadow-lg">
                👨‍🏫
            </div>

            <h3 class="mt-5 text-2xl font-black text-slate-900">
                Belum ada guru / staff
            </h3>

            <p class="mt-2 text-slate-500">
                Tambahkan data guru atau staff pertama untuk masing-masing lembaga.
            </p>

            <a href="{{ route('admin.institution-staff.create') }}"
               class="mt-6 inline-flex rounded-full bg-emerald-600 px-7 py-4 font-black text-white shadow-lg shadow-emerald-600/20">
                + Tambah Staff
            </a>
        </div>
    @endif
</div>
@endsection