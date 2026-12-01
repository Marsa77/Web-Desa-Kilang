@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Perangkat Desa</h1>
            <p class="mb-0 text-sm text-gray-500">Data ini tampil pada halaman publik /pemerintah-desa</p>
        </div>
        <div>
            <a href="/pemerintah-desa" target="_blank" class="d-none d-sm-inline-block btn btn-sm btn-outline-primary shadow-sm">
                <i class="fas fa-external-link-alt fa-sm"></i> Lihat Halaman Publik
            </a>
            <a href="/admin/perangkat-desa/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Perangkat
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Perangkat Desa</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Kategori</th>
                            <th>Periode</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($officials as $official)
                            <tr>
                                <td>{{ $official->sort_order }}</td>
                                <td class="font-weight-bold text-gray-900">
                                    {{ filled($official->name) ? $official->name : '—' }}
                                </td>
                                <td>{{ $official->position }}</td>
                                <td>{{ $official->category_label }}</td>
                                <td>{{ $official->period ?? '-' }}</td>
                                <td>
                                    <a href="/admin/perangkat-desa/{{ $official->id }}/edit" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="/admin/perangkat-desa/{{ $official->id }}" method="POST" class="d-inline"
                                        data-confirm="Yakin ingin menghapus data perangkat ini?">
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
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data perangkat desa. Klik <strong>Tambah Perangkat</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
