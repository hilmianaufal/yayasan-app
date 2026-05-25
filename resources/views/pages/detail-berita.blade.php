@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-lime-900 px-6 pt-40 pb-24 text-white">
    <div class="absolute -left-24 top-20 h-96 w-96 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-400/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-5xl text-center">
        <span class="page-badge rounded-full bg-white/10 px-5 py-2 text-sm font-bold text-emerald-100 backdrop-blur">
            {{ $news->category ?? 'Berita Yayasan' }}
        </span>

        <h1 class="page-title mt-6 text-4xl font-black leading-tight md:text-6xl">
            {{ $news->title }}
        </h1>

        <p class="page-text mt-6 text-emerald-100">
            Dipublikasikan pada
            {{ optional($news->published_at)->format('d M Y') ?? $news->created_at->format('d M Y') }}
        </p>
    </div>
</section>

<section class="bg-white px-6 py-20">
    <div class="mx-auto max-w-4xl">
        @if ($news->thumbnail)
            <img src="{{ asset($news->thumbnail) }}"
                class="h-full w-full object-cover">
        @endif
        <article class="story-card rounded-[3rem] border border-emerald-100 bg-white p-8 shadow-2xl shadow-emerald-900/5 md:p-12">
            <div class="mb-10 h-80 rounded-[2rem] bg-gradient-to-br from-emerald-500 to-lime-400">
                @if ($news->thumbnail)
                    <img src="{{ asset($news->thumbnail) }}"
                    class="h-full w-full object-cover">
            @endif
            </div>

            <p class="text-xl font-bold leading-9 text-slate-700">
                {{ $news->excerpt }}
            </p>

            <div class="mt-10 space-y-6 text-lg leading-9 text-slate-600">
                {!! $news->content !!}
            </div>
        </article>

        <div class="mt-16">
            <h2 class="text-3xl font-black text-slate-900">
                Berita Terkait
            </h2>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @forelse ($relatedNews as $item)
                    <a href="{{ route('news.show', $item) }}"
                       class="rounded-[2rem] bg-emerald-50 p-6 transition hover:-translate-y-2 hover:bg-emerald-100">
                        <span class="text-sm font-bold text-emerald-700">
                            {{ $item->category ?? 'Umum' }}
                        </span>

                        <h3 class="mt-3 font-black leading-snug text-slate-900">
                            {{ $item->title }}
                        </h3>
                    </a>
                @empty
                    <p class="text-slate-500">Belum ada berita terkait.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection