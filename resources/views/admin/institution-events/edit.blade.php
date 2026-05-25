@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                ✏️ Edit Agenda
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                {{ $event->title }}
            </h1>

            <p class="mt-3 text-slate-600">
                Perbarui jadwal ujian, libur, kegiatan santri, pengajian, atau event.
            </p>
        </div>

        <a href="{{ route('admin.institution-events.index') }}"
           class="rounded-full bg-emerald-100 px-7 py-4 font-black text-emerald-700">
            ← Kembali
        </a>
    </div>
</div>

<form action="{{ route('admin.institution-events.update', $event) }}"
      method="POST"
      enctype="multipart/form-data"
      class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div class="mb-6 rounded-3xl bg-red-100 px-6 py-5 font-black text-red-700">
            Mohon periksa kembali data agenda.
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        @if ($event->poster)
            <div class="lg:col-span-2">
                <label class="mb-2 block text-sm font-black text-slate-700">
                    Poster Saat Ini
                </label>

                <img src="{{ asset($event->poster) }}"
                     class="h-72 w-full rounded-[2rem] object-cover shadow-xl shadow-emerald-900/10">
            </div>
        @endif

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Lembaga
            </label>

            <select name="institution_id"
                    class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
                <option value="">Agenda Umum Yayasan</option>

                @foreach ($institutions as $institution)
                    <option value="{{ $institution->id }}"
                        @selected(old('institution_id', $event->institution_id) == $institution->id)>
                        {{ $institution->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Judul Agenda
            </label>

            <input type="text"
                   name="title"
                   value="{{ old('title', $event->title) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Kategori
            </label>

            <input type="text"
                   name="category"
                   value="{{ old('category', $event->category) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Tanggal Kegiatan
            </label>

            <input type="date"
                   name="event_date"
                   value="{{ old('event_date', optional($event->event_date)->format('Y-m-d')) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Jam Mulai
            </label>

            <input type="time"
                   name="start_time"
                   value="{{ old('start_time', $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Jam Selesai
            </label>

            <input type="time"
                   name="end_time"
                   value="{{ old('end_time', $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('H:i') : '') }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Lokasi
            </label>

            <input type="text"
                   name="location"
                   value="{{ old('location', $event->location) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Deskripsi
            </label>

            <textarea name="description"
                      rows="5"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">{{ old('description', $event->description) }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Ganti Poster
            </label>

            <input type="file"
                   name="poster"
                   accept="image/*"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Status
            </label>

            <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       @checked(old('is_active', $event->is_active))
                       class="h-5 w-5 rounded border-emerald-300 text-emerald-600">

                <span class="font-black text-slate-700">
                    Tampilkan agenda
                </span>
            </label>
        </div>
    </div>

    <div class="mt-8 flex flex-col gap-4 md:flex-row">
        <button type="submit"
                class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.institution-events.index') }}"
           class="rounded-full bg-emerald-100 px-8 py-4 text-center font-black text-emerald-700">
            Batal
        </a>
    </div>
</form>
@endsection