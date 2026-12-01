@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Transparansi Desa / PPID</h1>
            <p class="mb-0 text-sm text-gray-500">Kelola dokumen publik yang tampil di halaman /transparansi</p>
        </div>
        <a href="/admin/transparansi/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Dokumen
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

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
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Dokumen Publik</h6>
            <a href="/transparansi" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-external-link-alt"></i> Lihat Halaman Publik
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Berkas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $index => $document)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="font-weight-bold text-gray-900">{{ $document->title }}</div>
                                    @if ($document->description)
                                        <div class="small text-muted">{{ Str::limit($document->description, 70) }}</div>
                                    @endif
                                </td>
                                <td>{{ $document->category_label }}</td>
                                <td>{{ $document->year ?? '-' }}</td>
                                <td>
                                    @if ($document->file_path)
                                        <a href="{{ asset($document->file_path) }}" target="_blank" rel="noopener"
                                            class="btn btn-sm btn-light border">
                                            <i class="fas fa-download"></i> Unduh
                                        </a>
                                    @else
                                        <span class="text-muted small">Belum ada</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($document->published)
                                        <span class="badge badge-success">Tampil</span>
                                    @else
                                        <span class="badge badge-secondary">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="/admin/transparansi/{{ $document->id }}/edit" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="/admin/transparansi/{{ $document->id }}" method="POST" class="d-inline"
                                        data-confirm="Yakin ingin menghapus dokumen ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada dokumen. Klik <strong>Tambah Dokumen</strong> untuk mengunggah dokumen publik.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
