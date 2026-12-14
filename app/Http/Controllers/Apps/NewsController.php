<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $isPengurus = $user->isPengurus();

        $news = News::query()
            ->with('author:id,name')
            ->when(! $isPengurus, fn ($query) => $query->where('status', 'published'))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->q, function ($query, $value) {
                $query->where(function ($sub) use ($value) {
                    $sub->where('title', 'like', "%{$value}%")
                        ->orWhere('content', 'like', "%{$value}%");
                });
            })
            ->latest('published_at')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Apps/News/Index', [
            'news' => $news,
            'statuses' => config('perumahan.news_status'),
            'filters' => [
                'q' => $request->q,
                'status' => $request->status,
            ],
            'isPengurus' => $isPengurus,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return Inertia::render('Apps/News/Create', [
            'statuses' => config('perumahan.news_status'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => ['required', Rule::in(array_keys(config('perumahan.news_status')))],
            'allow_comments' => 'boolean',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        ]);

        $coverPath = $request->file('cover') ? $request->file('cover')->store('news', 'public') : null;

        News::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'slug' => News::makeUniqueSlug($request->title),
            'content' => $request->content,
            'cover_path' => $coverPath,
            'status' => $request->status,
            'allow_comments' => $request->boolean('allow_comments'),
            'published_at' => $request->status === 'published' ? now() : null,
        ]);

        return redirect()->route('apps.news.index')->with('success', 'Berita berhasil dibuat.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\News  $news
     * @return \Illuminate\Http\Response
     */
    public function edit(News $news)
    {
        return Inertia::render('Apps/News/Edit', [
            'news' => $news,
            'statuses' => config('perumahan.news_status'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\News  $news
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, News $news)
    {
        $this->validate($request, [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => ['required', Rule::in(array_keys(config('perumahan.news_status')))],
            'allow_comments' => 'boolean',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        ]);

        $coverPath = $news->cover_path;

        if ($request->file('cover')) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover')->store('news', 'public');
        }

        $news->update([
            'title' => $request->title,
            'slug' => News::makeUniqueSlug($request->title, $news->id),
            'content' => $request->content,
            'cover_path' => $coverPath,
            'status' => $request->status,
            'allow_comments' => $request->boolean('allow_comments'),
            'published_at' => $request->status === 'published' ? ($news->published_at ?? now()) : null,
        ]);

        return redirect()->route('apps.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\News  $news
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, News $news)
    {
        $user = $request->user();

        if (! $user->isPengurus() && $news->status !== 'published') {
            abort(404);
        }

        $news->load([
            'author:id,name',
            'comments.user:id,name',
            'comments.replies.user:id,name',
        ]);

        return Inertia::render('Apps/News/Show', [
            'news' => $news,
            'isPengurus' => $user->isPengurus(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\News  $news
     * @return \Illuminate\Http\Response
     */
    public function destroy(News $news)
    {
        if ($news->cover_path) {
            Storage::disk('public')->delete($news->cover_path);
        }

        $news->delete();

        return redirect()->route('apps.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
