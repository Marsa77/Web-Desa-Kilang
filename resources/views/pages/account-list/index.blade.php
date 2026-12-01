@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Daftar Akun Penduduk</h1>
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
                    <form action="/account-list" method="GET" class="mb-3">
                        <div class="form-row" style="gap:8px;">
                            <div class="col-md-4">
                                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                                    placeholder="Cari nama atau email">
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Aktif
                                    </option>
                                    <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>
                                        Menunggu</option>
                                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Tidak
                                        Aktif</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hovered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            @if ($users->count() < 1)
                                <tbody>
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada akun</td>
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
                                                @if ($user->status == 'approved')
                                                    <span class="badge-outline-success">Aktif</span>
                                                @else
                                                    <span class="badge-outline-danger">Tidak Aktif</span>
                                                @endif
                                            </td>

                                            {{-- Aksi --}}
                                            <td class="text-center">

                                                @if ($user->status == 'approved')
                                                    <form action="/user/{{ $user->id }}/reject" method="POST"
                                                        style="display:inline;">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-outline-danger btn-sm reject-confirm">
                                                            Non-Aktifkan
                                                        </button>
                                                    </form>
                                                @else
                                                    <form action="/user/{{ $user->id }}/approve-simple" method="POST"
                                                        style="display:inline;">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-outline-success btn-sm approve-confirm">
                                                            Aktifkan
                                                        </button>
                                                    </form>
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
        // SweetAlert approve
        document.querySelectorAll('.approve-confirm').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                let form = this.closest('form');

                Swal.fire({
                    title: 'Setujui Akun?',
                    text: "Akun ini akan diaktifkan.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Setujui!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // SweetAlert reject
        document.querySelectorAll('.reject-confirm').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                let form = this.closest('form');

                Swal.fire({
                    title: 'Non-Aktifkan Akun?',
                    text: "Akun ini akan dinonaktifkan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Non-Aktifkan!',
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
        /* Card */
        .card {
            border-radius: 10px;
            border: none;
        }

        .card-body {
            padding: 25px;
        }

        /* Header tabel */
        .table thead th {
            background: #0f172a;
            color: white !important;
            text-align: center;
            font-weight: 600;
            padding: 14px;
            border-bottom: none;
            font-size: 14px;
        }

        /* Rows tabel */
        .table tbody td {
            vertical-align: middle;
            padding: 12px;
            font-size: 14px;
            color: #4a4a4a;
        }

        .table tbody tr:hover {
            background-color: rgba(16, 185, 129, 0.06);
            transition: 0.2s ease-in-out;
        }

        /* Border tabel */
        .table-bordered {
            border: 1px solid #d6d9e5;
            border-radius: 6px;
            overflow: hidden;
        }

        .table-bordered td,
        .table-bordered th {
            border: 1px solid #e0e3ec;
        }

        /* Badge outline modern */
        .badge-outline-success {
            border: 1px solid #059669;
            color: #047857;
            background: #ecfdf5;
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 12px;
        }

        .badge-outline-danger {
            border: 1px solid #dc3545;
            color: #dc3545;
            background: #fbe8ea;
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 12px;
        }

        /* Tombol aksi */
        .btn-sm {
            padding: 6px 14px !important;
            font-size: 13px !important;
            border-radius: 6px !important;
            font-weight: 500 !important;
        }

        .btn-outline-success,
        .btn-outline-danger {
            border-width: 1.5px !important;
        }

        /* Responsive */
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
