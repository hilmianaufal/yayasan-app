@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 px-6 pt-40 pb-28">
    <div class="absolute -left-24 top-32 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-300/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-14 lg:grid-cols-2">
        <div>
            <span class="page-badge rounded-full bg-white px-5 py-2 text-sm font-bold text-emerald-700 shadow-sm">
                Lembaga Pendidikan Islam
            </span>

            <h1 class="page-title mt-6 text-5xl font-black leading-tight text-slate-950 md:text-7xl">
                Madrasah
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Diniyah
                </span>
            </h1>

            <p class="page-text mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                Pendidikan agama Islam yang membina santri agar mencintai Al-Qur’an,
                memahami dasar-dasar agama, dan memiliki akhlakul karimah.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="/ppdb" class="hero-button rounded-full bg-emerald-600 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/30 transition hover:-translate-y-1">
                    Daftar Santri
                </a>
                <a href="#program" class="hero-button rounded-full border border-emerald-200 bg-white px-8 py-4 font-black text-emerald-700 shadow-lg transition hover:-translate-y-1">
                    Lihat Program
                </a>
            </div>
        </div>

        <div class="page-card rounded-[3rem] border border-white bg-white/70 p-8 shadow-2xl shadow-emerald-900/10 backdrop-blur-xl">
            <div class="rounded-[2rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-8 text-white">
                <div class="text-8xl">📖</div>
                <h2 class="mt-8 text-3xl font-black">Ilmu Agama & Akhlak</h2>
                <p class="mt-4 leading-8 text-emerald-50">
                    Madrasah diniyah menjadi tempat santri belajar Al-Qur’an,
                    fikih, akidah, akhlak, dan dasar keislaman secara bertahap.
                </p>
            </div>
        </div>
    </div>
</section>

<section id="program" class="bg-white px-6 py-28">
    <div class="mx-auto max-w-7xl">
        <div class="mx-auto max-w-3xl text-center">
            <span class="section-badge rounded-full bg-emerald-100 px-5 py-2 text-sm font-bold text-emerald-700">
                Program Pembelajaran
            </span>

            <h2 class="section-title mt-6 text-4xl font-black text-slate-900 md:text-6xl">
                Kurikulum
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Diniyah
                </span>
            </h2>

            <p class="section-text mt-6 text-lg leading-8 text-slate-600">
                Materi pembelajaran disusun untuk membangun pemahaman agama dan karakter santri.
            </p>
        </div>

        <div class="mt-16 grid gap-8 md:grid-cols-3">
            <div class="about-card rounded-[2rem] bg-emerald-50 p-8 shadow-xl shadow-emerald-900/5">
                <div class="text-5xl">📚</div>
                <h3 class="mt-6 text-2xl font-black text-slate-900">Al-Qur’an & Tahsin</h3>
                <p class="mt-4 leading-7 text-slate-600">
                    Pembelajaran membaca Al-Qur’an, tajwid, hafalan surat pendek, dan adab terhadap Al-Qur’an.
                </p>
            </div>

            <div class="about-card rounded-[2rem] bg-emerald-600 p-8 text-white shadow-xl shadow-emerald-900/20">
                <div class="text-5xl">🕌</div>
                <h3 class="mt-6 text-2xl font-black">Fikih & Akidah</h3>
                <p class="mt-4 leading-7 text-emerald-50">
                    Mengenalkan dasar ibadah, rukun iman, rukun Islam, tata cara shalat, dan akhlak sehari-hari.
                </p>
            </div>

            <div class="about-card rounded-[2rem] bg-emerald-50 p-8 shadow-xl shadow-emerald-900/5">
                <div class="text-5xl">🌟</div>
                <h3 class="mt-6 text-2xl font-black text-slate-900">Akhlak & Karakter</h3>
                <p class="mt-4 leading-7 text-slate-600">
                    Pembinaan sopan santun, disiplin, tanggung jawab, dan kepedulian kepada sesama.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="relative overflow-hidden bg-emerald-950 px-6 py-28 text-white">
    <div class="absolute left-0 top-0 h-80 w-80 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-400/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl gap-12 lg:grid-cols-2 lg:items-center">
        <div class="story-card rounded-[3rem] bg-white/10 p-10 shadow-2xl backdrop-blur-xl">
            <span class="rounded-full bg-white/10 px-5 py-2 text-sm font-bold text-emerald-100">
                Jadwal Belajar
            </span>

            <div class="mt-8 space-y-5">
                <div class="rounded-3xl border border-white/10 bg-white/10 p-6">
                    <p class="font-black text-lime-300">Senin - Kamis</p>
                    <h3 class="mt-2 text-2xl font-black">Kelas Diniyah Reguler</h3>
                    <p class="mt-2 text-emerald-100">Pukul 15.30 - 17.00 WIB</p>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/10 p-6">
                    <p class="font-black text-lime-300">Jumat</p>
                    <h3 class="mt-2 text-2xl font-black">Tahsin & Praktik Ibadah</h3>
                    <p class="mt-2 text-emerald-100">Pukul 15.30 - 17.00 WIB</p>
                </div>
            </div>
        </div>

        <div>
            <span class="vision-badge rounded-full bg-white/10 px-5 py-2 text-sm font-bold text-emerald-100 backdrop-blur">
                Target Pembinaan
            </span>

            <h2 class="vision-title mt-6 text-4xl font-black leading-tight md:text-5xl">
                Santri paham agama, cinta Al-Qur’an, dan berakhlak baik.
            </h2>

            <p class="mt-6 text-lg leading-8 text-emerald-100">
                Madrasah Diniyah dirancang sebagai ruang belajar yang hangat,
                disiplin, dan menyenangkan bagi anak-anak dalam memahami Islam.
            </p>
        </div>
    </div>
</section>
@endsection