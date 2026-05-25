@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 px-6 pt-40 pb-28">
    <div class="absolute -left-24 top-32 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
    <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-lime-300/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl gap-14 lg:grid-cols-2 lg:items-start">
        <div>
            <span class="page-badge rounded-full bg-white px-5 py-2 text-sm font-bold text-emerald-700 shadow-sm">
                PPDB Online
            </span>

            <h1 class="page-title mt-6 text-5xl font-black leading-tight text-slate-950 md:text-7xl">
                Pendaftaran
                <span class="bg-gradient-to-r from-emerald-600 to-lime-500 bg-clip-text text-transparent">
                    Santri Baru
                </span>
            </h1>

            <p class="page-text mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                Isi formulir berikut untuk mendaftar ke RA atau Madrasah Diniyah.
                Tim admin yayasan akan menghubungi melalui WhatsApp.
            </p>

            <div class="mt-10 grid gap-5 sm:grid-cols-2">
                <div class="about-card rounded-[2rem] bg-white p-6 shadow-xl shadow-emerald-900/5">
                    <div class="text-4xl">🎓</div>
                    <h3 class="mt-4 font-black text-slate-900">RA</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Untuk pendidikan anak usia dini berbasis Islam.
                    </p>
                </div>

                <div class="about-card rounded-[2rem] bg-emerald-600 p-6 text-white shadow-xl shadow-emerald-900/20">
                    <div class="text-4xl">📖</div>
                    <h3 class="mt-4 font-black">Madrasah Diniyah</h3>
                    <p class="mt-2 text-sm leading-6 text-emerald-50">
                        Untuk pendidikan agama Islam anak dan remaja.
                    </p>
                </div>
            </div>
        </div>

        <div class="page-card rounded-[3rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/10 backdrop-blur-xl md:p-8">
           <form action="{{ route('ppdb.store') }}" method="POST" class="space-y-5">
                @csrf
            @if (session('success'))
                <div class="rounded-2xl bg-emerald-100 px-5 py-4 font-bold text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl bg-red-50 px-5 py-4 text-sm font-bold text-red-600">
                    Mohon periksa kembali data pendaftaran.
                </div>
            @endif
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Nama Lengkap Calon Santri
                    </label>
                    <input type="text" name="nama_santri"
                           class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 outline-none transition focus:border-emerald-500 focus:bg-white"
                           placeholder="Masukkan nama lengkap">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Pilih Lembaga
                    </label>
                    <select name="lembaga"
                            class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 outline-none transition focus:border-emerald-500 focus:bg-white">
                        <option value="">-- Pilih Lembaga --</option>
                        <option value="RA">RA</option>
                        <option value="Madrasah Diniyah">Madrasah Diniyah</option>
                    </select>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Tempat Lahir
                        </label>
                        <input type="text" name="tempat_lahir"
                               class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 outline-none transition focus:border-emerald-500 focus:bg-white"
                               placeholder="Contoh: Jakarta">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Tanggal Lahir
                        </label>
                        <input type="date" name="tanggal_lahir"
                               class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 outline-none transition focus:border-emerald-500 focus:bg-white">
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Jenis Kelamin
                    </label>
                    <select name="jenis_kelamin"
                            class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 outline-none transition focus:border-emerald-500 focus:bg-white">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Nama Orang Tua / Wali
                    </label>
                    <input type="text" name="nama_wali"
                           class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 outline-none transition focus:border-emerald-500 focus:bg-white"
                           placeholder="Masukkan nama wali">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Nomor WhatsApp
                    </label>
                    <input type="text" name="whatsapp"
                           class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 outline-none transition focus:border-emerald-500 focus:bg-white"
                           placeholder="Contoh: 08123456789">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Alamat Lengkap
                    </label>
                    <textarea name="alamat" rows="4"
                              class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 outline-none transition focus:border-emerald-500 focus:bg-white"
                              placeholder="Masukkan alamat lengkap"></textarea>
                </div>

                <button type="submit"
                        class="w-full rounded-full bg-emerald-600 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/30 transition hover:-translate-y-1 hover:bg-emerald-700">
                    Kirim Pendaftaran
                </button>
            </form>
        </div>
    </div>
</section>
@endsection