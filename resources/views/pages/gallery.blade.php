@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 px-6 pt-40 pb-28">
    <div class="absolute -left-24 top-32 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-300/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl">
        <div class="mx-auto max-w-3xl text-center">
            <span class="page-badge rounded-full bg-white px-5 py-2 text-sm font-bold text-emerald-700 shadow-sm">
                Dokumentasi Yayasan
            </span>

            <h1 class="page-title mt-6 text-5xl font-black leading-tight text-slate-950 md:text-7xl">
                Galeri
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Kegiatan
                </span>
            </h1>

            <p class="page-text mt-6 text-lg leading-8 text-slate-600">
                Dokumentasi kegiatan pendidikan, dakwah, sosial, dan pembinaan yayasan.
            </p>
        </div>

        <div class="mt-16 grid auto-rows-[260px] gap-6 md:grid-cols-3">
            @forelse ($galleries as $gallery)
                <div class="gallery-item group relative overflow-hidden rounded-[2rem] shadow-xl shadow-emerald-900/10 {{ $loop->iteration % 5 == 1 ? 'md:col-span-2 md:row-span-2' : '' }}">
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
                <div class="rounded-[2rem] bg-white p-12 text-center shadow-xl shadow-emerald-900/5 md:col-span-3">
                    <h3 class="text-2xl font-black text-slate-900">
                        Belum ada galeri
                    </h3>

                    <p class="mt-3 text-slate-600">
                        Dokumentasi kegiatan akan tampil setelah admin mengunggah foto.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $galleries->links() }}
        </div>
    </div>
</section>
@endsection