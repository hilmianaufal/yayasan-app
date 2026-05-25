@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                🏫 Tambah Lembaga
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                Buat Halaman Lembaga
            </h1>

            <p class="mt-3 text-slate-600">
                Isi profil, visi misi, program, prestasi, jadwal, kontak, logo, dan cover lembaga.
            </p>
        </div>

        <a href="{{ route('admin.institutions.index') }}"
           class="rounded-full bg-emerald-100 px-7 py-4 font-black text-emerald-700">
            ← Kembali
        </a>
    </div>
</div>

<form action="{{ route('admin.institutions.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @csrf

    @if ($errors->any())
        <div class="mb-6 rounded-3xl bg-red-100 px-6 py-5 font-black text-red-700">
            Mohon periksa kembali data lembaga.
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Nama Lembaga
            </label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                   placeholder="Contoh: RA Al-Barokah">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Jenis Lembaga
            </label>
            <input type="text" name="type" value="{{ old('type') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                   placeholder="RA / Madrasah Diniyah / Majelis Taklim / TK / MI / SMP">
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Deskripsi Singkat
            </label>
            <textarea name="short_description" rows="3"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                      placeholder="Ringkasan pendek tentang lembaga">{{ old('short_description') }}</textarea>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">Profil</label>
            <textarea name="profile" rows="6"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">{{ old('profile') }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">Visi</label>
            <textarea name="vision" rows="5"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">{{ old('vision') }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">Misi</label>
            <textarea name="mission" rows="5"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">{{ old('mission') }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">Program Unggulan</label>
            <textarea name="featured_programs" rows="6"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                      placeholder="Satu program per baris">{{ old('featured_programs') }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">Prestasi</label>
            <textarea name="achievements" rows="6"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                      placeholder="Satu prestasi per baris">{{ old('achievements') }}</textarea>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">Jadwal Kegiatan</label>
            <textarea name="activity_schedule" rows="5"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                      placeholder="Contoh: Senin-Kamis 15.30-17.00">{{ old('activity_schedule') }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">Telepon</label>
            <input type="text" name="phone" value="{{ old('phone') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">WhatsApp</label>
            <input type="text" name="whatsapp" value="{{ old('whatsapp') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                   placeholder="6281234567890">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">Status</label>
            <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4">
                <input type="checkbox" name="is_active" value="1" checked
                       class="h-5 w-5 rounded border-emerald-300 text-emerald-600">
                <span class="font-black text-slate-700">Aktifkan halaman lembaga</span>
            </label>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">Alamat</label>
            <textarea name="address" rows="4"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">{{ old('address') }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">Logo Lembaga</label>
            <input type="file" name="logo" accept="image/*"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">Cover Lembaga</label>
            <input type="file" name="cover_image" accept="image/*"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>
    </div>

    <div class="mt-8 flex flex-col gap-4 md:flex-row">
        <button type="submit"
                class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
            Simpan Lembaga
        </button>

        <a href="{{ route('admin.institutions.index') }}"
           class="rounded-full bg-emerald-100 px-8 py-4 text-center font-black text-emerald-700">
            Batal
        </a>
    </div>
</form>
@endsection