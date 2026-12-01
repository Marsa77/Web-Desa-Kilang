@extends('layouts.app')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Aduan</h1>
    <a href="/complaint/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Buat Aduan
    </a>
</div>

{{-- Flash Messages --}}
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if (session('deleted'))
<div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
    {{ session('deleted') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Table --}}
<div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hovered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Isi Aduan</th>
                                <th>Status</th>
                                <th>Foto Bukti</th>
                                <th>Tanggal laporan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        @if ($complaints->count() < 1)
                            <tbody>
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data</td>
                            </tr>
                            </tbody>
                            @else
                            <tbody>
                                @foreach ($complaints as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $item->title }}</td>
                                    <td class="text-wrap text-break">{{ $item->content }}</td>
                                    <td>{{ $item->status_label }}</td>
                                    <td>
                                        @if (isset($item->photo_prof) && $item->photo_prof)
                                        <img src="{{ asset('storage/' . $item->photo_prof) }}" alt="Foto Bukti" style="max-width: 300px;">
                                        @else
                                        Tidak Ada
                                        @endif
                                    </td>
                                    <td>{{ $item->report_date_label }}</td>
                                    <td>
                                        <div class="d-flex align-items-center" style="gap: 6px;">
                                            <a href="/complaint/{{ $item->id }}"
                                                class="btn btn-info btn-sm d-flex align-items-center justify-content-center"
                                                style="height:32px;"
                                                title="Detail & Pesan">
                                                <i class="fas fa-comments"></i>
                                            </a>
                                            @if($item->status != 'completed')
                                            <a href="/complaint/{{ $item->id }}/edit"
                                                class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                style="width:32px; height:32px;"
                                                title="Edit Aduan">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            @endif

                                            @if($item->status == 'completed')
                                            <form action="/complaint/{{ $item->id }}" method="POST"
                                                class="form-delete">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-danger btn-sm d-flex align-items-center justify-content-center"
                                                    style="width:32px; height:32px;"
                                                    title="Hapus Aduan (Sudah Selesai)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            @else
                                            <span class="text-muted small" style="font-size: 0.75rem;">
                                                Hapus hanya untuk aduan selesai
                                            </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.form-delete').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Hapus Aduan?',
                text: "Aduan yang sudah diselesaikan akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#d33',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

<style>
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table {
        min-width: 1100px;
    }

    table th,
    table td {
        white-space: nowrap;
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
