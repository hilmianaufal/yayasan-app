@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-lime-900 px-6 pt-40 pb-28 text-white">
    <div class="absolute -left-24 top-20 h-96 w-96 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-400/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-14 lg:grid-cols-2">
        <div>
            <span class="page-badge rounded-full bg-white/10 px-5 py-2 text-sm font-bold text-emerald-100 backdrop-blur">
                Lembaga Dakwah
            </span>

            <h1 class="page-title mt-6 text-5xl font-black leading-tight md:text-7xl">
                Majelis Taklim
                <span class="text-lime-300">
                    Yayasan
                </span>
            </h1>

            <p class="page-text mt-6 max-w-2xl text-lg leading-8 text-emerald-100">
                Wadah kajian Islam, pembinaan jamaah, penguatan akhlak, dan silaturahmi umat
                melalui kegiatan dakwah yang terarah dan berkelanjutan.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="/kontak" class="hero-button rounded-full bg-lime-300 px-8 py-4 font-black text-emerald-950 shadow-xl transition hover:-translate-y-1">
                    Gabung Jamaah
                </a>
                <a href="#jadwal" class="hero-button rounded-full border border-white/30 px-8 py-4 font-black text-white backdrop-blur transition hover:-translate-y-1 hover:bg-white/10">
                    Lihat Jadwal
                </a>
            </div>
        </div>

        <div class="page-card rounded-[3rem] border border-white/10 bg-white/10 p-8 shadow-2xl backdrop-blur-xl">
            <div class="rounded-[2rem] bg-white/10 p-8">
                <div class="text-8xl">🕌</div>
                <h2 class="mt-8 text-3xl font-black">Kajian, Dakwah & Pembinaan</h2>
                <p class="mt-4 leading-8 text-emerald-100">
                    Majelis Taklim menjadi ruang belajar agama yang nyaman,
                    terbuka, dan membangun ukhuwah Islamiyah.
                </p>
            </div>
        </div>
    </div>
</section>

<section id="jadwal" class="bg-white px-6 py-28">
    <div class="mx-auto max-w-7xl">
        <div class="mx-auto max-w-3xl text-center">
            <span class="section-badge rounded-full bg-emerald-100 px-5 py-2 text-sm font-bold text-emerald-700">
                Program Majelis
            </span>

            <h2 class="section-title mt-6 text-4xl font-black text-slate-900 md:text-6xl">
                Kegiatan
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Rutin
                </span>
            </h2>

            <p class="section-text mt-6 text-lg leading-8 text-slate-600">
                Beberapa program utama Majelis Taklim yang berjalan secara berkala.
            </p>
        </div>

        <div class="mt-16 grid gap-8 md:grid-cols-3">
            <div class="about-card rounded-[2rem] bg-emerald-50 p-8 shadow-xl shadow-emerald-900/5">
                <div class="text-5xl">📖</div>
                <h3 class="mt-6 text-2xl font-black text-slate-900">Kajian Pekanan</h3>
                <p class="mt-4 leading-7 text-slate-600">
                    Kajian rutin bersama ustadz/ustadzah dengan materi akidah, fikih, dan akhlak.
                </p>
            </div>

            <div class="about-card rounded-[2rem] bg-emerald-600 p-8 text-white shadow-xl shadow-emerald-900/20">
                <div class="text-5xl">🤲</div>
                <h3 class="mt-6 text-2xl font-black">Dzikir & Doa Bersama</h3>
                <p class="mt-4 leading-7 text-emerald-50">
                    Kegiatan spiritual untuk mempererat jamaah dan meningkatkan keimanan.
                </p>
            </div>

            <div class="about-card rounded-[2rem] bg-emerald-50 p-8 shadow-xl shadow-emerald-900/5">
                <div class="text-5xl">🤝</div>
                <h3 class="mt-6 text-2xl font-black text-slate-900">Sosial Keumatan</h3>
                <p class="mt-4 leading-7 text-slate-600">
                    Santunan, bakti sosial, dan kegiatan kepedulian masyarakat sekitar.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="relative overflow-hidden bg-emerald-50 px-6 py-28">
    <div class="absolute left-0 top-0 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl gap-12 lg:grid-cols-2 lg:items-center">
        <div class="story-card rounded-[3rem] bg-white p-10 shadow-2xl shadow-emerald-900/5">
            <span class="rounded-full bg-emerald-100 px-5 py-2 text-sm font-bold text-emerald-700">
                Jadwal Kajian
            </span>

            <div class="mt-8 space-y-5">
                <div class="rounded-3xl border border-emerald-100 bg-emerald-50 p-6">
                    <p class="font-black text-emerald-700">Setiap Ahad</p>
                    <h3 class="mt-2 text-2xl font-black text-slate-900">Kajian Umum Jamaah</h3>
                    <p class="mt-2 text-slate-600">Pukul 08.00 - 10.00 WIB</p>
                </div>

                <div class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-lg shadow-emerald-900/5">
                    <p class="font-black text-emerald-700">Setiap Rabu</p>
                    <h3 class="mt-2 text-2xl font-black text-slate-900">Tahsin & Tadarus</h3>
                    <p class="mt-2 text-slate-600">Pukul 19.30 - 21.00 WIB</p>
                </div>
            </div>
        </div>

        <div>
            <span class="vision-badge rounded-full bg-white px-5 py-2 text-sm font-bold text-emerald-700 shadow-sm">
                Tujuan Pembinaan
            </span>

            <h2 class="vision-title mt-6 text-4xl font-black leading-tight text-slate-900 md:text-5xl">
                Menjadi majelis ilmu yang hidup, hangat, dan bermanfaat.
            </h2>

            <p class="mt-6 text-lg leading-8 text-slate-600">
                Kami ingin menghadirkan ruang belajar Islam yang mudah diikuti masyarakat,
                memperkuat ukhuwah, dan melahirkan jamaah yang semakin dekat dengan Al-Qur’an.
            </p>
        </div>
    </div>
</section>
@endsection