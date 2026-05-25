@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 px-6 pt-40 pb-28">
    <div class="absolute -left-24 top-32 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-300/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl">
        <div class="mx-auto max-w-3xl text-center">
            <span class="page-badge rounded-full bg-white px-5 py-2 text-sm font-bold text-emerald-700 shadow-sm">
                Kabar Yayasan
            </span>

            <h1 class="page-title mt-6 text-5xl font-black leading-tight text-slate-950 md:text-7xl">
                Berita &
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Artikel
                </span>
            </h1>

            <p class="page-text mt-6 text-lg leading-8 text-slate-600">
                Informasi terbaru tentang kegiatan, pengumuman, pendidikan, dan dakwah yayasan.
            </p>
        </div>

        <div class="mt-16 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($news as $item)
                <article class="news-card group overflow-hidden rounded-[2rem] border border-emerald-100 bg-white shadow-xl shadow-emerald-900/5 transition duration-500 hover:-translate-y-3 hover:shadow-2xl hover:shadow-emerald-900/10">
                    <div class="h-56 overflow-hidden bg-gradient-to-br from-emerald-500 to-lime-400">
                    @if ($item->thumbnail)
                        <img src="{{ asset($item->thumbnail) }}"
                            class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center text-7xl">
                            📰
                        </div>
                    @endif
                    </div>

                    <div class="p-8">
                        <span class="rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700">
                            {{ $item->category ?? 'Umum' }}
                        </span>

                        <h2 class="mt-5 text-2xl font-black leading-snug text-slate-900">
                            {{ $item->title }}
                        </h2>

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
                <div class="rounded-[2rem] bg-white p-10 text-center shadow-xl shadow-emerald-900/5 md:col-span-2 lg:col-span-3">
                    <h3 class="text-2xl font-black text-slate-900">Belum ada berita</h3>
                    <p class="mt-3 text-slate-600">Berita akan tampil setelah admin mempublikasikan konten.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $news->links() }}
        </div>
    </div>
</section>
@endsection