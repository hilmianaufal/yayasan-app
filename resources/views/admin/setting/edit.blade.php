@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                ⚙️ Setting Website
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                Identitas Yayasan
            </h1>

            <p class="mt-3 text-slate-600">
                Kelola nama yayasan, kontak, logo, alamat, maps, dan media sosial.
            </p>
        </div>

        <a href="/"
           target="_blank"
           class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-7 py-4 font-black text-white shadow-xl shadow-emerald-600/25">
            Lihat Website →
        </a>
    </div>
</div>

@if (session('success'))
    <div class="mt-6 rounded-3xl border border-emerald-100 bg-emerald-100 px-6 py-5 font-black text-emerald-700 shadow-lg shadow-emerald-900/5">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('admin.settings.update') }}"
      method="POST"
      enctype="multipart/form-data"
      class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div class="mb-6 rounded-3xl bg-red-100 px-6 py-5 font-black text-red-700">
            Mohon periksa kembali form setting website.
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Logo Saat Ini
            </label>

            <div class="rounded-[2rem] border border-emerald-100 bg-emerald-50 p-6">
                @if ($setting->logo)
                    <img src="{{ asset($setting->logo) }}"
                         class="h-28 w-28 rounded-3xl object-cover shadow-xl">
                @else
                    <div class="flex h-28 w-28 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-600 to-lime-500 text-4xl font-black text-white shadow-xl">
                        Y
                    </div>
                @endif
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Nama Website / Yayasan
            </label>

            <input type="text"
                   name="site_name"
                   value="{{ old('site_name', $setting->site_name) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white">

            @error('site_name')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Tagline
            </label>

            <input type="text"
                   name="tagline"
                   value="{{ old('tagline', $setting->tagline) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="Contoh: Pendidikan, Dakwah & Sosial">

            @error('tagline')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Ganti Logo
            </label>

            <input type="file"
                   name="logo"
                   accept="image/*"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white">

            @error('logo')
                <p class="mt-2 text-sm font-bold text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Email
            </label>

            <input type="email"
                   name="email"
                   value="{{ old('email', $setting->email) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="info@yayasan.sch.id">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Telepon
            </label>

            <input type="text"
                   name="phone"
                   value="{{ old('phone', $setting->phone) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="021xxxx">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                WhatsApp
            </label>

            <input type="text"
                   name="whatsapp"
                   value="{{ old('whatsapp', $setting->whatsapp) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="6281234567890">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Instagram
            </label>

            <input type="text"
                   name="instagram"
                   value="{{ old('instagram', $setting->instagram) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="https://instagram.com/...">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Facebook
            </label>

            <input type="text"
                   name="facebook"
                   value="{{ old('facebook', $setting->facebook) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="https://facebook.com/...">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                YouTube
            </label>

            <input type="text"
                   name="youtube"
                   value="{{ old('youtube', $setting->youtube) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                   placeholder="https://youtube.com/...">
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Alamat
            </label>

            <textarea name="address"
                      rows="4"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                      placeholder="Alamat lengkap yayasan">{{ old('address', $setting->address) }}</textarea>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Google Maps Embed
            </label>

            <textarea name="maps_embed"
                      rows="5"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-mono text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white"
                      placeholder="Tempel kode iframe Google Maps di sini">{{ old('maps_embed', $setting->maps_embed) }}</textarea>
        </div>
    </div>

    <div class="mt-8 flex flex-col gap-4 md:flex-row">
        <button type="submit"
                class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
            Simpan Setting
        </button>

        <a href="{{ route('admin.dashboard') }}"
           class="rounded-full bg-emerald-100 px-8 py-4 text-center font-black text-emerald-700">
            Batal
        </a>
    </div>
</form>
@endsection