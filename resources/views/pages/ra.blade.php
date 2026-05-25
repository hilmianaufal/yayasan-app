@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-lime-50 via-white to-emerald-50 px-6 pt-40 pb-28">
    <div class="absolute -left-24 top-32 h-80 w-80 rounded-full bg-lime-300/30 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-emerald-300/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-14 lg:grid-cols-2">
        <div>
            <span class="page-badge rounded-full bg-white px-5 py-2 text-sm font-bold text-emerald-700 shadow-sm">
                Pendidikan Anak Usia Dini
            </span>

            <h1 class="page-title mt-6 text-5xl font-black leading-tight text-slate-950 md:text-7xl">
                RA
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Ceria Islami
                </span>
            </h1>

            <p class="page-text mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                Raudhatul Athfal yang menghadirkan pembelajaran anak usia dini
                berbasis Islam, kreatif, ceria, aman, dan menyenangkan.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="/ppdb" class="hero-button rounded-full bg-emerald-600 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/30 transition hover:-translate-y-1">
                    Daftar RA
                </a>
                <a href="#program-ra" class="hero-button rounded-full border border-emerald-200 bg-white px-8 py-4 font-black text-emerald-700 shadow-lg transition hover:-translate-y-1">
                    Lihat Program
                </a>
            </div>
        </div>

        <div class="page-card rounded-[3rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/10 backdrop-blur-xl">
            <div class="rounded-[2rem] bg-gradient-to-br from-yellow-300 via-lime-300 to-emerald-400 p-8 text-slate-950">
                <div class="text-8xl">🎨</div>
                <h2 class="mt-8 text-3xl font-black">Belajar Sambil Bermain</h2>
                <p class="mt-4 leading-8 text-slate-700">
                    Anak-anak belajar nilai Islam, kemandirian, kreativitas,
                    bahasa, motorik, dan sosial emosional secara menyenangkan.
                </p>
            </div>
        </div>
    </div>
</section>

<section id="program-ra" class="bg-white px-6 py-28">
    <div class="mx-auto max-w-7xl">
        <div class="mx-auto max-w-3xl text-center">
            <span class="section-badge rounded-full bg-lime-100 px-5 py-2 text-sm font-bold text-emerald-700">
                Program RA
            </span>

            <h2 class="section-title mt-6 text-4xl font-black text-slate-900 md:text-6xl">
                Pembelajaran
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Anak Ceria
                </span>
            </h2>

            <p class="section-text mt-6 text-lg leading-8 text-slate-600">
                Program pembelajaran dirancang untuk perkembangan anak usia dini secara seimbang.
            </p>
        </div>

        <div class="mt-16 grid gap-8 md:grid-cols-3">
            <div class="about-card rounded-[2rem] bg-lime-50 p-8 shadow-xl shadow-emerald-900/5">
                <div class="text-5xl">📖</div>
                <h3 class="mt-6 text-2xl font-black text-slate-900">Nilai Islam</h3>
                <p class="mt-4 leading-7 text-slate-600">
                    Doa harian, adab, hafalan surat pendek, dan pengenalan ibadah sejak dini.
                </p>
            </div>

            <div class="about-card rounded-[2rem] bg-emerald-600 p-8 text-white shadow-xl shadow-emerald-900/20">
                <div class="text-5xl">🧩</div>
                <h3 class="mt-6 text-2xl font-black">Kreativitas Anak</h3>
                <p class="mt-4 leading-7 text-emerald-50">
                    Aktivitas menggambar, bermain peran, bernyanyi, prakarya, dan eksplorasi lingkungan.
                </p>
            </div>

            <div class="about-card rounded-[2rem] bg-yellow-50 p-8 shadow-xl shadow-emerald-900/5">
                <div class="text-5xl">🌈</div>
                <h3 class="mt-6 text-2xl font-black text-slate-900">Karakter Ceria</h3>
                <p class="mt-4 leading-7 text-slate-600">
                    Membentuk anak yang mandiri, percaya diri, sopan, dan senang belajar.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="relative overflow-hidden bg-gradient-to-br from-emerald-600 to-lime-500 px-6 py-28 text-white">
    <div class="absolute -left-24 top-20 h-80 w-80 rounded-full bg-white/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-yellow-200/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl gap-12 lg:grid-cols-2 lg:items-center">
        <div class="story-card rounded-[3rem] bg-white/15 p-10 shadow-2xl backdrop-blur-xl">
            <span class="rounded-full bg-white/15 px-5 py-2 text-sm font-bold text-emerald-50">
                Kegiatan Harian
            </span>

            <div class="mt-8 space-y-5">
                <div class="rounded-3xl border border-white/10 bg-white/15 p-6">
                    <p class="font-black text-lime-200">Pagi Hari</p>
                    <h3 class="mt-2 text-2xl font-black">Doa, Hafalan & Pembiasaan</h3>
                    <p class="mt-2 text-emerald-50">Membangun rutinitas Islami sejak awal hari.</p>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/15 p-6">
                    <p class="font-black text-lime-200">Kegiatan Inti</p>
                    <h3 class="mt-2 text-2xl font-black">Belajar Tematik & Bermain</h3>
                    <p class="mt-2 text-emerald-50">Anak belajar melalui aktivitas yang aktif dan menyenangkan.</p>
                </div>
            </div>
        </div>

        <div>
            <span class="vision-badge rounded-full bg-white/15 px-5 py-2 text-sm font-bold text-emerald-50 backdrop-blur">
                Lingkungan Belajar
            </span>

            <h2 class="vision-title mt-6 text-4xl font-black leading-tight md:text-5xl">
                Aman, ramah anak, ceria, dan penuh nilai keislaman.
            </h2>

            <p class="mt-6 text-lg leading-8 text-emerald-50">
                RA menjadi tempat anak tumbuh dengan bahagia, percaya diri,
                dan mengenal nilai-nilai Islam melalui pembiasaan sehari-hari.
            </p>
        </div>
    </div>
</section>
@endsection