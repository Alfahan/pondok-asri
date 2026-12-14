<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Unit;
use App\Models\User;
use Inertia\Inertia;

class LandingController extends Controller
{
    /**
     * Landing page publik: berita unggulan + daftar berita terbit.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $featured = News::query()
            ->with('author:id,name')
            ->where('status', 'published')
            ->latest('published_at')
            ->latest()
            ->first();

        $news = News::query()
            ->with('author:id,name')
            ->where('status', 'published')
            ->when($featured, fn ($query) => $query->where('id', '!=', $featured->id))
            ->latest('published_at')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('Landing/Index', [
            'news' => $news,
            'featured' => $featured,
            'stats' => [
                'news' => News::where('status', 'published')->count(),
                'units' => Unit::count(),
                'warga' => User::whereNotNull('unit_id')->count(),
            ],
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
