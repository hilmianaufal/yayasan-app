@php
    $menuGroups = [
        'Main Menu' => [
            ['label' => 'Dashboard', 'icon' => '🏠', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
        ],

        'Yayasan' => [
            ['label' => 'Profil Yayasan', 'icon' => '🏛️', 'route' => 'admin.foundation-profile.edit', 'active' => 'admin.foundation-profile.*'],
            ['label' => 'Setting Website', 'icon' => '⚙️', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*'],
        ],

        'Multi Lembaga' => [
            ['label' => 'Data Lembaga', 'icon' => '🏫', 'route' => 'admin.institutions.index', 'active' => 'admin.institutions.*'],
            ['label' => 'Guru & Staff', 'icon' => '👨‍🏫', 'route' => 'admin.institution-staff.index', 'active' => 'admin.institution-staff.*'],
            ['label' => 'Program', 'icon' => '⭐', 'route' => 'admin.institution-programs.index', 'active' => 'admin.institution-programs.*'],
            ['label' => 'Prestasi', 'icon' => '🏆', 'route' => 'admin.institution-achievements.index', 'active' => 'admin.institution-achievements.*'],
            ['label' => 'Agenda', 'icon' => '📅', 'route' => 'admin.institution-events.index', 'active' => 'admin.institution-events.*'],
        ],

        'Konten Website' => [
            ['label' => 'Hero Slider', 'icon' => '🎞️', 'route' => 'admin.hero.index', 'active' => 'admin.hero.*'],
            ['label' => 'Berita', 'icon' => '📰', 'route' => 'admin.news.index', 'active' => 'admin.news.*'],
            ['label' => 'Galeri', 'icon' => '🖼️', 'route' => 'admin.gallery.index', 'active' => 'admin.gallery.*'],
            ['label' => 'Download', 'icon' => '📥', 'route' => 'admin.downloads.index', 'active' => 'admin.downloads.*'],
        ],

        'PPDB' => [
            ['label' => 'Data PPDB', 'icon' => '📝', 'route' => 'admin.ppdb.index', 'active' => 'admin.ppdb.*'],
        ],
    ];
@endphp

<aside id="adminSidebar"
       class="admin-sidebar fixed left-0 top-0 z-50 flex h-screen w-80 -translate-x-full flex-col border-r border-emerald-100 bg-white/95 shadow-2xl shadow-emerald-900/10 backdrop-blur-2xl transition-all duration-300 lg:relative lg:translate-x-0">

    <div class="border-b border-emerald-100 p-6">
        <div class="flex items-center gap-4">

            {{-- Logo --}}
            @if ($websiteSetting?->logo)
                <img src="{{ asset($websiteSetting->logo) }}"
                    class="h-14 w-14 shrink-0 rounded-2xl bg-white object-cover shadow-xl shadow-emerald-600/20">
            @else
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-600 to-lime-500 text-2xl font-black text-white shadow-xl shadow-emerald-600/25">
                    Y
                </div>
            @endif

            {{-- Text --}}
            <div class="min-w-0">
                <h2 class="text-lg font-black text-slate-900">
                    {{ $websiteSetting?->site_name ?? 'Admin Yayasan' }}
                </h2>

                <p class="text-xs font-bold text-slate-500">
                    {{ $websiteSetting?->tagline ?? 'Premium Panel' }}
                </p>
            </div>

        </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-4 py-5">
        @foreach ($menuGroups as $groupTitle => $menus)
            <div class="mb-7">
                <p class="mb-3 px-3 text-[11px] font-black uppercase tracking-[0.22em] text-slate-400">
                    {{ $groupTitle }}
                </p>

                <div class="space-y-2">
                    @foreach ($menus as $menu)
                        @php
                            $isActive = request()->routeIs($menu['active']);
                        @endphp

                        <a href="{{ route($menu['route']) }}"
                           class="flex items-center gap-3 rounded-2xl px-3 py-3.5 font-bold transition-all duration-300
                           {{ $isActive
                                ? 'bg-gradient-to-r from-emerald-600 to-lime-500 text-white shadow-xl shadow-emerald-600/20'
                                : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">

                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-lg transition
                                {{ $isActive
                                    ? 'bg-white/20 text-white'
                                    : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $menu['icon'] }}
                            </span>

                            <span class="truncate">
                                {{ $menu['label'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <div class="border-t border-emerald-100 p-4">
        <a href="/"
           target="_blank"
           class="mb-3 flex w-full items-center justify-center gap-2 rounded-2xl bg-emerald-50 px-5 py-3 font-black text-emerald-700 transition hover:bg-emerald-100">
            🌐 Lihat Website
        </a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf

            <button class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-red-500 to-rose-500 px-5 py-3 font-black text-white shadow-xl shadow-red-500/20 transition hover:-translate-y-1">
                🚪 Logout
            </button>
        </form>
    </div>
</aside>