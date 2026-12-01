@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Berita</h1>
    <a href="/admin/news" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <form action="/admin/news/{{ $news->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">Judul</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $news->title) }}" required>
            </div>
            <div class="form-group">
                <label for="summary">Ringkasan</label>
                <textarea name="summary" id="summary" class="form-control" rows="3">{{ old('summary', $news->summary) }}</textarea>
            </div>
            <div class="form-group">
                <label for="content">Isi Berita</label>
                <textarea name="content" id="content" class="form-control" rows="6">{{ old('content', $news->content) }}</textarea>
            </div>
            <div class="form-group">
                <label for="image">Gambar Dokumentasi</label>
                <input type="file" name="image" id="image" class="form-control-file" accept="image/*">
                @if($news->image_path)
                    <div class="mt-2">
                        <img src="{{ asset($news->image_path) }}" alt="Gambar Berita" class="img-fluid rounded" style="max-height:140px;">
                    </div>
                @endif
            </div>
            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="published" name="published" {{ old('published', $news->published) ? 'checked' : '' }}>
                <label class="form-check-label" for="published">Publikasikan</label>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection

