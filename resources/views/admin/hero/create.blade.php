@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                🎞️ Tambah Hero Slide
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                Buat Banner Baru
            </h1>

            <p class="mt-3 text-slate-600">
                Upload banner utama untuk halaman homepage.
            </p>
        </div>

        <a href="{{ route('admin.hero.index') }}"
           class="rounded-full bg-emerald-100 px-7 py-4 font-black text-emerald-700">
            ← Kembali
        </a>
    </div>
</div>

<form action="{{ route('admin.hero.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @csrf

    @if ($errors->any())
        <div class="mb-6 rounded-3xl bg-red-100 px-6 py-5 font-black text-red-700">
            Mohon periksa kembali form hero slide.
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Judul Hero
            </label>

            <input type="text"
                   name="title"
                   value="{{ old('title') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="Contoh: Membangun Generasi Qurani dan Berakhlak">

            @error('title')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Subjudul
            </label>

            <textarea name="subtitle"
                      rows="4"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                      placeholder="Tuliskan deskripsi singkat banner">{{ old('subtitle') }}</textarea>

            @error('subtitle')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Teks Tombol
            </label>

            <input type="text"
                   name="button_text"
                   value="{{ old('button_text') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="Contoh: Daftar PPDB">

            @error('button_text')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Link Tombol
            </label>

            <input type="text"
                   name="button_link"
                   value="{{ old('button_link', '/ppdb') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="/ppdb">

            @error('button_link')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Status
            </label>

            <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       checked
                       class="h-5 w-5 rounded border-emerald-300 text-emerald-600">

                <span class="font-black text-slate-700">
                    Aktifkan slide
                </span>
            </label>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Gambar Banner
            </label>

            <input type="file"
                   name="image"
                   accept="image/*"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white">

            @error('image')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mt-8 flex flex-col gap-4 md:flex-row">
        <button type="submit"
                class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
            Simpan Slide
        </button>

        <a href="{{ route('admin.hero.index') }}"
           class="rounded-full bg-emerald-100 px-8 py-4 text-center font-black text-emerald-700">
            Batal
        </a>
    </div>
</form>
@endsection