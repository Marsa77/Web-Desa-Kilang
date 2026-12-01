<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function adminIndex()
    {
        $items = News::orderBy('created_at', 'desc')->paginate(10);

        return view('pages.news.admin-index', compact('items'));
    }

    public function create()
    {
        return view('pages.news.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'summary' => 'nullable|string|max:500',
                'content' => 'nullable|string',
                'image' => 'nullable|image|max:3072',
            ]);

            $path = null;
            if ($request->hasFile('image')) {
                if (! file_exists(public_path('news'))) {
                    mkdir(public_path('news'), 0755, true);
                }
                $file = $request->file('image');
                $name = time().'_'.preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
                $file->move(public_path('news'), $name);
                $path = 'news/'.$name;
            }

            News::create([
                'title' => $request->input('title'),
                'summary' => $request->input('summary'),
                'content' => $request->input('content'),
                'image_path' => $path,
                'published' => $request->has('published'),
            ]);

            return redirect('/admin/news')->with('success', 'Berita berhasil dipublikasikan');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menyimpan berita: '.$e->getMessage());
        }
    }

    public function show(News $news)
    {
        if (! $news->published) {
            abort(404);
        }

        return view('pages.news.show', compact('news'));
    }

    public function publicIndex()
    {
        $items = News::where('published', true)
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        return view('pages.news.public-index', compact('items'));
    }

    public function edit(News $news)
    {
        return view('pages.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'summary' => 'nullable|string|max:500',
                'content' => 'nullable|string',
                'image' => 'nullable|image|max:3072',
            ]);

            $data = [
                'title' => $request->input('title'),
                'summary' => $request->input('summary'),
                'content' => $request->input('content'),
                'published' => $request->has('published'),
            ];

            if ($request->hasFile('image')) {
                if (! file_exists(public_path('news'))) {
                    mkdir(public_path('news'), 0755, true);
                }
                $file = $request->file('image');
                $name = time().'_'.preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
                $file->move(public_path('news'), $name);
                $data['image_path'] = 'news/'.$name;
            }

            $news->update($data);

            return redirect('/admin/news')->with('success', 'Berita berhasil diperbarui');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memperbarui berita: '.$e->getMessage());
        }
    }

    public function destroy(News $news)
    {
        try {
            if ($news->image_path) {
                $path = public_path($news->image_path);
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
            $news->delete();

            return redirect('/admin/news')->with('success', 'Berita berhasil dihapus');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghapus berita: '.$e->getMessage());
        }
    }
}
