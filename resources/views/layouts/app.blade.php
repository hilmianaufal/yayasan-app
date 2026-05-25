<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $websiteSetting?->site_name ?? 'Yayasan Islam' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-emerald-50 text-slate-900 antialiased">

    <header class="fixed top-0 left-0 right-0 z-50">
        <nav class="mx-auto mt-4 flex max-w-7xl items-center justify-between rounded-full border border-white/60 bg-white/80 px-6 py-4 shadow-xl shadow-emerald-900/10 backdrop-blur-xl">
        <a href="/" class="flex items-center gap-3">
            @if ($websiteSetting?->logo)
                <img src="{{ asset($websiteSetting->logo) }}"
                    class="h-11 w-11 rounded-full object-cover shadow-lg">
            @else
                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-lime-400 text-lg font-black text-white shadow-lg">
                    Y
                </div>
            @endif

            <div>
                <p class="text-sm font-bold leading-none text-emerald-700">
                    {{ $websiteSetting?->site_name ?? 'Yayasan Islam' }}
                </p>
                <p class="text-xs text-slate-500">
                    {{ $websiteSetting?->tagline ?? 'Pendidikan & Dakwah' }}
                </p>
            </div>
        </a>

            <div class="hidden items-center gap-8 text-sm font-medium text-slate-700 md:flex">
                <a href="/" class="hover:text-emerald-600">Beranda</a>
                <a href="/tentang-yayasan" class="hover:text-emerald-600">Tentang</a>
                <a href="/majelis-taklim" class="hover:text-emerald-600">Majelis Taklim</a>
                <a href="/madrasah-diniyah" class="hover:text-emerald-600">Madrasah</a>
                <a href="/ra" class="hover:text-emerald-600">RA</a>
                <a href="/kontak" class="hover:text-emerald-600">Kontak</a>
            </div>

            <a href="/ppdb" class="hidden rounded-full bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/30 transition hover:-translate-y-0.5 hover:bg-emerald-700 md:inline-flex">
                Daftar PPDB
            </a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

</body>
</html>