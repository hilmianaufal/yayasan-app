@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                ✏️ Edit File
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                {{ $download->title }}
            </h1>

            <p class="mt-3 text-slate-600">
                Perbarui file download center.
            </p>
        </div>

        <a href="{{ route('admin.downloads.index') }}"
           class="rounded-full bg-emerald-100 px-7 py-4 font-black text-emerald-700">
            ← Kembali
        </a>
    </div>
</div>

<form action="{{ route('admin.downloads.update', $download) }}"
      method="POST"
      enctype="multipart/form-data"
      class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @csrf
    @method('PUT')

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="lg:col-span-2 rounded-[2rem] bg-emerald-50 p-6">
            <p class="text-sm font-black text-emerald-700">File Saat Ini</p>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <span class="rounded-full bg-white px-4 py-2 text-sm font-black text-slate-700">
                    {{ $download->file_type ?? '-' }}
                </span>

                <span class="rounded-full bg-white px-4 py-2 text-sm font-black text-slate-700">
                    {{ number_format(($download->file_size ?? 0) / 1024 / 1024, 2) }} MB
                </span>

                <a href="{{ asset($download->file) }}"
                   target="_blank"
                   class="rounded-full bg-emerald-600 px-5 py-2 text-sm font-black text-white">
                    Lihat File
                </a>
            </div>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Judul File
            </label>

            <input type="text"
                   name="title"
                   value="{{ old('title', $download->title) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Kategori
            </label>

            <select name="category"
                    class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
                @foreach (['Brosur', 'Kalender Akademik', 'Formulir', 'Jadwal Pelajaran', 'Surat Edaran', 'Lainnya'] as $category)
                    <option value="{{ $category }}" @selected(old('category', $download->category) == $category)>
                        {{ $category }}
                    </option>
                @endforeach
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
                       @checked(old('is_active', $download->is_active))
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
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">{{ old('description', $download->description) }}</textarea>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Ganti File
            </label>

            <input type="file"
                   name="file"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">

            <p class="mt-2 text-sm font-semibold text-slate-500">
                Kosongkan jika tidak ingin mengganti file.
            </p>
        </div>
    </div>

    <div class="mt-8 flex flex-col gap-4 md:flex-row">
        <button type="submit"
                class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.downloads.index') }}"
           class="rounded-full bg-emerald-100 px-8 py-4 text-center font-black text-emerald-700">
            Batal
        </a>
    </div>
</form>
@endsection