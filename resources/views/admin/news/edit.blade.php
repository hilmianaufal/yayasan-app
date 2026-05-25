@extends('layouts.auth')

@section('content')
<section class="relative min-h-screen overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-lime-50 text-slate-900">
    <div class="absolute -left-40 top-0 h-[520px] w-[520px] rounded-full bg-emerald-300/30 blur-3xl"></div>
    <div class="absolute right-0 top-40 h-[520px] w-[520px] rounded-full bg-lime-300/30 blur-3xl"></div>

    <div class="relative flex min-h-screen">
@include('layouts.admin.sidebar')

        <main class="flex-1 p-5 md:p-8 lg:p-10">
            <div class="admin-topbar rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-emerald-900/5 backdrop-blur-2xl">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
                    <div>
                        <div class="inline-flex rounded-full bg-emerald-100 px-5 py-2 text-sm font-black text-emerald-700">✏️ Edit Konten</div>
                        <h1 class="mt-5 text-4xl font-black text-slate-950 md:text-6xl">Edit Berita</h1>
                        <p class="mt-3 text-slate-600">Perbarui artikel, pengumuman, atau kabar kegiatan yayasan.</p>
                    </div>

                    <a href="{{ route('admin.news.index') }}" class="rounded-full bg-emerald-100 px-7 py-4 font-black text-emerald-700">← Kembali</a>
                </div>
            </div>

            <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data" class="admin-panel mt-8 rounded-[2.5rem] border border-white bg-white/80 p-8 shadow-2xl shadow-emerald-900/5 backdrop-blur-xl">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="mb-6 rounded-3xl bg-red-100 px-6 py-5 font-black text-red-700">
                        Mohon periksa kembali form berita.
                    </div>
                @endif

                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="lg:col-span-2">
                        <label class="mb-2 block text-sm font-black text-slate-700">Judul Berita</label>
                        <input type="text" name="title" value="{{ old('title', $news->title) }}"
                               class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-black text-slate-700">Kategori</label>
                        <input type="text" name="category" value="{{ old('category', $news->category) }}"
                               class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-black text-slate-700">Status Publikasi</label>
                        <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4">
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $news->is_published)) class="h-5 w-5 rounded border-emerald-300 text-emerald-600">
                            <span class="font-black text-slate-700">Publikasikan berita</span>
                        </label>
                    </div>

                    @if ($news->thumbnail)
                        <div class="lg:col-span-2">
                            <label class="mb-2 block text-sm font-black text-slate-700">Thumbnail Saat Ini</label>
                            <img src="{{ asset($news->thumbnail) }}" class="h-64 w-full rounded-[2rem] object-cover shadow-xl">
                        </div>
                    @endif

                    <div class="lg:col-span-2">
                        <label class="mb-2 block text-sm font-black text-slate-700">Ganti Thumbnail</label>
                        <input type="file" name="thumbnail" accept="image/*"
                               class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white">
                    </div>

                    <div class="lg:col-span-2">
                        <label class="mb-2 block text-sm font-black text-slate-700">Ringkasan</label>
                        <textarea name="excerpt" rows="3"
                                  class="w-full rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 font-bold text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white">{{ old('excerpt', $news->excerpt) }}</textarea>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="mb-2 block text-sm font-black text-slate-700">Isi Berita</label>

                        <div class="overflow-hidden rounded-[2rem] border border-emerald-100 bg-white shadow-lg">
                            <div class="flex flex-wrap gap-2 border-b border-emerald-100 bg-emerald-50 p-4">
                                <button type="button" onclick="formatText('bold')" class="rounded-xl bg-white px-4 py-2 font-black shadow">B</button>
                                <button type="button" onclick="formatText('italic')" class="rounded-xl bg-white px-4 py-2 italic shadow">I</button>
                                <button type="button" onclick="formatText('underline')" class="rounded-xl bg-white px-4 py-2 underline shadow">U</button>
                                <button type="button" onclick="formatText('insertUnorderedList')" class="rounded-xl bg-white px-4 py-2 shadow">• List</button>
                                <button type="button" onclick="formatText('formatBlock', 'h2')" class="rounded-xl bg-white px-4 py-2 font-black shadow">H2</button>
                            </div>

                            <div id="editor" contenteditable="true" class="min-h-[400px] cursor-text p-6 text-lg leading-8 text-slate-700 outline-none">
                                {!! old('content', $news->content) !!}
                            </div>

                            <input type="hidden" name="content" id="contentInput">
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-col gap-4 md:flex-row">
                    <button type="submit" class="rounded-full bg-gradient-to-r from-emerald-600 to-lime-500 px-8 py-4 font-black text-white shadow-xl shadow-emerald-600/25 transition hover:-translate-y-1">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.news.index') }}" class="rounded-full bg-emerald-100 px-8 py-4 text-center font-black text-emerald-700">
                        Batal
                    </a>
                </div>
            </form>
        </main>
    </div>
</section>

<script>
    const editor = document.getElementById('editor');
    const contentInput = document.getElementById('contentInput');

    function syncContent() {
        contentInput.value = editor.innerHTML;
    }

    function formatText(command, value = null) {
        document.execCommand(command, false, value);
        editor.focus();
        syncContent();
    }

    editor.addEventListener('input', syncContent);
    document.querySelector('form').addEventListener('submit', syncContent);

    syncContent();
</script>
@endsection