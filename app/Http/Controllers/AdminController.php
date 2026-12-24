<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use App\Models\District;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalNews = News::count();
        $publishedNews = News::where('is_published', true)->count();
        $draftNews = News::where('is_published', false)->count();

        return view('admin', compact('totalNews', 'publishedNews', 'draftNews'));
    }

    public function news(Request $request)
    {
        $query = News::with('category', 'district', 'user')->orderBy('id', 'desc');

        $search = $request->input('search');
        if ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        }

        $news = $query->paginate(10)->withQueryString();
        $categories = Category::all();
        $districts = District::all();

        return view('admin_news', compact('news', 'categories', 'districts', 'search'));
    }

    public function storeNews(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'text'        => 'required|string|min:10',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('public/img'), $imageName);
        }

        News::create([
            'title'        => $request->title,
            'text'         => $request->text,
            'category_id'  => $request->category_id,
            'district_id'  => $request->input('district_id') ?: null,
            'user_id'      => auth()->id(),
            'image'        => $imageName,
            'is_published' => $request->has('is_published') ? true : false,
        ]);

        return back()->with('success', 'Новость добавлена!');
    }

    public function updateNews(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'text'        => 'required|string|min:10',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($news->image) {
                $old = public_path('public/img/' . $news->image);
                if (file_exists($old)) {
                    unlink($old);
                }
            }
            $news->image = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('public/img'), $news->image);
        }

        $news->title        = $request->title;
        $news->text         = $request->text;
        $news->category_id  = $request->category_id;
        $news->district_id  = $request->input('district_id') ?: null;
        $news->is_published = $request->has('is_published') ? true : false;
        $news->save();

        return back()->with('success', 'Новость обновлена!');
    }

    public function destroyNews($id)
    {
        $news = News::findOrFail($id);

        if ($news->image) {
            $path = public_path('public/img/' . $news->image);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $news->delete();

        return back()->with('success', 'Новость удалена.');
    }

    public function categories()
    {
        $categories = Category::withCount('news')->paginate(15);
        return view('admin_categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100|unique:categories,name']);
        Category::create(['name' => $request->name]);
        return back()->with('success', 'Категория добавлена');
    }

    public function updateCategory(Request $request, $id)
    {
        $cat = Category::findOrFail($id);
        $request->validate(['name' => 'required|string|max:100']);
        $cat->name = $request->name;
        $cat->save();
        return back()->with('success', 'Категория обновлена');
    }

    public function destroyCategory($id)
    {
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Категория удалена');
    }

    public function users()
    {
        $users = User::withCount('comments')->with('comments.user')->orderBy('id')->paginate(10);
        return view('admin_users', compact('users'));
    }

    public function destroyUser($id)
    {
        if ($id == auth()->id()) {
            return back()->with('error', 'Себя удалить нельзя');
        }
        User::findOrFail($id)->delete();
        return back()->with('success', 'Пользователь удалён');
    }

    public function destroyComment($id)
    {
        Comment::findOrFail($id)->delete();
        return back()->with('success', 'Комментарий удалён');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        if ($id == auth()->id() && !$request->has('is_admin')) {
            return back()->with('error', 'Себя нельзя понизить из админов.');
        }

        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->is_admin = $request->has('is_admin') ? true : false;
        $user->save();

        return back()->with('success', 'Пользователь обновлён');
    }
    public function moderateComments()
    {
        $comments = Comment::with('user', 'news')
            ->where('is_approved', false)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin_moderate', compact('comments'));
    }

    public function approveComment($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->is_approved = true;
        $comment->save();

        return back()->with('success');
    }

    public function rejectComment($id)
    {
        Comment::findOrFail($id)->delete();
        return back()->with('success');
    }
}
