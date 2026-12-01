@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Permintaan Akun</h1>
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

<div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hovered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Permintaan Akun</th>
                            </tr>
                        </thead>

                        @if ($users->count() < 1)
                            <tbody>
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada akun</td>
                            </tr>
                            </tbody>
                            @else
                            <tbody>
                                @foreach ($users as $user)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>

                                    <td>
                                        @if ($user->status == 'submitted')
                                        <div class="d-flex flex-column" style="gap: 5px;">
                                            {{-- Tombol Setujui Saja --}}
                                            <form action="/user/{{ $user->id }}/approve-simple" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                <button type="submit"
                                                    class="btn btn-primary btn-sm w-100 approve-simple-confirm">
                                                    <i class="fas fa-check-circle"></i> Setujui Saja
                                                </button>
                                            </form>

                                            {{-- Tombol Setujui & Tambah Penduduk --}}
                                            <a href="/user/{{ $user->id }}/approve"
                                                class="btn btn-success btn-sm w-100">
                                                <i class="fas fa-user-plus"></i> Setujui & Tambah Penduduk
                                            </a>

                                            {{-- Tombol Tolak --}}
                                            <form action="/user/{{ $user->id }}/reject" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm w-100 reject-confirm">
                                                    <i class="fas fa-times"></i> Tolak
                                                </button>
                                            </form>
                                        </div>
                                        @elseif ($user->status == 'approved')
                                        <span class="badge bg-success">Disetujui</span>
                                        @elseif ($user->status == 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                        @endif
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
    // SweetAlert SETUJUI SAJA
    document.querySelectorAll('.approve-simple-confirm').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            let form = this.closest('form');

            Swal.fire({
                title: 'Setujui Akun Saja?',
                html: "Akun ini akan diaktifkan <strong>tanpa</strong> menambahkan sebagai penduduk.<br><br>" +
                    "<small class='text-muted'>User ini tidak akan bisa membuat aduan.</small>",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Setujui Saja!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#059669'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // SweetAlert TOLAK
    document.querySelectorAll('.reject-confirm').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            let form = this.closest('form');

            Swal.fire({
                title: 'Tolak Akun?',
                text: "Akun ini akan ditolak dan tidak bisa login.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
<style>
    /* ===========================
                   GAYA TABEL PERMINTAAN AKUN
                   Sama seperti Data Penduduk
                ============================ */

    /* Header tabel */
    .table thead th {
        background: #0f172a;
        color: white !important;
        text-align: center;
        font-weight: 600;
        padding: 12px;
        border-bottom: none;
    }

    /* Sel tabel */
    .table tbody td {
        vertical-align: middle;
        padding: 10px;
        font-size: 14px;
    }

    /* Border tabel */
    .table-bordered {
        border: 1px solid #d1d3e2;
    }

    .table-bordered td,
    .table-bordered th {
        border: 1px solid #d1d3e2;
    }

    /* Hover Baris */
    .table tbody tr:hover {
        background-color: #ecfdf5;
    }

    /* Tombol Setujui & Tolak */
    .btn-success.btn-sm,
    .btn-danger.btn-sm {
        padding: 5px 12px;
        font-size: 13px;
        border-radius: 6px;
        font-weight: 500;
    }

    /* Badge Status */
    .badge {
        padding: 6px 10px;
        font-size: 12px;
        border-radius: 6px;
    }

    /* ===========================
                   RESPONSIVE
                ============================ */
    @media (max-width: 768px) {
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table td,
        .table th {
            white-space: nowrap;
        }
    }
</style>

@endsection