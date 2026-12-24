<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicNewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with('category', 'district', 'user')->where('is_published', true);
        $search = $request->input('search');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('text', 'like', '%' . $search . '%');
            });
        }
        $categoryId = $request->input('category_id');
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $sort = $request->input('sort', 'new');
        if ($sort === 'old') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $news = $query->paginate(6)->withQueryString();

        $categories = Category::all();
        $sliderNews = News::where('is_published', true)->orderBy('created_at', 'desc')->take(5)->get();

        return view('index', compact('news', 'sliderNews', 'search', 'categories'));
    }

    public function show($id)
    {
        $news = News::findOrFail($id);
        return view('news', compact('news'));
    }
}
