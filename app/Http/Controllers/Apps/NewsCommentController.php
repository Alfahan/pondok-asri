<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsComment;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Validation\ValidationException;

class NewsCommentController extends Controller
{
    /**
     * Store a newly created comment.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\News  $news
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, News $news)
    {
        if (! $news->allow_comments) {
            return back()->with('error', 'Komentar pada berita ini dinonaktifkan.');
        }

        $this->validate($request, [
            'body' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:news_comments,id',
        ]);

        if ($request->parent_id) {
            $parent = NewsComment::find($request->parent_id);

            if (! $parent || $parent->news_id !== $news->id) {
                throw ValidationException::withMessages([
                    'parent_id' => 'Komentar induk tidak valid.',
                ]);
            }
        }

        NewsComment::create([
            'news_id' => $news->id,
            'user_id' => $request->user()->id,
            'parent_id' => $request->parent_id,
            'body' => $request->body,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }

    /**
     * Remove the specified comment (soft delete).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\News  $news
     * @param  \App\Models\NewsComment  $comment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, News $news, NewsComment $comment)
    {
        if ($comment->news_id !== $news->id) {
            abort(404);
        }

        $user = $request->user();

        if ($comment->user_id !== $user->id && ! $user->isPengurus()) {
            abort(403);
        }

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
