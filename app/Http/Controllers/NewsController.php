<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::where('is_published', true)
            ->latest('published_at')
            ->paginate(9);

        return view('pages.berita', compact('news'));
    }

    public function show(News $news)
    {
        abort_if(! $news->is_published, 404);

        $relatedNews = News::where('is_published', true)
            ->where('id', '!=', $news->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.detail-berita', compact('news', 'relatedNews'));
    }
}