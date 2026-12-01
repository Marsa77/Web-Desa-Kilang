@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Foto Galeri</h1>
        <a href="/admin/gallery" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Foto</h6>
        </div>
        <div class="card-body">
            <form action="/admin/gallery/{{ $gallery->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="title">Judul (Opsional)</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $gallery->title }}" placeholder="Masukkan judul foto">
                </div>
                <div class="form-group">
                    <label for="image">Foto (Biarkan kosong jika tidak ingin mengganti)</label>
                    <input type="file" class="form-control-file" id="image" name="image">
                    <small class="form-text text-muted">Format: jpg, jpeg, png. Maksimal 2MB.</small>
                    @if ($gallery->image)
                        <div class="mt-2">
                            <img src="{{ asset($gallery->image) }}" alt="Current Image" width="150">
                            <p class="text-muted small">Foto saat ini</p>
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <label for="description">Deskripsi (Opsional)</label>
                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="Masukkan deskripsi foto">{{ $gallery->description }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
@endsection
