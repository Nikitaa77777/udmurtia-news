<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicNewsController extends Controller
{
    public function index(Request $request)
    {
        $sliderNews = News::where('is_published', true)
            ->whereNotNull('image')->orderBy('created_at', 'desc')->take(5)->get();

        $query = News::where('is_published', true);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        switch ($request->get('sort', 'new')) {
            case 'old':   $query->orderBy('created_at', 'asc');  break;
            case 'az':    $query->orderBy('title', 'asc');       break;
            case 'za':    $query->orderBy('title', 'desc');      break;
            default:      $query->orderBy('created_at', 'desc');
        }

        $news = $query->paginate(6)->withQueryString();

        $categories = Category::all();

        return view('index', compact('news', 'categories', 'sliderNews'));
    }

    public function show($id)
    {
        $news = News::findOrFail($id);
        return view('news', compact('news'));
    }
}
