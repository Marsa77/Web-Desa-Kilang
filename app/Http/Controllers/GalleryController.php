<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    // Public View
    public function publicIndex()
    {
        $galleries = Gallery::latest()->get();

        return view('pages.village-info.gallery', compact('galleries'));
    }

    // Admin List
    public function adminIndex()
    {
        $galleries = Gallery::latest()->get();

        return view('pages.admin.gallery.index', compact('galleries'));
    }

    // Show Create Form
    public function create()
    {
        return view('pages.admin.gallery.create');
    }

    // Store New Gallery
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'gallery_'.time().'_'.preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $directory = public_path('galeri');
            if (! file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
            $file->move($directory, $filename);
            $path = 'galeri/'.$filename;
        }

        Gallery::create([
            'title' => $request->title,
            'image' => $path,
            'description' => $request->description,
        ]);

        return redirect('/admin/gallery')->with('success', 'Foto berhasil ditambahkan');
    }

    // Show Edit Form
    public function edit(Gallery $gallery)
    {
        return view('pages.admin.gallery.edit', compact('gallery'));
    }

    // Update Gallery
    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image && file_exists(public_path($gallery->image))) {
                @unlink(public_path($gallery->image));
            }
            $file = $request->file('image');
            $filename = 'gallery_'.time().'_'.preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $directory = public_path('galeri');
            if (! file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
            $file->move($directory, $filename);
            $gallery->image = 'galeri/'.$filename;
        }

        $gallery->title = $request->title;
        $gallery->description = $request->description;
        $gallery->save();

        return redirect('/admin/gallery')->with('success', 'Foto berhasil diperbarui');
    }

    // Delete Gallery
    public function destroy(Gallery $gallery)
    {
        if ($gallery->image && file_exists(public_path($gallery->image))) {
            @unlink(public_path($gallery->image));
        }
        $gallery->delete();

        return redirect('/admin/gallery')->with('success', 'Foto berhasil dihapus');
    }
}
