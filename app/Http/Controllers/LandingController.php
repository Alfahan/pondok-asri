<?php

namespace App\Http\Controllers;

use App\Models\News;
use Inertia\Inertia;

class LandingController extends Controller
{
    /**
     * Landing page publik: daftar berita yang sudah terbit.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $news = News::query()
            ->with('author:id,name')
            ->where('status', 'published')
            ->latest('published_at')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('Landing/Index', [
            'news' => $news,
        ]);
    }

    /**
     * Detail berita publik.
     *
     * @param  \App\Models\News  $news
     * @return \Illuminate\Http\Response
     */
    public function show(News $news)
    {
        abort_unless($news->status === 'published', 404);

        $news->load('author:id,name');

        return Inertia::render('Landing/Show', [
            'news' => $news,
        ]);
    }
}
