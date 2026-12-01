@extends('layouts.app')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Hasil Pencarian</h1>
    <a href="javascript:history.back()" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

{{-- Flash Messages --}}
@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Search Form --}}
<div class="row mb-4">
    <div class="col">
        <div class="card shadow">
            <div class="card-body">
                <form action="/search" method="GET" class="form-inline">
                    @csrf
                    <div class="input-group w-100">
                        <input type="text" name="q" class="form-control"
                            placeholder="Cari aduan..."
                            value="{{ $query }}" required>
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i> Cari
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Results --}}
@if($isAdmin)
{{-- Admin Results --}}

{{-- Complaints Results --}}
<div class="row mb-4">
    <div class="col">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-scroll"></i> Aduan ({{ $complaints->count() }})
                </h6>
            </div>
            <div class="card-body">
                @if($complaints->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Warga</th>
                                <th>Judul</th>
                                <th>Isi Aduan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($complaints as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->resident->name ?? 'Tidak Diketahui' }}</td>
                                <td>{{ $item->title }}</td>
                                <td class="text-wrap text-break">{{ Str::limit($item->content, 100) }}</td>
                                <td>
                                    <span class="badge 
                                                @if($item->status == 'new') bg-warning
                                                @elseif($item->status == 'processing') bg-info
                                                @else bg-success @endif">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td>{{ $item->report_date_label }}</td>
                                <td>
                                    <a href="/admin/complaint" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-center text-muted">Tidak ada aduan yang ditemukan untuk "{{ $query }}"</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Residents Results --}}
<div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-users"></i> Penduduk ({{ $residents->count() }})
                </h6>
            </div>
            <div class="card-body">
                @if($residents->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Jenis Kelamin</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($residents as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nik }}</td>
                                <td>{{ $item->name }}</td>
                                <td class="text-wrap text-break">{{ Str::limit($item->address, 100) }}</td>
                                <td>{{ $item->gender_label }}</td>
                                <td>
                                    <span class="badge 
                                                @if($item->status == 'active') bg-success
                                                @elseif($item->status == 'moved') bg-warning
                                                @else bg-secondary @endif">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <a href="/resident/{{ $item->id }}/edit" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-center text-muted">Tidak ada penduduk yang ditemukan untuk "{{ $query }}"</p>
                @endif
            </div>
        </div>
    </div>
</div>

@else
{{-- User Results --}}
<div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-scroll"></i> Aduan Saya ({{ $complaints->count() }})
                </h6>
            </div>
            <div class="card-body">
                @if($complaints->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Isi Aduan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($complaints as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->title }}</td>
                                <td class="text-wrap text-break">{{ Str::limit($item->content, 100) }}</td>
                                <td>{{ $item->status_label }}</td>
                                <td>{{ $item->report_date_label }}</td>
                                <td>
                                    @if($item->status != 'completed')
                                    <a href="/complaint/{{ $item->id }}/edit" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    @endif
                                    <a href="/complaint" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-center text-muted">Tidak ada aduan yang ditemukan untuk "{{ $query }}"</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<style>
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    table {
        min-width: 800px;
    }

    table thead th {
        background: #0f172a;
        color: #fff;
        text-align: center;
    }

    table tbody tr:hover {
        background: #ecfdf5;
        transition: 0.2s ease;
    }
</style>

@endsection