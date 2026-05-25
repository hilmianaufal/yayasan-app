@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                📥 Upload File
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                Tambah File Download
            </h1>

            <p class="mt-3 text-slate-600">
                Upload brosur, formulir, jadwal pelajaran, kalender akademik, atau file lainnya.
            </p>
        </div>

        <a href="{{ route('admin.downloads.index') }}"
           class="rounded-full bg-emerald-100 px-7 py-4 font-black text-emerald-700">
            ← Kembali
        </a>
    </div>
</div>

<form action="{{ route('admin.downloads.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @csrf

    @if ($errors->any())
        <div class="mb-6 rounded-3xl bg-red-100 px-6 py-5 font-black text-red-700">
            Mohon periksa kembali data file.
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Judul File
            </label>

            <input type="text"
                   name="title"
                   value="{{ old('title') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                   placeholder="Contoh: Brosur PPDB Tahun 2026">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Kategori
            </label>

            <select name="category"
                    class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
                <option value="">Pilih Kategori</option>
                <option value="Brosur" @selected(old('category') == 'Brosur')>Brosur</option>
                <option value="Kalender Akademik" @selected(old('category') == 'Kalender Akademik')>Kalender Akademik</option>
                <option value="Formulir" @selected(old('category') == 'Formulir')>Formulir</option>
                <option value="Jadwal Pelajaran" @selected(old('category') == 'Jadwal Pelajaran')>Jadwal Pelajaran</option>
                <option value="Surat Edaran" @selected(old('category') == 'Surat Edaran')>Surat Edaran</option>
                <option value="Lainnya" @selected(old('category') == 'Lainnya')>Lainnya</option>
            </select>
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
                    Tampilkan di website
                </span>
            </label>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Deskripsi
            </label>

            <textarea name="description"
                      rows="5"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                      placeholder="Deskripsi singkat tentang file">{{ old('description') }}</textarea>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Upload File
            </label>

            <input type="file"
                   name="file"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">

            <p class="mt-2 text-sm font-semibold text-slate-500">
                Format: PDF, Word, Excel, PowerPoint, gambar, atau ZIP. Maksimal 10MB.
            </p>
        </div>
    </div>

    <div class="mt-8 flex flex-col gap-4 md:flex-row">
        <button type="submit"
                class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
            Upload File
        </button>

        <a href="{{ route('admin.downloads.index') }}"
           class="rounded-full bg-emerald-100 px-8 py-4 text-center font-black text-emerald-700">
            Batal
        </a>
    </div>
</form>
@endsection