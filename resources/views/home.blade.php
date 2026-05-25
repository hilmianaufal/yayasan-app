@extends('layouts.app')

@section('content')

<section class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 px-4 pb-20 pt-32 md:px-6 md:pt-40">
    <div class="absolute -left-32 top-20 h-[420px] w-[420px] rounded-full bg-emerald-300/30 blur-3xl"></div>
    <div class="absolute right-0 top-32 h-[520px] w-[520px] rounded-full bg-lime-300/30 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl gap-14 lg:grid-cols-2 lg:items-center">
        <div>
            <div class="hero-badge inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-white/80 px-5 py-2 text-sm font-black text-emerald-700 shadow-lg shadow-emerald-900/5 backdrop-blur">
                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-emerald-600 to-lime-500 text-white">
                    ✨
                </span>
                {{ $websiteSetting?->site_name ?? 'Yayasan Pendidikan Islam' }}
            </div>

            <h1 class="hero-title mt-7 max-w-4xl text-5xl font-black leading-tight tracking-tight text-slate-950 md:text-7xl">
                Membangun Generasi
                <span class="bg-gradient-to-r from-emerald-600 via-green-500 to-lime-500 bg-clip-text text-transparent">
                    Qurani, Cerdas & Berakhlak
                </span>
            </h1>

            <p class="hero-text mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                {{ $websiteSetting?->tagline ?? 'Website resmi yayasan yang menaungi berbagai lembaga pendidikan dan dakwah dengan pelayanan modern, profesional, dan terpercaya.' }}
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="/tentang-yayasan"
                   class="hero-button rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
                    Tentang Yayasan
                </a>

                <a href="#lembaga"
                   class="hero-button rounded-full border border-emerald-200 bg-white px-8 py-4 font-black text-emerald-700 shadow-lg shadow-emerald-900/5 transition hover:-translate-y-1 hover:bg-emerald-50">
                    Lihat Lembaga
                </a>
            </div>

            <div class="mt-12 grid max-w-xl grid-cols-3 gap-4">
                <div class="hero-card rounded-[2rem] border border-emerald-100 bg-white/80 p-5 text-center shadow-xl shadow-emerald-900/5 backdrop-blur">
                    <h3 class="text-3xl font-black text-emerald-600">
                        {{ $stats['institutions'] ?? 0 }}+
                    </h3>
                    <p class="mt-1 text-sm font-bold text-slate-500">Lembaga</p>
                </div>

                <div class="hero-card rounded-[2rem] border border-emerald-100 bg-white/80 p-5 text-center shadow-xl shadow-emerald-900/5 backdrop-blur">
                    <h3 class="text-3xl font-black text-emerald-600">
                        {{ $stats['students'] ?? 0 }}+
                    </h3>
                    <p class="mt-1 text-sm font-bold text-slate-500">Santri</p>
                </div>

                <div class="hero-card rounded-[2rem] border border-emerald-100 bg-white/80 p-5 text-center shadow-xl shadow-emerald-900/5 backdrop-blur">
                    <h3 class="text-3xl font-black text-emerald-600">
                        {{ $stats['staff'] ?? 0 }}+
                    </h3>
                    <p class="mt-1 text-sm font-bold text-slate-500">Pengajar</p>
                </div>
            </div>
        </div>

<div class="hero-visual relative flex items-center justify-center">

    {{-- BACKGROUND BLUR --}}
    <div class="absolute h-[420px] w-[420px] rounded-full bg-gradient-to-br from-emerald-300/40 to-lime-300/40 blur-3xl"></div>

    {{-- MAIN CONTAINER --}}
    <div class="relative w-full max-w-2xl rounded-[3rem] border border-white bg-white/60 p-8 shadow-2xl shadow-emerald-900/10 backdrop-blur-2xl">

        <div class="text-center">
            <span class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">
                Multi Lembaga
            </span>

            <h3 class="mt-5 text-3xl font-black text-slate-900 md:text-4xl">
                Lembaga Naungan Yayasan
            </h3>

            <p class="mt-4 text-slate-600">
                Pendidikan, dakwah, dan pembinaan Islam terintegrasi.
            </p>
        </div>

        {{-- LOGO GRID --}}
        <div class="mx-auto mt-10 grid max-w-xl grid-cols-2 gap-5">

            @forelse ($institutions->take(4) as $institution)

                <a href="{{ route('institutions.show', $institution) }}"
                   class="group relative overflow-hidden rounded-[2rem] border border-emerald-100 bg-white/80 p-5 text-center shadow-xl shadow-emerald-900/5 backdrop-blur transition duration-300 hover:-translate-y-2 hover:shadow-2xl">

                    {{-- GLOW --}}
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/0 to-lime-500/0 opacity-0 transition duration-300 group-hover:from-emerald-500/5 group-hover:to-lime-500/10 group-hover:opacity-100"></div>

                    <div class="relative">

                        {{-- LOGO --}}
                        @if ($institution->logo)
                            <img src="{{ asset($institution->logo) }}"
                                 class="mx-auto h-20 w-20 rounded-3xl border-4 border-white bg-white object-cover shadow-xl transition duration-300 group-hover:scale-110 md:h-24 md:w-24">
                        @else
                            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-600 to-lime-500 text-4xl text-white shadow-xl md:h-24 md:w-24">
                                🏫
                            </div>
                        @endif

                        {{-- NAME --}}
                        <h4 class="mt-5 line-clamp-2 text-sm font-black leading-6 text-slate-900 md:text-base">
                            {{ $institution->name }}
                        </h4>

                        {{-- TYPE --}}
                        <p class="mt-2 text-xs font-bold text-emerald-600">
                            {{ $institution->type ?? 'Lembaga' }}
                        </p>
                    </div>

                </a>

            @empty

                <div class="col-span-2 rounded-[2rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-10 text-center text-white md:col-span-4">
                    <div class="text-7xl">
                        🏫
                    </div>

                    <h3 class="mt-5 text-3xl font-black">
                        Belum ada lembaga
                    </h3>

                    <p class="mt-3 text-emerald-50">
                        Tambahkan data lembaga dari admin panel.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- BOTTOM INFO --}}
        <div class="mt-8 rounded-[2rem] bg-gradient-to-r from-emerald-600 to-lime-500 p-6 text-white shadow-xl shadow-emerald-600/20">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                <div>
                    <p class="text-sm font-black text-lime-100">
                        Sistem Terintegrasi
                    </p>

                    <h4 class="mt-2 text-2xl font-black">
                        Pendidikan & Dakwah Modern
                    </h4>
                </div>

                <div class="flex flex-wrap justify-center gap-3">
                    <span class="rounded-full bg-white/20 px-4 py-2 text-sm font-black backdrop-blur">
                        📖 Qurani
                    </span>

                    <span class="rounded-full bg-white/20 px-4 py-2 text-sm font-black backdrop-blur">
                        🕌 Islami
                    </span>

                    <span class="rounded-full bg-white/20 px-4 py-2 text-sm font-black backdrop-blur">
                        ✨ Modern
                    </span>
                </div>

            </div>
        </div>

    </div>

</div>
    </div>

    <div class="pointer-events-none absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-white to-transparent"></div>
</section>
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 px-4 pb-10 pt-28 md:min-h-screen md:px-6 md:pb-0 md:pt-36">
    <div class="absolute -left-24 top-32 h-72 w-72 rounded-full bg-emerald-300/30 blur-3xl"></div>
    <div class="absolute right-0 top-20 h-96 w-96 rounded-full bg-lime-300/30 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl">
        @if ($heroSlides->count())
            <div class="hero-slider relative overflow-hidden rounded-[2rem] bg-white/70 p-2 shadow-2xl shadow-emerald-900/10 backdrop-blur-xl md:rounded-[3rem] md:p-4">
                @foreach ($heroSlides as $slide)
                    <div class="hero-slide {{ $loop->first ? 'block' : 'hidden' }} relative h-[420px] overflow-hidden rounded-[1.7rem] md:min-h-[640px] md:h-auto md:rounded-[2.5rem]">
                        <img src="{{ asset($slide->image) }}"
                             class="absolute inset-0 h-full w-full object-cover">

                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/90 via-emerald-900/55 to-black/10 md:bg-gradient-to-r md:from-emerald-950/80 md:via-emerald-900/55 md:to-transparent"></div>

                        <div class="relative z-10 flex h-full max-w-3xl flex-col justify-end px-5 pb-14 pt-16 text-white md:min-h-[640px] md:justify-center md:px-16 md:py-20">
                            <span class="hero-badge w-fit rounded-full bg-white/15 px-4 py-2 text-[11px] font-bold text-emerald-50 backdrop-blur md:px-5 md:text-sm">
                                ✨ Yayasan Pendidikan, Dakwah & Sosial Islam
                            </span>

                            <h1 class="hero-title mt-4 text-3xl font-black leading-tight sm:text-4xl md:mt-6 md:text-7xl">
                                {{ $slide->title }}
                            </h1>

                            <p class="hero-text mt-3 line-clamp-3 text-sm leading-6 text-emerald-50 md:mt-6 md:text-lg md:leading-8">
                                {{ $slide->subtitle }}
                            </p>

                            @if ($slide->button_text && $slide->button_link)
                                <a href="{{ $slide->button_link }}"
                                   class="hero-button mt-5 w-fit rounded-full bg-lime-300 px-5 py-2.5 text-sm font-black text-emerald-950 shadow-xl transition hover:-translate-y-1 md:mt-9 md:px-8 md:py-4 md:text-base">
                                    {{ $slide->button_text }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if ($heroSlides->count() > 1)
                    <button type="button"
                            id="heroPrev"
                            class="absolute left-3 top-1/2 z-20 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/20 text-2xl text-white backdrop-blur transition hover:bg-white/30 md:left-6 md:flex md:h-14 md:w-14">
                        ‹
                    </button>

                    <button type="button"
                            id="heroNext"
                            class="absolute right-3 top-1/2 z-20 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/20 text-2xl text-white backdrop-blur transition hover:bg-white/30 md:right-6 md:flex md:h-14 md:w-14">
                        ›
                    </button>

                    <div class="absolute bottom-5 left-1/2 z-20 flex -translate-x-1/2 gap-2 md:bottom-8 md:gap-3">
                        @foreach ($heroSlides as $slide)
                            <button type="button"
                                    class="hero-dot h-2.5 w-2.5 rounded-full bg-white/50 transition first:bg-lime-300 md:h-3 md:w-3"
                                    data-slide="{{ $loop->index }}">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="grid items-center gap-14 py-20 lg:min-h-screen lg:grid-cols-2">
                <div>
                    <div class="hero-badge mb-6 inline-flex items-center rounded-full border border-emerald-200 bg-white/80 px-5 py-2 text-sm font-semibold text-emerald-700 shadow-sm backdrop-blur">
                        ✨ Yayasan Pendidikan, Dakwah & Sosial Islam
                    </div>

                    <h1 class="hero-title max-w-3xl text-4xl font-black leading-tight tracking-tight text-slate-950 md:text-7xl">
                        Membangun Generasi
                        <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                            Qurani, Cerdas & Berakhlak
                        </span>
                    </h1>

                    <p class="hero-text mt-6 max-w-2xl text-base leading-7 text-slate-600 md:text-lg md:leading-8">
                        Website resmi yayasan yang menaungi Majelis Taklim, Madrasah Diniyah, dan RA.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="/ppdb"
                           class="hero-button rounded-full bg-emerald-600 px-7 py-3 text-sm font-bold text-white shadow-xl shadow-emerald-600/30 md:px-8 md:py-4 md:text-base">
                            Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
<section class="relative overflow-hidden py-32">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(16,185,129,0.08),transparent_30%)]"></div>

    <div class="relative mx-auto max-w-7xl px-6">
        <div class="mx-auto max-w-3xl text-center">
            <span class="section-badge rounded-full bg-emerald-100 px-5 py-2 text-sm font-bold text-emerald-700">
                Lembaga Pendidikan & Dakwah
            </span>

            <h2 class="section-title mt-6 text-4xl font-black leading-tight text-slate-900 md:text-6xl">
                Tiga Pilar Utama
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Yayasan Kami
                </span>
            </h2>

            <p class="section-text mt-6 text-lg leading-8 text-slate-600">
                Yayasan kami hadir membangun pendidikan Islam modern melalui
                dakwah, pembinaan santri, dan pendidikan anak usia dini.
            </p>
        </div>

        <div class="institution-wrapper mt-20 grid gap-8 lg:grid-cols-3">

            <!-- CARD -->
            <div class="institution-card group relative overflow-hidden rounded-[2rem] border border-white/60 bg-white/70 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl transition duration-500 hover:-translate-y-3 hover:shadow-emerald-600/20">

                <div class="absolute right-0 top-0 h-40 w-40 rounded-full bg-emerald-400/10 blur-3xl transition duration-500 group-hover:bg-emerald-400/20"></div>

                <div class="relative">
                    <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-500 to-lime-400 text-4xl shadow-lg shadow-emerald-500/30">
                        📖
                    </div>

                    <h3 class="mt-8 text-3xl font-black text-slate-900">
                        Majelis Taklim
                    </h3>

                    <p class="mt-5 leading-8 text-slate-600">
                        Kajian rutin, dakwah Islam, pembinaan jamaah,
                        serta kegiatan sosial keagamaan masyarakat.
                    </p>

                    <ul class="mt-8 space-y-3">
                        <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                            ✅ Kajian rutin mingguan
                        </li>
                        <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                            ✅ Dakwah & pembinaan umat
                        </li>
                        <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                            ✅ Dokumentasi kegiatan
                        </li>
                    </ul>

                    <a href="/majelis-taklim"
                       class="mt-10 inline-flex items-center gap-2 font-bold text-emerald-600 transition hover:gap-4">
                        Selengkapnya →
                    </a>
                </div>
            </div>

            <!-- CARD -->
            <div class="institution-card group relative overflow-hidden rounded-[2rem] border border-white/60 bg-gradient-to-br from-emerald-600 to-emerald-500 p-8 text-white shadow-2xl shadow-emerald-900/20 transition duration-500 hover:-translate-y-3">

                <div class="absolute bottom-0 right-0 h-52 w-52 rounded-full bg-white/10 blur-3xl"></div>

                <div class="relative">
                    <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-white/20 text-4xl backdrop-blur">
                        🕌
                    </div>

                    <h3 class="mt-8 text-3xl font-black">
                        Madrasah Diniyah
                    </h3>

                    <p class="mt-5 leading-8 text-emerald-50">
                        Pendidikan agama Islam untuk membentuk generasi
                        Qurani, disiplin, dan berakhlakul karimah.
                    </p>

                    <ul class="mt-8 space-y-3">
                        <li class="flex items-center gap-3 text-sm font-medium">
                            ✅ Kurikulum diniyah modern
                        </li>
                        <li class="flex items-center gap-3 text-sm font-medium">
                            ✅ Guru profesional
                        </li>
                        <li class="flex items-center gap-3 text-sm font-medium">
                            ✅ Pembinaan karakter Islami
                        </li>
                    </ul>

                    <a href="/madrasah-diniyah"
                       class="mt-10 inline-flex items-center gap-2 font-bold text-white transition hover:gap-4">
                        Selengkapnya →
                    </a>
                </div>
            </div>

            <!-- CARD -->
            <div class="institution-card group relative overflow-hidden rounded-[2rem] border border-white/60 bg-white/70 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl transition duration-500 hover:-translate-y-3 hover:shadow-emerald-600/20">

                <div class="absolute left-0 top-0 h-40 w-40 rounded-full bg-lime-400/10 blur-3xl transition duration-500 group-hover:bg-lime-400/20"></div>

                <div class="relative">
                    <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-lime-400 to-emerald-500 text-4xl shadow-lg shadow-lime-500/30">
                        🎓
                    </div>

                    <h3 class="mt-8 text-3xl font-black text-slate-900">
                        RA
                    </h3>

                    <p class="mt-5 leading-8 text-slate-600">
                        Pendidikan anak usia dini berbasis Islam
                        dengan pembelajaran kreatif dan menyenangkan.
                    </p>

                    <ul class="mt-8 space-y-3">
                        <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                            ✅ Pendidikan Islami sejak dini
                        </li>
                        <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                            ✅ Guru ramah anak
                        </li>
                        <li class="flex items-center gap-3 text-sm font-medium text-slate-700">
                            ✅ Lingkungan aman & nyaman
                        </li>
                    </ul>

                    <a href="/ra"
                       class="mt-10 inline-flex items-center gap-2 font-bold text-emerald-600 transition hover:gap-4">
                        Selengkapnya →
                    </a>
                </div>
            </div>

        </div>
        <div class="mt-16 grid gap-8 lg:grid-cols-3">
    @forelse ($institutions as $institution)
        <a href="{{ route('institutions.show', $institution) }}"
           class="institution-card group overflow-hidden rounded-[2rem] border border-emerald-100 bg-white shadow-xl shadow-emerald-900/5 transition duration-500 hover:-translate-y-3 hover:shadow-2xl hover:shadow-emerald-900/10">

            <div class="h-60 overflow-hidden bg-gradient-to-br from-emerald-500 to-lime-400">
                @if ($institution->cover_image)
                    <img src="{{ asset($institution->cover_image) }}"
                         class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                @else
                    <div class="flex h-full items-center justify-center text-7xl transition duration-500 group-hover:scale-110">
                        🏫
                    </div>
                @endif
            </div>

            <div class="p-8">
                <span class="rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700">
                    {{ $institution->type ?? 'Lembaga' }}
                </span>

                <h3 class="mt-5 text-2xl font-black text-slate-900">
                    {{ $institution->name }}
                </h3>

                <p class="mt-4 line-clamp-3 leading-7 text-slate-600">
                    {{ $institution->short_description ?? 'Informasi lembaga yayasan.' }}
                </p>

                <span class="mt-7 inline-flex font-bold text-emerald-600 transition group-hover:gap-3">
                    Lihat Detail →
                </span>
            </div>
        </a>
    @empty
        <div class="rounded-[2rem] bg-white p-10 text-center shadow-xl shadow-emerald-900/5 lg:col-span-3">
            <h3 class="text-2xl font-black text-slate-900">
                Belum ada lembaga
            </h3>
            <p class="mt-3 text-slate-600">
                Tambahkan data lembaga dari admin terlebih dahulu.
            </p>
        </div>
    @endforelse
</div>
    </div>
</section>

<section class="relative overflow-hidden bg-emerald-950 py-28 text-white">
    <div class="absolute -left-24 top-10 h-80 w-80 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-400/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-6">
        <div class="grid items-center gap-14 lg:grid-cols-2">
            <div>
                <span class="stats-badge rounded-full bg-white/10 px-5 py-2 text-sm font-bold text-emerald-200">
                    Dampak Yayasan
                </span>

                <h2 class="stats-title mt-6 text-4xl font-black leading-tight md:text-6xl">
                    Tumbuh Bersama Umat,
                    Mendidik Dengan Cinta.
                </h2>

                <p class="stats-text mt-6 max-w-xl text-lg leading-8 text-emerald-100">
                    Yayasan terus berkomitmen menghadirkan pendidikan Islam,
                    pembinaan jamaah, dan pelayanan masyarakat secara profesional.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="stats-card rounded-[2rem] border border-white/10 bg-white/10 p-8 backdrop-blur-xl">
                    <p class="text-5xl font-black text-lime-300">
                        <span class="counter" data-target="500">0</span>+
                    </p>
                    <p class="mt-3 font-semibold text-emerald-100">Santri & Jamaah</p>
                </div>

                <div class="stats-card rounded-[2rem] border border-white/10 bg-white/10 p-8 backdrop-blur-xl">
                    <p class="text-5xl font-black text-lime-300">
                        <span class="counter" data-target="40">0</span>+
                    </p>
                    <p class="mt-3 font-semibold text-emerald-100">Guru & Pengajar</p>
                </div>

                <div class="stats-card rounded-[2rem] border border-white/10 bg-white/10 p-8 backdrop-blur-xl">
                    <p class="text-5xl font-black text-lime-300">
                        <span class="counter" data-target="15">0</span>+
                    </p>
                    <p class="mt-3 font-semibold text-emerald-100">Tahun Mengabdi</p>
                </div>

                <div class="stats-card rounded-[2rem] border border-white/10 bg-white/10 p-8 backdrop-blur-xl">
                    <p class="text-5xl font-black text-lime-300">
                        <span class="counter" data-target="3">0</span>
                    </p>
                    <p class="mt-3 font-semibold text-emerald-100">Lembaga Aktif</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="relative overflow-hidden bg-white py-28">
    <div class="absolute left-0 top-0 h-80 w-80 rounded-full bg-emerald-100 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-100 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-6">
        <div class="flex flex-col justify-between gap-8 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <span class="news-badge rounded-full bg-emerald-100 px-5 py-2 text-sm font-bold text-emerald-700">
                    Kabar Yayasan
                </span>

                <h2 class="news-title mt-6 text-4xl font-black leading-tight text-slate-900 md:text-6xl">
                    Berita & Artikel
                    <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                        Terbaru
                    </span>
                </h2>

                <p class="news-text mt-6 text-lg leading-8 text-slate-600">
                    Informasi kegiatan, pengumuman, kajian, dan artikel Islami terbaru dari yayasan.
                </p>
            </div>

            <a href="{{ route('news.index') }}"
               class="news-button inline-flex w-fit rounded-full bg-emerald-600 px-7 py-4 font-bold text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1 hover:bg-emerald-700">
                Lihat Semua Berita
            </a>
        </div>

            <div class="news-wrapper mt-16 grid gap-8 lg:grid-cols-3">
                @forelse ($latestNews as $item)
                    <article class="news-card group overflow-hidden rounded-[2rem] border border-emerald-100 bg-white shadow-xl shadow-emerald-900/5 transition duration-500 hover:-translate-y-3 hover:shadow-2xl hover:shadow-emerald-900/10">
                        <div class="h-60 overflow-hidden bg-gradient-to-br from-emerald-500 to-lime-400">
                            @if ($item->thumbnail)
                                <img src="{{ asset($item->thumbnail) }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                            @else
                                <div class="flex h-full items-center justify-center text-7xl transition duration-500 group-hover:scale-110">
                                    📰
                                </div>
                            @endif
                        </div>

                        <div class="p-8">
                            <span class="rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700">
                                {{ $item->category ?? 'Umum' }}
                            </span>

                            <h3 class="mt-5 text-2xl font-black leading-snug text-slate-900">
                                {{ $item->title }}
                            </h3>

                            <p class="mt-4 line-clamp-3 leading-7 text-slate-600">
                                {{ $item->excerpt }}
                            </p>

                            <a href="{{ route('news.show', $item) }}"
                            class="mt-7 inline-flex font-bold text-emerald-600 transition group-hover:gap-3">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-[2rem] bg-emerald-50 p-10 text-center lg:col-span-3">
                        <h3 class="text-2xl font-black text-slate-900">Belum ada berita</h3>
                        <p class="mt-3 text-slate-600">Berita terbaru akan tampil di sini.</p>
                    </div>
                @endforelse
            </div>
    </div>
</section>

<section class="relative overflow-hidden bg-emerald-50 py-28">
    <div class="absolute -left-20 top-20 h-72 w-72 rounded-full bg-emerald-300/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-20 h-96 w-96 rounded-full bg-lime-300/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-6">
        <div class="mx-auto max-w-3xl text-center">
            <span class="gallery-badge rounded-full bg-white px-5 py-2 text-sm font-bold text-emerald-700 shadow-sm">
                Dokumentasi Kegiatan
            </span>

            <h2 class="gallery-title mt-6 text-4xl font-black leading-tight text-slate-900 md:text-6xl">
                Galeri Kegiatan
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Yayasan
                </span>
            </h2>

            <p class="gallery-text mt-6 text-lg leading-8 text-slate-600">
                Momen kegiatan pendidikan, dakwah, dan pembinaan yang menjadi bagian dari perjalanan yayasan.
            </p>
        </div>
        <div class="gallery-wrapper mt-16 grid auto-rows-[220px] gap-5 md:grid-cols-4">
            @forelse ($latestGalleries as $gallery)
                <div class="gallery-item group relative overflow-hidden rounded-[2rem] bg-white shadow-xl shadow-emerald-900/10
                    {{ $loop->first ? 'md:col-span-2 md:row-span-2' : '' }}
                    {{ $loop->iteration == 5 ? 'md:col-span-2' : '' }}">

                    <img src="{{ asset($gallery->image) }}"
                        class="h-full w-full object-cover transition duration-700 group-hover:scale-110">

                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>

                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                        <span class="rounded-full bg-white/20 px-4 py-2 text-xs font-black backdrop-blur">
                            {{ $gallery->category ?? 'Umum' }}
                        </span>

                        <h3 class="mt-4 text-2xl font-black">
                            {{ $gallery->title }}
                        </h3>
                    </div>
                </div>
            @empty
                <div class="gallery-item rounded-[2rem] bg-white p-10 text-center shadow-xl shadow-emerald-900/5 md:col-span-4">
                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-emerald-50 text-4xl">
                        🖼️
                    </div>

                    <h3 class="mt-5 text-2xl font-black text-slate-900">
                        Belum ada galeri
                    </h3>

                    <p class="mt-3 text-slate-600">
                        Foto kegiatan akan tampil setelah admin mengunggah galeri.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="relative overflow-hidden bg-white py-28">
    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-emerald-950"></div>

    <div class="relative mx-auto max-w-7xl px-6">
        <div class="cta-box relative overflow-hidden rounded-[3rem] bg-gradient-to-br from-emerald-600 via-emerald-500 to-lime-500 p-10 text-white shadow-2xl shadow-emerald-900/20 md:p-16">
            <div class="absolute -right-20 -top-20 h-80 w-80 rounded-full bg-white/20 blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-lime-200/20 blur-3xl"></div>

            <div class="relative grid items-center gap-10 lg:grid-cols-2">
                <div>
                    <span class="cta-badge rounded-full bg-white/15 px-5 py-2 text-sm font-bold text-emerald-50 backdrop-blur">
                        Pendaftaran Santri Baru
                    </span>

                    <h2 class="cta-title mt-6 text-4xl font-black leading-tight md:text-6xl">
                        Daftarkan Putra-Putri Anda Sekarang
                    </h2>

                    <p class="cta-text mt-6 max-w-xl text-lg leading-8 text-emerald-50">
                        Bergabung bersama lembaga pendidikan Islam yang membina ilmu,
                        iman, akhlak, dan karakter sejak dini.
                    </p>
                </div>

                <div class="flex flex-col gap-4 sm:flex-row lg:justify-end">
                    <a href="/ppdb"
                       class="cta-button rounded-full bg-white px-8 py-4 text-center font-black text-emerald-700 shadow-xl transition hover:-translate-y-1">
                        Daftar PPDB
                    </a>

                    <a href="/kontak"
                       class="cta-button rounded-full border border-white/40 px-8 py-4 text-center font-black text-white backdrop-blur transition hover:-translate-y-1 hover:bg-white/10">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="relative overflow-hidden bg-emerald-950 pt-10 text-white">
    <div class="absolute left-0 top-0 h-80 w-80 rounded-full bg-emerald-400/10 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-400/10 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl gap-10 px-6 pb-12 md:grid-cols-4">
        <div class="md:col-span-2">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-emerald-400 to-lime-400 font-black text-emerald-950">
                    Y
                </div>
                <div>
                    <h3 class="text-xl font-black">Yayasan Al-Istiqomah</h3>
                    {{ $websiteSetting?->tagline ?? 'Pendidikan, Dakwah & Sosial' }}
                </div>
            </div>

            <p class="mt-6 max-w-md leading-8 text-emerald-100">
                Mewujudkan generasi Qurani, cerdas, mandiri, dan berakhlakul karimah
                melalui pendidikan Islam dan pembinaan umat.
            </p>
        </div>

        <div>
            <h4 class="font-black text-lime-300">Menu</h4>
            <ul class="mt-5 space-y-3 text-emerald-100">
                <li><a href="/" class="hover:text-lime-300">Beranda</a></li>
                <li><a href="/tentang-yayasan" class="hover:text-lime-300">Tentang Yayasan</a></li>
                <li><a href="/berita" class="hover:text-lime-300">Berita</a></li>
                <li><a href="/galeri" class="hover:text-lime-300">Galeri</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-black text-lime-300">Lembaga</h4>
            <ul class="mt-5 space-y-3 text-emerald-100">
                <li><a href="/majelis-taklim" class="hover:text-lime-300">Majelis Taklim</a></li>
                <li><a href="/madrasah-diniyah" class="hover:text-lime-300">Madrasah Diniyah</a></li>
                <li><a href="/ra" class="hover:text-lime-300">RA</a></li>
                <li><a href="/ppdb" class="hover:text-lime-300">PPDB Online</a></li>
            </ul>
        </div>
    </div>

    <div class="relative border-t border-white/10 px-6 py-6">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-3 text-sm text-emerald-200 md:flex-row">
            <p>© {{ date('Y') }}{{ $websiteSetting?->site_name ?? 'Yayasan Islam' }} . All rights reserved.</p>
        </div>
    </div>
</footer>
@endsection