@extends('layouts.auth')

@section('content')
<section class="relative min-h-screen overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 text-slate-900">
    <div class="absolute -left-40 top-0 h-[520px] w-[520px] rounded-full bg-emerald-300/30 blur-3xl"></div>
    <div class="absolute right-0 top-40 h-[520px] w-[520px] rounded-full bg-lime-300/30 blur-3xl"></div>

    <div id="sidebarOverlay"
         class="fixed inset-0 z-40 hidden bg-black/40 backdrop-blur-sm lg:hidden">
    </div>

    <div class="fixed left-5 top-5 z-[999] lg:hidden">
        <button id="mobileMenuButton"
                class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white shadow-2xl shadow-emerald-900/10 backdrop-blur-xl">
            <span class="text-2xl">☰</span>
        </button>
    </div>

    <div class="relative flex min-h-screen">
        @include('layouts.admin.sidebar')

        <main class="flex-1 p-5 pt-24 md:p-8 md:pt-24 lg:p-10">
            @yield('admin-content')
        </main>
    </div>
</section>
@endsection