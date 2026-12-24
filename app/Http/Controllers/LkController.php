<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class LkController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $myNews = News::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('lk', compact('user', 'myNews'));
    }

    public function store(Request $request)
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
            $request->file('image')->move(public_path('img'), $imageName);
        }

        News::create([
            'title'        => $request->title,
            'text'         => $request->text,
            'category_id'  => $request->category_id,
            'district_id'  => $request->input('district_id') ?: null,
            'user_id'      => auth()->id(),
            'image'        => $imageName,
            'is_published' => true,
        ]);

        return back()->with('success', 'Новость успешно опубликована!');
    }

    public function update(Request $request, $id)
    {
        $news = News::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'text'        => 'required|string|min:10',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        if ($request->hasFile('image')) {
            if ($news->image) {
                $old = public_path('img/' . $news->image);
                if (file_exists($old)) {
                    unlink($old);
                }
            }
            $news->image = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('img'), $news->image);
        }

        $news->title       = $request->title;
        $news->text        = $request->text;
        $news->category_id = $request->category_id;
        $news->district_id = $request->input('district_id') ?: null;
        $news->save();

        return back()->with('success');
    }
    public function destroy($id)
    {
        $news = News::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        if ($news->image) {
            $path = public_path('public/img/' . $news->image);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $news->delete();

        return back()->with('success');
    }
}
