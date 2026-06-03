<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $websiteSetting?->site_name ?? 'Yayasan Islam' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-emerald-50 text-slate-900 antialiased">

    <header class="fixed left-0 right-0 top-0 z-50 px-4">
        <nav class="mx-auto mt-4 flex max-w-7xl items-center justify-between rounded-full border border-white/60 bg-white/85 px-5 py-3 shadow-xl shadow-emerald-900/10 backdrop-blur-xl md:px-6 md:py-4">

            <a href="/" class="flex min-w-0 items-center gap-3">
                @if ($websiteSetting?->logo)
                    <img src="{{ asset($websiteSetting->logo) }}"
                         class="h-11 w-11 shrink-0 rounded-full object-cover shadow-lg">
                @else
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-lime-400 text-lg font-black text-white shadow-lg">
                        Y
                    </div>
                @endif

                <div class="min-w-0">
                    <p class="truncate text-sm font-black leading-none text-emerald-700">
                        {{ $websiteSetting?->site_name ?? 'Yayasan Islam' }}
                    </p>

                    <p class="mt-1 truncate text-xs font-semibold text-slate-500">
                        {{ $websiteSetting?->tagline ?? 'Pendidikan & Dakwah' }}
                    </p>
                </div>
            </a>

            <div class="hidden items-center gap-6 text-sm font-bold text-slate-700 lg:flex">
                <a href="/" class="flex items-center gap-2 transition hover:text-emerald-600">
                    <i data-lucide="home" class="h-4 w-4"></i>
                    Beranda
                </a>

                <a href="/tentang-yayasan" class="flex items-center gap-2 transition hover:text-emerald-600">
                    <i data-lucide="building-2" class="h-4 w-4"></i>
                    Tentang
                </a>

                <div class="group relative">
                    <button type="button"
                            class="flex items-center gap-2 transition hover:text-emerald-600">
                        <i data-lucide="graduation-cap" class="h-4 w-4"></i>
                        Lembaga
                        <i data-lucide="chevron-down" class="h-4 w-4"></i>
                    </button>

                    <div class="invisible absolute left-1/2 top-full z-50 mt-5 w-80 -translate-x-1/2 rounded-[2rem] border border-emerald-100 bg-white/95 p-3 opacity-0 shadow-2xl shadow-emerald-900/10 backdrop-blur-xl transition-all duration-300 group-hover:visible group-hover:mt-3 group-hover:opacity-100">
                        @forelse ($navbarInstitutions as $institution)
                            <a href="{{ route('institutions.show', $institution) }}"
                               class="flex items-center gap-3 rounded-2xl px-4 py-3 transition hover:bg-emerald-50">
                                @if ($institution->logo)
                                    <img src="{{ asset($institution->logo) }}"
                                         class="h-11 w-11 rounded-xl object-cover">
                                @else
                                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-lime-400 text-white">
                                        🏫
                                    </div>
                                @endif

                                <div>
                                    <p class="font-black text-slate-900">
                                        {{ $institution->name }}
                                    </p>
                                    <p class="text-xs font-semibold text-slate-500">
                                        {{ $institution->type ?? 'Lembaga Yayasan' }}
                                    </p>
                                </div>
                            </a>
                        @empty
                            <div class="rounded-2xl bg-emerald-50 p-4 text-sm font-bold text-emerald-700">
                                Belum ada lembaga.
                            </div>
                        @endforelse
                    </div>
                </div>

                <a href="/berita" class="flex items-center gap-2 transition hover:text-emerald-600">
                    <i data-lucide="newspaper" class="h-4 w-4"></i>
                    Berita
                </a>

                <a href="/kontak" class="flex items-center gap-2 transition hover:text-emerald-600">
                    <i data-lucide="phone" class="h-4 w-4"></i>
                    Kontak
                </a>
            </div>

            <div class="hidden items-center gap-3 lg:flex">
                <a href="/admin/login"
                   class="flex items-center gap-2 rounded-full border border-emerald-200 bg-white px-5 py-3 text-sm font-black text-emerald-700 shadow-lg shadow-emerald-900/5 transition hover:-translate-y-0.5 hover:bg-emerald-50">
                    <i data-lucide="shield-check" class="h-4 w-4"></i>
                    Login
                </a>

                <a href="/ppdb"
                   class="flex items-center gap-2 rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-6 py-3 text-sm font-black text-white shadow-lg shadow-emerald-600/30 transition hover:-translate-y-0.5">
                    <i data-lucide="sparkles" class="h-4 w-4"></i>
                    PPDB
                </a>
            </div>

            <button id="publicMobileMenuButton"
                    type="button"
                    class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 lg:hidden">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>
        </nav>
    </header>

    <div id="publicMobileMenu"
         class="fixed inset-0 z-[60] hidden bg-emerald-950/40 backdrop-blur-sm lg:hidden">
        <div class="ml-auto h-full w-[85%] max-w-sm overflow-y-auto bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-black text-slate-900">
                    Menu
                </h3>

                <button id="publicMobileMenuClose"
                        type="button"
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <div class="mt-8 space-y-3">
                <a href="/" class="flex items-center gap-3 rounded-2xl bg-emerald-50 px-5 py-4 font-black text-emerald-700">
                    <i data-lucide="home" class="h-5 w-5"></i>
                    Beranda
                </a>

                <a href="/tentang-yayasan" class="flex items-center gap-3 rounded-2xl px-5 py-4 font-bold text-slate-700 hover:bg-emerald-50">
                    <i data-lucide="building-2" class="h-5 w-5"></i>
                    Tentang
                </a>

                <div class="rounded-2xl bg-slate-50 p-3">
                    <p class="px-2 pb-2 text-xs font-black uppercase tracking-widest text-slate-400">
                        Lembaga
                    </p>

                    <div class="space-y-2">
                        @forelse ($navbarInstitutions as $institution)
                            <a href="{{ route('institutions.show', $institution) }}"
                               class="flex items-center gap-3 rounded-xl bg-white px-3 py-3 font-bold text-slate-700">
                                @if ($institution->logo)
                                    <img src="{{ asset($institution->logo) }}"
                                         class="h-9 w-9 rounded-lg object-cover">
                                @else
                                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100">
                                        🏫
                                    </span>
                                @endif

                                <span>{{ $institution->name }}</span>
                            </a>
                        @empty
                            <p class="px-3 py-2 text-sm text-slate-500">
                                Belum ada lembaga.
                            </p>
                        @endforelse
                    </div>
                </div>

                <a href="/berita" class="flex items-center gap-3 rounded-2xl px-5 py-4 font-bold text-slate-700 hover:bg-emerald-50">
                    <i data-lucide="newspaper" class="h-5 w-5"></i>
                    Berita
                </a>

                <a href="/kontak" class="flex items-center gap-3 rounded-2xl px-5 py-4 font-bold text-slate-700 hover:bg-emerald-50">
                    <i data-lucide="phone" class="h-5 w-5"></i>
                    Kontak
                </a>

                <a href="/admin/login" class="flex items-center justify-center gap-3 rounded-2xl border border-emerald-200 bg-white px-5 py-4 font-black text-emerald-700">
                    <i data-lucide="shield-check" class="h-5 w-5"></i>
                    Login Admin
                </a>

                <a href="/ppdb" class="flex items-center justify-center gap-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-lime-500 px-5 py-4 font-black text-white">
                    <i data-lucide="sparkles" class="h-5 w-5"></i>
                    Daftar PPDB
                </a>
            </div>
        </div>
    </div>

    <main>
        @yield('content')
    </main>

    <script>
        const publicMobileMenuButton = document.getElementById('publicMobileMenuButton');
        const publicMobileMenu = document.getElementById('publicMobileMenu');
        const publicMobileMenuClose = document.getElementById('publicMobileMenuClose');

        publicMobileMenuButton?.addEventListener('click', () => {
            publicMobileMenu?.classList.remove('hidden');
        });

        publicMobileMenuClose?.addEventListener('click', () => {
            publicMobileMenu?.classList.add('hidden');
        });

        publicMobileMenu?.addEventListener('click', (event) => {
            if (event.target === publicMobileMenu) {
                publicMobileMenu.classList.add('hidden');
            }
        });

        lucide.createIcons();
    </script>

</body>
</html>