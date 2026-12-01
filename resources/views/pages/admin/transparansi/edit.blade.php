@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Dokumen Publik</h1>
        <a href="/admin/transparansi" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Dokumen</h6>
        </div>
        <div class="card-body">
            <form action="/admin/transparansi/{{ $document->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="category">Kategori <span class="text-danger">*</span></label>
                    <select class="form-control" id="category" name="category" required>
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('category', $document->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="title">Judul Dokumen <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title"
                        value="{{ old('title', $document->title) }}" required>
                </div>

                <div class="form-group">
                    <label for="year">Tahun</label>
                    <input type="number" class="form-control" id="year" name="year"
                        value="{{ old('year', $document->year) }}" min="2000" max="2100">
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $document->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="file">Berkas (biarkan kosong jika tidak ingin mengganti)</label>
                    <input type="file" class="form-control-file" id="file" name="file">
                    <small class="form-text text-muted">
                        Format: PDF, DOC/DOCX, XLS/XLSX, PPT/PPTX, ZIP/RAR, JPG, PNG. Maksimal 10MB.
                    </small>
                    @if ($document->file_path)
                        <div class="mt-2">
                            <a href="{{ asset($document->file_path) }}" target="_blank" rel="noopener"
                                class="btn btn-sm btn-light border">
                                <i class="fas fa-download"></i> Berkas saat ini
                            </a>
                        </div>
                    @endif
                </div>

                <div class="form-group form-check">
                    <input type="checkbox" class="form-check-input" id="published" name="published" value="1"
                        {{ old('published', $document->published) ? 'checked' : '' }}>
                    <label class="form-check-label" for="published">Tampilkan di halaman publik</label>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
@endsection
