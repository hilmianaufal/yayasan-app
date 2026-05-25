@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                👨‍🏫 Tambah Guru / Staff
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                Data Baru
            </h1>

            <p class="mt-3 text-slate-600">
                Tambahkan guru, ustadz, kepala lembaga, atau staff sesuai lembaga.
            </p>
        </div>

        <a href="{{ route('admin.institution-staff.index') }}"
           class="rounded-full bg-emerald-100 px-7 py-4 font-black text-emerald-700">
            ← Kembali
        </a>
    </div>
</div>

<form action="{{ route('admin.institution-staff.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @csrf

    @if ($errors->any())
        <div class="mb-6 rounded-3xl bg-red-100 px-6 py-5 font-black text-red-700">
            Mohon periksa kembali data guru / staff.
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Pilih Lembaga
            </label>

            <select name="institution_id"
                    class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
                <option value="">-- Pilih Lembaga --</option>
                @foreach ($institutions as $institution)
                    <option value="{{ $institution->id }}" @selected(old('institution_id') == $institution->id)>
                        {{ $institution->name }}
                    </option>
                @endforeach
            </select>

            @error('institution_id')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Nama Lengkap
            </label>

            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                   placeholder="Nama guru / staff">

            @error('name')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Jabatan
            </label>

            <input type="text"
                   name="position"
                   value="{{ old('position') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                   placeholder="Kepala RA / Guru / Ustadz / Staff">

            @error('position')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Mapel / Bidang
            </label>

            <input type="text"
                   name="subject"
                   value="{{ old('subject') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                   placeholder="Tahfidz / Fikih / Kelas RA / Administrasi">

            @error('subject')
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
                    Tampilkan di halaman lembaga
                </span>
            </label>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Bio Singkat
            </label>

            <textarea name="bio"
                      rows="5"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                      placeholder="Deskripsi singkat guru / staff">{{ old('bio') }}</textarea>

            @error('bio')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Foto
            </label>

            <input type="file"
                   name="photo"
                   accept="image/*"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">

            @error('photo')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mt-8 flex flex-col gap-4 md:flex-row">
        <button type="submit"
                class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
            Simpan Staff
        </button>

        <a href="{{ route('admin.institution-staff.index') }}"
           class="rounded-full bg-emerald-100 px-8 py-4 text-center font-black text-emerald-700">
            Batal
        </a>
    </div>
</form>
@endsection