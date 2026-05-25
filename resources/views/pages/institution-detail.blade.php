@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-lime-900 px-6 pt-40 pb-28 text-white">
    <div class="absolute -left-24 top-20 h-96 w-96 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-400/20 blur-3xl"></div>

    @if ($institution->cover_image)
        <img src="{{ asset($institution->cover_image) }}"
             class="absolute inset-0 h-full w-full object-cover opacity-25">
    @endif

    <div class="relative mx-auto max-w-7xl">
        <div class="max-w-4xl">
            <span class="page-badge rounded-full bg-white/10 px-5 py-2 text-sm font-bold text-emerald-100 backdrop-blur">
                {{ $institution->type ?? 'Lembaga Yayasan' }}
            </span>

            <div class="mt-8 flex flex-col gap-6 md:flex-row md:items-center">
                @if ($institution->logo)
                    <img src="{{ asset($institution->logo) }}"
                         class="h-24 w-24 rounded-[2rem] object-cover shadow-2xl">
                @else
                    <div class="flex h-24 w-24 items-center justify-center rounded-[2rem] bg-white/15 text-5xl backdrop-blur">
                        🏫
                    </div>
                @endif

                <div>
                    <h1 class="page-title text-5xl font-black leading-tight md:text-7xl">
                        {{ $institution->name }}
                    </h1>

                    <p class="page-text mt-4 max-w-2xl text-lg leading-8 text-emerald-100">
                        {{ $institution->short_description }}
                    </p>
                </div>
            </div>

            <div class="mt-10 flex flex-wrap gap-4">
                @if ($institution->whatsapp)
                    <a href="https://wa.me/{{ $institution->whatsapp }}"
                       target="_blank"
                       class="hero-button rounded-full bg-lime-300 px-8 py-4 font-black text-emerald-950 shadow-xl transition hover:-translate-y-1">
                        Hubungi WhatsApp
                    </a>
                @endif

                <a href="#profil"
                   class="hero-button rounded-full border border-white/30 px-8 py-4 font-black text-white backdrop-blur transition hover:-translate-y-1 hover:bg-white/10">
                    Lihat Profil
                </a>
            </div>
        </div>
    </div>
</section>

<section id="profil" class="bg-white px-6 py-24">
    <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-3">
        <div class="story-card rounded-[3rem] bg-emerald-50 p-10 shadow-xl shadow-emerald-900/5 lg:col-span-2">
            <span class="rounded-full bg-emerald-100 px-5 py-2 text-sm font-bold text-emerald-700">
                Profil Lembaga
            </span>

            <h2 class="mt-6 text-4xl font-black text-slate-900">
                Tentang {{ $institution->name }}
            </h2>

            <p class="mt-6 whitespace-pre-line text-lg leading-9 text-slate-600">
                {{ $institution->profile ?? 'Profil lembaga belum ditambahkan.' }}
            </p>
        </div>

        <div class="story-card rounded-[3rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-10 text-white shadow-xl shadow-emerald-900/20">
            <span class="rounded-full bg-white/15 px-5 py-2 text-sm font-bold text-emerald-50 backdrop-blur">
                Kontak
            </span>

            <div class="mt-8 space-y-5">
                <div>
                    <p class="text-sm font-bold text-emerald-100">Email</p>
                    <p class="mt-1 font-black">{{ $institution->email ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm font-bold text-emerald-100">Telepon</p>
                    <p class="mt-1 font-black">{{ $institution->phone ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm font-bold text-emerald-100">WhatsApp</p>
                    <p class="mt-1 font-black">{{ $institution->whatsapp ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm font-bold text-emerald-100">Alamat</p>
                    <p class="mt-1 whitespace-pre-line font-medium leading-7">
                        {{ $institution->address ?? '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-emerald-50 px-6 py-24">
    <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-2">
        <div class="about-card rounded-[3rem] bg-white p-10 shadow-xl shadow-emerald-900/5">
            <div class="text-5xl">🎯</div>
            <h2 class="mt-6 text-4xl font-black text-slate-900">
                Visi
            </h2>
            <p class="mt-6 whitespace-pre-line text-lg leading-9 text-slate-600">
                {{ $institution->vision ?? 'Visi belum ditambahkan.' }}
            </p>
        </div>

        <div class="about-card rounded-[3rem] bg-emerald-600 p-10 text-white shadow-xl shadow-emerald-900/20">
            <div class="text-5xl">🚀</div>
            <h2 class="mt-6 text-4xl font-black">
                Misi
            </h2>
            <p class="mt-6 whitespace-pre-line text-lg leading-9 text-emerald-50">
                {{ $institution->mission ?? 'Misi belum ditambahkan.' }}
            </p>
        </div>
    </div>
</section>

<section class="bg-white px-6 py-24">
    <div class="mx-auto max-w-7xl">
        <div class="mx-auto max-w-3xl text-center">
            <span class="section-badge rounded-full bg-emerald-100 px-5 py-2 text-sm font-bold text-emerald-700">
                Program & Prestasi
            </span>

            <h2 class="section-title mt-6 text-4xl font-black text-slate-900 md:text-6xl">
                Keunggulan
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    {{ $institution->name }}
                </span>
            </h2>

            <p class="mt-6 text-lg leading-8 text-slate-600">
                Program unggulan dan pencapaian terbaik lembaga.
            </p>
        </div>

        <div class="mt-16 grid gap-8 lg:grid-cols-2">

            {{-- PROGRAM --}}
            <div class="about-card rounded-[3rem] bg-emerald-50 p-8 shadow-xl shadow-emerald-900/5">
                <div class="flex items-center gap-4">
                    <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-600 to-lime-500 text-3xl text-white shadow-lg shadow-emerald-600/20">
                        ⭐
                    </div>

                    <div>
                        <h3 class="text-3xl font-black text-slate-900">
                            Program Unggulan
                        </h3>

                        <p class="mt-1 text-slate-500">
                            Program terbaik lembaga
                        </p>
                    </div>
                </div>

                <div class="mt-8 space-y-5">
                    @forelse ($institution->programs as $program)
                        <div class="rounded-[2rem] bg-white p-6 shadow-lg shadow-emerald-900/5 transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="flex items-start gap-4">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-600 to-lime-500 text-2xl text-white">
                                    {{ $program->icon ?? '⭐' }}
                                </div>

                                <div class="flex-1">
                                    <h4 class="text-xl font-black text-slate-900">
                                        {{ $program->title }}
                                    </h4>

                                    <p class="mt-2 leading-7 text-slate-600">
                                        {{ $program->description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-[2rem] bg-white p-8 text-center shadow-lg shadow-emerald-900/5">
                            <div class="text-5xl">⭐</div>

                            <h4 class="mt-4 text-xl font-black text-slate-900">
                                Belum ada program
                            </h4>

                            <p class="mt-2 text-slate-500">
                                Program unggulan belum ditambahkan.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- PRESTASI --}}
            <div class="about-card rounded-[3rem] bg-white p-8 shadow-xl shadow-emerald-900/5 border border-emerald-100">
                <div class="flex items-center gap-4">
                    <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-gradient-to-br from-yellow-400 to-orange-500 text-3xl text-white shadow-lg shadow-orange-500/20">
                        🏆
                    </div>

                    <div>
                        <h3 class="text-3xl font-black text-slate-900">
                            Prestasi
                        </h3>

                        <p class="mt-1 text-slate-500">
                            Pencapaian terbaik lembaga
                        </p>
                    </div>
                </div>

                <div class="mt-8 space-y-5">
                    @forelse ($institution->institutionAchievements as $achievement)
                        <div class="overflow-hidden rounded-[2rem] bg-emerald-50 shadow-lg shadow-emerald-900/5 transition hover:-translate-y-1 hover:shadow-xl">
                            @if ($achievement->photo)
                                <img src="{{ asset($achievement->photo) }}"
                                     class="h-52 w-full object-cover">
                            @endif

                            <div class="p-6">
                                <span class="inline-flex rounded-full bg-white px-4 py-2 text-xs font-black text-emerald-700 shadow-sm">
                                    {{ $achievement->level ?? 'Prestasi' }}

                                    @if ($achievement->year)
                                        • {{ $achievement->year }}
                                    @endif
                                </span>

                                <h4 class="mt-5 text-xl font-black text-slate-900">
                                    {{ $achievement->title }}
                                </h4>

                                <p class="mt-3 leading-7 text-slate-600">
                                    {{ $achievement->description }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-[2rem] bg-emerald-50 p-8 text-center shadow-lg shadow-emerald-900/5">
                            <div class="text-5xl">🏆</div>

                            <h4 class="mt-4 text-xl font-black text-slate-900">
                                Belum ada prestasi
                            </h4>

                            <p class="mt-2 text-slate-500">
                                Prestasi lembaga belum ditambahkan.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</section>

<section class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-lime-900 px-6 py-24 text-white">
    <div class="absolute -left-24 top-20 h-96 w-96 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-400/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl">

        <div class="mx-auto max-w-3xl text-center">
            <span class="rounded-full bg-white/10 px-5 py-2 text-sm font-bold text-emerald-100 backdrop-blur">
                Agenda & Kalender
            </span>

            <h2 class="mt-6 text-4xl font-black md:text-6xl">
                Kegiatan
                <span class="bg-gradient-to-r from-lime-300 to-emerald-200 bg-clip-text text-transparent">
                    {{ $institution->name }}
                </span>
            </h2>

            <p class="mt-6 text-lg leading-8 text-emerald-100">
                Jadwal kegiatan, pengajian, ujian, event, dan agenda lembaga.
            </p>
        </div>

        {{-- COUNTDOWN --}}
        @if ($nextEvent)
            @php
                $days = now()->startOfDay()->diffInDays($nextEvent->event_date->copy()->startOfDay(), false);
                $days = max((int) floor($days), 0);
            @endphp

            <div class="mt-16 overflow-hidden rounded-[3rem] bg-white/10 p-10 shadow-2xl backdrop-blur-2xl">
                <div class="grid gap-10 lg:grid-cols-2 lg:items-center">

                    <div>
                        <span class="rounded-full bg-lime-300 px-5 py-2 text-sm font-black text-emerald-950">
                            EVENT TERDEKAT
                        </span>

                        <h3 class="mt-6 text-4xl font-black leading-tight">
                            {{ $nextEvent->title }}
                        </h3>

                        <div class="mt-6 flex flex-wrap gap-3 text-sm font-bold text-emerald-100">
                            <span class="rounded-full bg-white/10 px-4 py-2 backdrop-blur">
                                📆 {{ $nextEvent->event_date->format('d M Y') }}
                            </span>

                            @if ($nextEvent->start_time)
                                <span class="rounded-full bg-white/10 px-4 py-2 backdrop-blur">
                                    🕒 {{ \Carbon\Carbon::parse($nextEvent->start_time)->format('H:i') }}
                                </span>
                            @endif

                            @if ($nextEvent->location)
                                <span class="rounded-full bg-white/10 px-4 py-2 backdrop-blur">
                                    📍 {{ $nextEvent->location }}
                                </span>
                            @endif
                        </div>

                        <p class="mt-6 max-w-2xl leading-8 text-emerald-100">
                            {{ $nextEvent->description }}
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div class="rounded-[2rem] bg-white/10 p-6 text-center backdrop-blur">
                            <div class="text-5xl font-black">
                                {{ $days }}
                            </div>
                            <div class="mt-2 text-sm font-bold text-emerald-100">
                                Hari Lagi
                            </div>
                        </div>

                        <div class="rounded-[2rem] bg-white/10 p-6 text-center backdrop-blur">
                            <div class="text-4xl font-black">
                                {{ $nextEvent->event_date->format('d') }}
                            </div>
                            <div class="mt-2 text-sm font-bold text-emerald-100">
                                Tanggal
                            </div>
                        </div>

                        <div class="rounded-[2rem] bg-white/10 p-6 text-center backdrop-blur">
                            <div class="text-4xl font-black">
                                {{ $nextEvent->event_date->format('M') }}
                            </div>
                            <div class="mt-2 text-sm font-bold text-emerald-100">
                                Bulan
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        @endif

        {{-- TIMELINE --}}
        <div class="mt-20">
            <div class="space-y-8">
                @forelse ($institution->events as $event)
                    <div class="group relative overflow-hidden rounded-[3rem] bg-white/10 p-8 shadow-2xl backdrop-blur-xl transition hover:-translate-y-1 hover:bg-white/15">
                        <div class="grid gap-8 lg:grid-cols-[220px_1fr]">

                            <div class="relative overflow-hidden rounded-[2rem] bg-white/10">
                                @if ($event->poster)
                                    <img src="{{ asset($event->poster) }}"
                                         class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                                @else
                                    <div class="flex h-full min-h-[220px] items-center justify-center text-7xl">
                                        📅
                                    </div>
                                @endif
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="rounded-full bg-lime-300 px-4 py-2 text-xs font-black text-emerald-950">
                                        {{ $event->category ?? 'Agenda' }}
                                    </span>

                                    <span class="rounded-full bg-white/10 px-4 py-2 text-xs font-black text-white">
                                        {{ $event->event_date->format('d M Y') }}
                                    </span>
                                </div>

                                <h3 class="mt-5 text-3xl font-black">
                                    {{ $event->title }}
                                </h3>

                                <div class="mt-5 flex flex-wrap gap-3 text-sm font-bold text-emerald-100">
                                    @if ($event->start_time)
                                        <span class="rounded-full bg-white/10 px-4 py-2">
                                            🕒
                                            {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }}

                                            @if ($event->end_time)
                                                - {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }}
                                            @endif
                                        </span>
                                    @endif

                                    @if ($event->location)
                                        <span class="rounded-full bg-white/10 px-4 py-2">
                                            📍 {{ $event->location }}
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-6 leading-8 text-emerald-100">
                                    {{ $event->description }}
                                </p>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="rounded-[3rem] bg-white/10 p-16 text-center backdrop-blur-xl">
                        <div class="text-7xl">
                            📅
                        </div>

                        <h3 class="mt-6 text-3xl font-black">
                            Belum ada agenda kegiatan
                        </h3>

                        <p class="mt-4 text-emerald-100">
                            Agenda lembaga akan tampil di sini.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</section>
<section class="bg-emerald-50 px-6 py-24">
    <div class="mx-auto max-w-7xl">
        <div class="mx-auto max-w-3xl text-center">
            <span class="section-badge rounded-full bg-white px-5 py-2 text-sm font-bold text-emerald-700 shadow-sm">
                Guru & Staff
            </span>

            <h2 class="section-title mt-6 text-4xl font-black text-slate-900 md:text-6xl">
                Tim Pengajar
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    {{ $institution->name }}
                </span>
            </h2>

            <p class="section-text mt-6 text-lg leading-8 text-slate-600">
                Tenaga pendidik dan pengelola yang mendukung kegiatan lembaga.
            </p>
        </div>

        <div class="mt-16 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($institution->staff as $staff)
                <div class="about-card overflow-hidden rounded-[2rem] bg-white shadow-xl shadow-emerald-900/5 transition hover:-translate-y-2 hover:shadow-2xl">
                    <div class="h-80 overflow-hidden bg-emerald-100">
                        @if ($staff->photo)
                            <img src="{{ asset($staff->photo) }}"
                                 class="h-full w-full object-cover transition duration-500 hover:scale-110">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-emerald-600 to-lime-500 text-7xl text-white">
                                👨‍🏫
                            </div>
                        @endif
                    </div>

                    <div class="p-8">
                        <span class="rounded-full bg-emerald-50 px-4 py-2 text-xs font-black text-emerald-700">
                            {{ $staff->position ?? 'Staff Lembaga' }}
                        </span>

                        <h3 class="mt-5 text-2xl font-black text-slate-900">
                            {{ $staff->name }}
                        </h3>

                        <p class="mt-2 font-bold text-emerald-600">
                            {{ $staff->subject ?? 'Bidang Lembaga' }}
                        </p>

                        <p class="mt-4 line-clamp-4 leading-7 text-slate-600">
                            {{ $staff->bio ?? 'Tenaga pendidik dan staff lembaga.' }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="rounded-[2rem] bg-white p-10 text-center shadow-xl shadow-emerald-900/5 md:col-span-2 lg:col-span-3">
                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-emerald-50 text-4xl">
                        👨‍🏫
                    </div>

                    <h3 class="mt-5 text-2xl font-black text-slate-900">
                        Belum ada data guru / staff
                    </h3>

                    <p class="mt-3 text-slate-600">
                        Data guru dan staff akan tampil setelah admin menambahkannya.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</section>
<section class="bg-white px-6 py-24">
    <div class="mx-auto max-w-7xl">
        <div class="mx-auto max-w-3xl text-center">
            <span class="section-badge rounded-full bg-emerald-100 px-5 py-2 text-sm font-bold text-emerald-700">
                Galeri Lembaga
            </span>

            <h2 class="section-title mt-6 text-4xl font-black text-slate-900 md:text-6xl">
                Dokumentasi
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Kegiatan
                </span>
            </h2>
        </div>

        <div class="mt-16 grid auto-rows-[240px] gap-6 md:grid-cols-3">
            @forelse ($institution->galleries as $gallery)
                <div class="gallery-item group relative overflow-hidden rounded-[2rem] shadow-xl shadow-emerald-900/10 {{ $loop->first ? 'md:col-span-2 md:row-span-2' : '' }}">
                    <img src="{{ asset($gallery->image) }}"
                         class="h-full w-full object-cover transition duration-700 group-hover:scale-110">

                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>

                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                        <span class="rounded-full bg-white/20 px-4 py-2 text-xs font-black backdrop-blur">
                            {{ $gallery->category ?? 'Kegiatan' }}
                        </span>

                        <h3 class="mt-4 text-2xl font-black">
                            {{ $gallery->title }}
                        </h3>
                    </div>
                </div>
            @empty
                <div class="rounded-[2rem] bg-emerald-50 p-10 text-center md:col-span-3">
                    <h3 class="text-2xl font-black text-slate-900">
                        Belum ada galeri lembaga
                    </h3>
                    <p class="mt-3 text-slate-600">
                        Dokumentasi kegiatan lembaga akan tampil di sini.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection 