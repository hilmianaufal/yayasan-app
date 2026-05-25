@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 px-6 pt-40 pb-28">
    <div class="absolute -left-24 top-32 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-300/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl">
        <div class="max-w-4xl">
            <span class="page-badge rounded-full bg-white px-5 py-2 text-sm font-bold text-emerald-700 shadow-sm">
                Tentang Yayasan
            </span>

            <h1 class="page-title mt-6 text-5xl font-black leading-tight text-slate-950 md:text-7xl">
                Mengenal Lebih Dekat
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Yayasan Kami
                </span>
            </h1>

            <p class="page-text mt-6 max-w-3xl text-lg leading-8 text-slate-600">
                {{ $profile?->history
                    ? \Illuminate\Support\Str::limit(strip_tags($profile->history), 220)
                    : 'Yayasan hadir sebagai lembaga pendidikan, dakwah, dan sosial yang berkomitmen membina generasi Qurani, cerdas, dan berakhlakul karimah.' }}
            </p>
        </div>
    </div>
</section>

<section class="bg-white px-6 py-24">
    <div class="mx-auto max-w-7xl">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="about-card rounded-[2rem] bg-emerald-50 p-8 shadow-xl shadow-emerald-900/5">
                <div class="text-5xl">📜</div>
                <h3 class="mt-6 text-2xl font-black text-slate-900">
                    Sejarah Yayasan
                </h3>
                <p class="mt-4 whitespace-pre-line leading-8 text-slate-600">
                    {{ $profile?->history ?? 'Sejarah yayasan belum ditambahkan.' }}
                </p>
            </div>

            <div class="about-card rounded-[2rem] bg-emerald-600 p-8 text-white shadow-xl shadow-emerald-900/20">
                <div class="text-5xl">🎯</div>
                <h3 class="mt-6 text-2xl font-black">
                    Visi
                </h3>
                <p class="mt-4 whitespace-pre-line leading-8 text-emerald-50">
                    {{ $profile?->vision ?? 'Visi yayasan belum ditambahkan.' }}
                </p>
            </div>

            <div class="about-card rounded-[2rem] bg-emerald-50 p-8 shadow-xl shadow-emerald-900/5">
                <div class="text-5xl">🚀</div>
                <h3 class="mt-6 text-2xl font-black text-slate-900">
                    Misi
                </h3>
                <p class="mt-4 whitespace-pre-line leading-8 text-slate-600">
                    {{ $profile?->mission ?? 'Misi yayasan belum ditambahkan.' }}
                </p>
            </div>
        </div>
    </div>
</section>

<section class="relative overflow-hidden bg-emerald-50 px-6 py-24">
    <div class="absolute left-0 top-0 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl gap-10 lg:grid-cols-2">
        <div class="story-card rounded-[3rem] bg-white p-10 shadow-2xl shadow-emerald-900/5">
            <span class="rounded-full bg-emerald-100 px-5 py-2 text-sm font-bold text-emerald-700">
                Struktur Organisasi
            </span>

            <h2 class="mt-6 text-4xl font-black leading-tight text-slate-900">
                Pengelola Yayasan
            </h2>

            <p class="mt-6 whitespace-pre-line text-lg leading-9 text-slate-600">
                {{ $profile?->organization_structure ?? 'Struktur organisasi belum ditambahkan.' }}
            </p>
        </div>

        <div class="story-card rounded-[3rem] bg-gradient-to-br from-emerald-600 to-lime-500 p-10 text-white shadow-2xl shadow-emerald-900/20">
            <span class="rounded-full bg-white/15 px-5 py-2 text-sm font-bold text-emerald-50 backdrop-blur">
                Legalitas Yayasan
            </span>

            <h2 class="mt-6 text-4xl font-black leading-tight">
                Dasar Hukum & Perizinan
            </h2>

            <p class="mt-6 whitespace-pre-line text-lg leading-9 text-emerald-50">
                {{ $profile?->legality ?? 'Legalitas yayasan belum ditambahkan.' }}
            </p>
        </div>
    </div>
</section>

<section class="bg-white px-6 py-24">
    <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-2 lg:items-center">
        <div>
            <span class="vision-badge rounded-full bg-emerald-100 px-5 py-2 text-sm font-bold text-emerald-700">
                Program Kerja
            </span>

            <h2 class="vision-title mt-6 text-4xl font-black leading-tight text-slate-900 md:text-5xl">
                Program Yayasan yang Terarah dan Berkelanjutan
            </h2>

            <p class="mt-6 whitespace-pre-line text-lg leading-9 text-slate-600">
                {{ $profile?->work_program ?? 'Program kerja yayasan belum ditambahkan.' }}
            </p>
        </div>

        <div class="rounded-[3rem] bg-emerald-50 p-8 shadow-xl shadow-emerald-900/5">
            <div class="text-7xl">🌱</div>

            <h3 class="mt-6 text-3xl font-black text-slate-900">
                Pendidikan, Dakwah & Sosial
            </h3>

            <p class="mt-4 leading-8 text-slate-600">
                Program yayasan dirancang untuk memperkuat pendidikan Islam,
                pembinaan jamaah, dan pelayanan umat.
            </p>
        </div>
    </div>
</section>

<section class="relative overflow-hidden bg-emerald-950 px-6 py-24 text-white">
    <div class="absolute -left-24 top-20 h-80 w-80 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-400/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl gap-10 lg:grid-cols-2 lg:items-center">
        <div class="story-card overflow-hidden rounded-[3rem] bg-white/10 p-6 backdrop-blur-xl">
            @if ($profile?->leader_photo)
                <img src="{{ asset($profile->leader_photo) }}"
                     class="h-[420px] w-full rounded-[2.5rem] object-cover">
            @else
                <div class="flex h-[420px] w-full items-center justify-center rounded-[2.5rem] bg-white/10 text-8xl">
                    👤
                </div>
            @endif
        </div>

        <div>
            <span class="vision-badge rounded-full bg-white/10 px-5 py-2 text-sm font-bold text-emerald-100 backdrop-blur">
                Sambutan Pimpinan
            </span>

            <h2 class="vision-title mt-6 text-4xl font-black leading-tight md:text-5xl">
                Pesan dari {{ $profile?->leader_position ?? 'Pimpinan Yayasan' }}
            </h2>

            <p class="mt-6 whitespace-pre-line text-lg leading-9 text-emerald-100">
                {{ $profile?->leader_greeting ?? 'Sambutan pimpinan belum ditambahkan.' }}
            </p>

            <div class="mt-8">
                <h3 class="text-2xl font-black">
                    {{ $profile?->leader_name ?? 'Nama Pimpinan' }}
                </h3>
                <p class="mt-1 text-emerald-200">
                    {{ $profile?->leader_position ?? 'Ketua Yayasan' }}
                </p>
            </div>
        </div>
    </div>
</section>
@endsection