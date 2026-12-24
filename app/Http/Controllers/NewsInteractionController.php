<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Http\Request;

class NewsInteractionController extends Controller
{
    public function show($id)
    {
        $news = News::with(['category', 'district', 'user', 'comments' => function($query) {
            $query->where('is_approved', true)->orderBy('created_at', 'desc');
        }, 'comments.user'])->findOrFail($id);

        $news->increment('views');

        $isLiked = false;
        if (auth()->check()) {
            $isLiked = Like::where('user_id', auth()->id())
                ->where('news_id', $news->id)
                ->exists();
        }

        return view('news', compact('news', 'isLiked'));
    }
    public function toggleLike($id)
    {
        $news = News::findOrFail($id);
        $userId = auth()->id();

        $like = Like::where('user_id', $userId)->where('news_id', $id)->first();

        if ($like) {
            $like->delete();
            return back()->with('success');
        } else {
            Like::create(['user_id' => $userId, 'news_id' => $id]);
            return back()->with('success');
        }
    }

    public function addComment(Request $request, $id)
    {
        $request->validate([
            'text' => 'required|string|min:2|max:500',
        ]);

        Comment::create([
            'user_id'     => auth()->id(),
            'news_id'     => $id,
            'text'        => $request->text,
            'is_approved' => false,
        ]);

        return back()->with('success', 'Комментарий отправлен на модерацию');
    }
    public function deleteComment($id)
    {
        $comment = Comment::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $comment->delete();

        return back()->with('success');
    }
}
