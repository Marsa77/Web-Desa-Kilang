@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Buat Berita</h1>
    <a href="/admin/news" class="btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="/admin/news" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="title">Judul</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="summary">Ringkasan</label>
                <textarea name="summary" id="summary" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="content">Isi Berita</label>
                <textarea name="content" id="content" class="form-control" rows="6"></textarea>
            </div>
            <div class="form-group">
                <label for="image">Gambar Dokumentasi</label>
                <input type="file" name="image" id="image" class="form-control-file" accept="image/*">
            </div>
            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="published" name="published" checked>
                <label class="form-check-label" for="published">Publikasikan</label>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection

