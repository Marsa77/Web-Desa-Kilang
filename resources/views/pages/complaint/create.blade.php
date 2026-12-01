@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            {{ isset($complaint) ? 'Edit Aduan' : 'Buat Aduan' }}
        </h1>
    </div>

    @error('resident')
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @enderror

    <div class="row">
        <div class="col">
            <form action="{{ isset($complaint) ? '/complaint/' . $complaint->id : '/complaint' }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @if (isset($complaint))
                    @method('PUT')
                @endif

                <div class="card">
                    <div class="card-body">

                        <div class="form-group mb-3">
                            <label for="title">Judul</label>
                            <input type="text" name="title" id="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $complaint->title ?? '') }}">
                            @error('title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="content">Isi Aduan</label>
                            <textarea name="content" id="content" cols="30" rows="10"
                                class="form-control @error('content') is-invalid @enderror">{{ old('content', $complaint->content ?? '') }}</textarea>
                            @error('content')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="photo_prof">Bukti Foto</label>
                            <input type="file" name="photo_prof" id="photo_prof"
                                class="form-control @error('photo_prof') is-invalid @enderror">

                            @error('photo_prof')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror

                            @if (isset($complaint) && $complaint->photo_prof)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $complaint->photo_prof) }}" width="150"
                                        class="img-thumbnail">
                                </div>
                            @endif
                        </div>

                    </div>

                    <div class="card-footer d-flex justify-content-end" style="gap: 10px;">
                        <a href="/complaint" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">
                            {{ isset($complaint) ? 'Update' : 'Simpan' }}
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
@endsection
