@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                🖼️ Tambah Galeri
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                Upload Foto Kegiatan
            </h1>

            <p class="mt-3 text-slate-600">
                Tambahkan dokumentasi kegiatan yayasan ke halaman galeri.
            </p>
        </div>

        <a href="{{ route('admin.gallery.index') }}"
           class="rounded-full bg-emerald-100 px-7 py-4 font-black text-emerald-700">
            ← Kembali
        </a>
    </div>
</div>

<form action="{{ route('admin.gallery.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @csrf

    @if ($errors->any())
        <div class="mb-6 rounded-3xl bg-red-100 px-6 py-5 font-black text-red-700">
            Mohon periksa kembali form galeri.
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Judul Foto
            </label>

            <input type="text"
                   name="title"
                   value="{{ old('title') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="Contoh: Kajian Akbar Maulid Nabi">

            @error('title')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>
        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Hubungkan ke Lembaga
            </label>

            <select name="institution_id"
                    class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
                <option value="">Galeri Umum Yayasan</option>

                @foreach ($institutions as $institution)
                    <option value="{{ $institution->id }}"
                        @selected(old('institution_id', $gallery->institution_id ?? null) == $institution->id)>
                        {{ $institution->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Kategori
            </label>

            <input type="text"
                   name="category"
                   value="{{ old('category') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="Majelis Taklim / RA / Madrasah / Sosial">

            @error('category')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Status Publikasi
            </label>

            <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4">
                <input type="checkbox"
                       name="is_published"
                       value="1"
                       checked
                       class="h-5 w-5 rounded border-emerald-300 text-emerald-600">

                <span class="font-black text-slate-700">
                    Tampilkan di website
                </span>
            </label>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Upload Foto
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
            Simpan Foto
        </button>

        <a href="{{ route('admin.gallery.index') }}"
           class="rounded-full bg-emerald-100 px-8 py-4 text-center font-black text-emerald-700">
            Batal
        </a>
    </div>
</form>
@endsection