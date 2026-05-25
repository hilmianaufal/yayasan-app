@extends('layouts.auth')

@section('content')
<section class="relative flex min-h-screen items-center justify-center overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-lime-900 px-6 py-20">

    <div class="absolute -left-20 top-20 h-96 w-96 rounded-full bg-emerald-400/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-[500px] w-[500px] rounded-full bg-lime-400/20 blur-3xl"></div>

    <div class="relative w-full max-w-xl overflow-hidden rounded-[3rem] border border-white/10 bg-white/10 p-10 shadow-2xl backdrop-blur-xl">

        <div class="text-center">
            <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-emerald-400 to-lime-300 text-5xl shadow-2xl shadow-emerald-500/30">
                🕌
            </div>

            <h1 class="mt-8 text-5xl font-black text-white">
                Admin Login
            </h1>

            <p class="mt-4 text-lg leading-8 text-emerald-100">
                Masuk ke dashboard yayasan.
            </p>
        </div>

        <form action="/admin/login" method="POST" class="mt-10 space-y-5">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-bold text-white">
                    Email
                </label>

                <input type="email"
                       name="email"
                       class="w-full rounded-2xl border border-white/10 bg-white/10 px-5 py-4 text-white placeholder:text-white/40 outline-none backdrop-blur transition focus:border-lime-300"
                       placeholder="Masukkan email">
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-white">
                    Password
                </label>

                <input type="password"
                       name="password"
                       class="w-full rounded-2xl border border-white/10 bg-white/10 px-5 py-4 text-white placeholder:text-white/40 outline-none backdrop-blur transition focus:border-lime-300"
                       placeholder="Masukkan password">
            </div>

            <button type="submit"
                    class="w-full rounded-full bg-gradient-to-r from-emerald-400 to-lime-300 px-8 py-4 font-black text-emerald-950 shadow-2xl shadow-lime-300/20 transition hover:-translate-y-1">
                Masuk Dashboard
            </button>
        </form>

    </div>
</section>
@endsection