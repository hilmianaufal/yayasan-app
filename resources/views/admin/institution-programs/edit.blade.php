@extends('layouts.admin.app')

@section('admin-content')
<div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
    <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
        <div>
            <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                ✏️ Edit Program
            </div>

            <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">
                {{ $program->title }}
            </h1>

            <p class="mt-3 text-slate-600">
                Perbarui program unggulan lembaga.
            </p>
        </div>

        <a href="{{ route('admin.institution-programs.index') }}"
           class="rounded-full bg-emerald-100 px-7 py-4 font-black text-emerald-700">
            ← Kembali
        </a>
    </div>
</div>

<form action="{{ route('admin.institution-programs.update', $program) }}"
      method="POST"
      class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div class="mb-6 rounded-3xl bg-red-100 px-6 py-5 font-black text-red-700">
            Mohon periksa kembali data program.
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
                    <option value="{{ $institution->id }}"
                        @selected(old('institution_id', $program->institution_id) == $institution->id)>
                        {{ $institution->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Judul Program
            </label>

            <input type="text"
                   name="title"
                   value="{{ old('title', $program->title) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">
        </div>

        <div>
            <label class="mb-2 block text-sm font-black text-slate-700">
                Icon Emoji
            </label>

            <input type="text"
                   name="icon"
                   value="{{ old('icon', $program->icon) }}"
                   class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none focus:border-emerald-500 focus:bg-white"
                   placeholder="⭐ / 📖 / 🕌 / 🎓">
        </div>

        <div class="lg:col-span-2">
            <label class="mb-2 block text-sm font-black text-slate-700">
                Deskripsi Program
            </label>

            <textarea name="description"
                      rows="6"
                      class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-medium leading-8 text-slate-900 outline-none focus:border-emerald-500 focus:bg-white">{{ old('description', $program->description) }}</textarea>
        </div>

        <div class="lg:col-span-2">
            <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       @checked(old('is_active', $program->is_active))
                       class="h-5 w-5 rounded border-emerald-300 text-emerald-600">

                <span class="font-black text-slate-700">
                    Aktifkan program
                </span>
            </label>
        </div>
    </div>

    <div class="mt-8 flex flex-col gap-4 md:flex-row">
        <button type="submit"
                class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.institution-programs.index') }}"
           class="rounded-full bg-emerald-100 px-8 py-4 text-center font-black text-emerald-700">
            Batal
        </a>
    </div>
</form>
@endsection