@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                🏛️ Profil Yayasan
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                Tentang Yayasan
            </h1>

            <p class="mt-3 text-slate-600">
                Kelola sejarah, visi misi, legalitas, struktur organisasi, program kerja, dan sambutan pimpinan.
            </p>
        </div>

        <a href="/tentang-yayasan"
           target="_blank"
           class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-7 py-4 font-black text-white shadow-xl shadow-emerald-600/25">
            Lihat Halaman →
        </a>
    </div>
</div>

@if (session('success'))
    <div class="mt-6 rounded-3xl border border-emerald-100 bg-emerald-100 px-6 py-5 font-black text-emerald-700 shadow-lg shadow-emerald-900/5">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('admin.foundation-profile.update') }}"
      method="POST"
      enctype="multipart/form-data"
      class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div class="mb-6 rounded-3xl bg-red-100 px-6 py-5 font-black text-red-700">
            Mohon periksa kembali data profil yayasan.
        </div>
    @endif

    <div class="grid gap-6">
        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Sejarah Yayasan
            </label>

            <textarea name="history"
                      rows="7"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                      placeholder="Tuliskan sejarah berdirinya yayasan">{{ old('history', $profile->history) }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Visi
            </label>

            <textarea name="vision"
                      rows="4"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                      placeholder="Tuliskan visi yayasan">{{ old('vision', $profile->vision) }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Misi
            </label>

            <textarea name="mission"
                      rows="6"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                      placeholder="Tuliskan misi yayasan">{{ old('mission', $profile->mission) }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Struktur Organisasi
            </label>

            <textarea name="organization_structure"
                      rows="6"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                      placeholder="Contoh: Ketua Yayasan, Sekretaris, Bendahara, Kepala RA, Kepala Madrasah">{{ old('organization_structure', $profile->organization_structure) }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Legalitas Yayasan
            </label>

            <textarea name="legality"
                      rows="5"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                      placeholder="Tuliskan nomor SK, akta notaris, izin operasional, NPSN, dll">{{ old('legality', $profile->legality) }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Program Kerja
            </label>

            <textarea name="work_program"
                      rows="6"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                      placeholder="Tuliskan program kerja yayasan">{{ old('work_program', $profile->work_program) }}</textarea>
        </div>

        <div class="rounded-[2rem] border border-emerald-100 bg-emerald-50 p-6">
            <h2 class="text-2xl font-black text-slate-900">
                Sambutan Pimpinan
            </h2>

            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-black text-slate-700">
                        Nama Pimpinan
                    </label>

                    <input type="text"
                           name="leader_name"
                           value="{{ old('leader_name', $profile->leader_name) }}"
                           class="w-full rounded-2xl border border-emerald-100 bg-white px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500"
                           placeholder="Nama Ketua Yayasan">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-black text-slate-700">
                        Jabatan
                    </label>

                    <input type="text"
                           name="leader_position"
                           value="{{ old('leader_position', $profile->leader_position) }}"
                           class="w-full rounded-2xl border border-emerald-100 bg-white px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500"
                           placeholder="Ketua Yayasan">
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm font-black text-slate-700">
                        Isi Sambutan
                    </label>

                    <textarea name="leader_greeting"
                              rows="7"
                              class="w-full rounded-2xl border border-emerald-100 bg-white px-5 py-4 font-medium leading-8 text-slate-900 outline-none transition focus:border-emerald-500"
                              placeholder="Tuliskan sambutan pimpinan yayasan">{{ old('leader_greeting', $profile->leader_greeting) }}</textarea>
                </div>

                @if ($profile->leader_photo)
                    <div>
                        <label class="mb-2 block text-sm font-black text-slate-700">
                            Foto Saat Ini
                        </label>

                        <img src="{{ asset($profile->leader_photo) }}"
                             class="h-56 w-full rounded-[2rem] object-cover shadow-xl shadow-emerald-900/10">
                    </div>
                @endif

                <div>
                    <label class="mb-2 block text-sm font-black text-slate-700">
                        Foto Pimpinan
                    </label>

                    <input type="file"
                           name="leader_photo"
                           accept="image/*"
                           class="w-full rounded-2xl border border-emerald-100 bg-white px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500">
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 flex flex-col gap-4 md:flex-row">
        <button type="submit"
                class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
            Simpan Profil Yayasan
        </button>

        <a href="{{ route('admin.dashboard') }}"
           class="rounded-full bg-emerald-100 px-8 py-4 text-center font-black text-emerald-700">
            Batal
        </a>
    </div>
</form>
@endsection