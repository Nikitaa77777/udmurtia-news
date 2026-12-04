<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\News;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::withCount('news')->get();
        return view('districts', compact('districts'));
    }

    public function show($id)
    {
        $district = District::findOrFail($id);
        $news = News::where('district_id', $id)->where('is_published', true)->orderBy('created_at', 'desc')->paginate(6);
        return view('district', compact('district', 'news'));
    }
}
