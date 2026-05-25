@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 px-6 pt-40 pb-28">
    <div class="absolute -left-24 top-32 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-300/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl gap-14 lg:grid-cols-2 lg:items-center">
        <div>
            <span class="page-badge rounded-full bg-white px-5 py-2 text-sm font-bold text-emerald-700 shadow-sm">
                Hubungi Kami
            </span>

            <h1 class="page-title mt-6 text-5xl font-black leading-tight text-slate-950 md:text-7xl">
                Mari Terhubung
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Dengan Yayasan
                </span>
            </h1>

            <p class="page-text mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                Silakan hubungi kami untuk informasi pendaftaran, kegiatan majelis,
                program madrasah, RA, donasi, atau kerja sama.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="https://wa.me/6281234567890"
                   target="_blank"
                   class="hero-button rounded-full bg-emerald-600 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/30 transition hover:-translate-y-1">
                    Chat WhatsApp
                </a>

                <a href="#lokasi"
                   class="hero-button rounded-full border border-emerald-200 bg-white px-8 py-4 font-black text-emerald-700 shadow-lg transition hover:-translate-y-1">
                    Lihat Lokasi
                </a>
            </div>
        </div>

        <div class="page-card rounded-[3rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/10 backdrop-blur-xl">
            <div class="space-y-5">
                <div class="rounded-3xl bg-emerald-50 p-6">
                    <p class="text-sm font-bold text-emerald-700">Alamat</p>
                    <h3 class="mt-2 text-xl font-black text-slate-900">
                        {{ $websiteSetting?->address ?? 'Alamat yayasan belum diatur' }}
                    </h3>
                    <p class="mt-2 text-slate-600">Kecamatan, Kabupaten, Provinsi</p>
                </div>

                <div class="rounded-3xl bg-emerald-600 p-6 text-white">
                    <p class="text-sm font-bold text-emerald-100">WhatsApp</p>
                    <h3 class="mt-2 text-xl font-black">@if ($websiteSetting?->whatsapp)
                    <a href="https://wa.me/{{ $websiteSetting->whatsapp }}" target="_blank">
                        WhatsApp
                    </a>
                @endif</h3>
                </div>

                <div class="rounded-3xl bg-lime-50 p-6">
                    <p class="text-sm font-bold text-emerald-700">Email</p>
                    <h3 class="mt-2 text-xl font-black text-slate-900">
                        {{ $websiteSetting?->email ?? 'info@yayasan.sch.id' }}
                    </h3>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="lokasi" class="bg-white px-6 py-28">
    <div class="mx-auto max-w-7xl">
        <div class="mx-auto max-w-3xl text-center">
            <span class="section-badge rounded-full bg-emerald-100 px-5 py-2 text-sm font-bold text-emerald-700">
                Lokasi Yayasan
            </span>

            @if ($websiteSetting?->maps_embed)
                {!! $websiteSetting->maps_embed !!}
            @else
                <iframe
                    class="h-[500px] w-full rounded-[2.5rem]"
                    src="https://www.google.com/maps?q=Jakarta&output=embed"
                    loading="lazy">
                </iframe>
            @endif
            <p class="section-text mt-6 text-lg leading-8 text-slate-600">
                Datang langsung ke kantor yayasan untuk informasi lebih lengkap.
            </p>
        </div>

        <div class="story-card mt-16 overflow-hidden rounded-[3rem] border border-emerald-100 bg-emerald-50 p-3 shadow-2xl shadow-emerald-900/10">
            <iframe
                class="h-[500px] w-full rounded-[2.5rem]"
                src="https://www.google.com/maps?q=Jakarta&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<section class="relative overflow-hidden bg-emerald-950 px-6 py-28 text-white">
    <div class="absolute -left-24 top-20 h-80 w-80 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-400/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl gap-8 md:grid-cols-3">
        <div class="about-card rounded-[2rem] bg-white/10 p-8 backdrop-blur-xl">
            <div class="text-5xl">🕌</div>
            <h3 class="mt-6 text-2xl font-black">Majelis Taklim</h3>
            <p class="mt-4 leading-7 text-emerald-100">
                Informasi jadwal kajian, jamaah, dan kegiatan dakwah.
            </p>
        </div>

        <div class="about-card rounded-[2rem] bg-white/10 p-8 backdrop-blur-xl">
            <div class="text-5xl">📖</div>
            <h3 class="mt-6 text-2xl font-black">Madrasah Diniyah</h3>
            <p class="mt-4 leading-7 text-emerald-100">
                Informasi pendaftaran, jadwal belajar, dan program santri.
            </p>
        </div>

        <div class="about-card rounded-[2rem] bg-white/10 p-8 backdrop-blur-xl">
            <div class="text-5xl">🎓</div>
            <h3 class="mt-6 text-2xl font-black">RA</h3>
            <p class="mt-4 leading-7 text-emerald-100">
                Informasi penerimaan murid baru dan kegiatan anak.
            </p>
        </div>
    </div>
</section>
@endsection