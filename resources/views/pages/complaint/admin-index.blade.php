@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Aduan Warga</h1>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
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
                                    <th>Nama Warga</th>
                                    <th>Judul</th>
                                    <th>Isi Aduan</th>
                                    <th>Status</th>
                                    <th>Foto Bukti</th>
                                    <th>Tanggal Laporan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            @if ($complaints->count() < 1)
                                <tbody>
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data</td>
                                    </tr>
                                </tbody>
                            @else
                                <tbody>
                                    @foreach ($complaints as $item)
                                        <tr>
                                            <td class="text-center">
                                                {{ $loop->iteration + ($complaints->currentPage() - 1) * $complaints->perPage() }}
                                            </td>
                                            <td>{{ $item->resident->name ?? 'Tidak Diketahui' }}</td>
                                            <td>{{ $item->title }}</td>
                                            <td class="text-wrap text-break">{{ Str::limit($item->content, 100) }}</td>
                                            <td>
                                                <span
                                                    class="badge 
                                                    @if ($item->status == 'new') bg-warning
                                                    @elseif($item->status == 'processing') bg-info
                                                    @else bg-success @endif">
                                                    {{ $item->status_label }}
                                                </span>
                                            </td>
                                            <td>
                                                @if (isset($item->photo_prof) && $item->photo_prof)
                                                    @php
                                                        $photoUrl = asset('storage/' . $item->photo_prof);
                                                    @endphp
                                                    <img src="{{ $photoUrl }}" alt="Foto Bukti"
                                                        style="max-width: 150px; cursor: pointer;"
                                                        onclick="showImageModal('{{ $photoUrl }}')">
                                                @else
                                                    Tidak Ada
                                                @endif
                                            </td>
                                            <td>{{ $item->report_date_label }}</td>
                                            <td>
                                                <div class="d-flex align-items-center flex-column" style="gap: 6px;">
                                                    <!-- Tombol untuk halaman detail & percakapan -->
                                                    <a href="/admin/complaint/{{ $item->id }}"
                                                        class="btn btn-info btn-sm w-100">
                                                        <i class="fas fa-comments"></i> Detail & Pesan
                                                    </a>

                                                    <!-- Form untuk update status -->
                                                    <form action="/admin/complaint/{{ $item->id }}/status"
                                                        method="POST" class="w-100">
                                                        @csrf
                                                        <select name="status" class="form-select form-select-sm"
                                                            onchange="this.form.submit()">
                                                            <option value="new"
                                                                {{ $item->status == 'new' ? 'selected' : '' }}>Baru
                                                            </option>
                                                            <option value="processing"
                                                                {{ $item->status == 'processing' ? 'selected' : '' }}>
                                                                Sedang Diproses</option>
                                                            <option value="completed"
                                                                {{ $item->status == 'completed' ? 'selected' : '' }}>
                                                                Selesai</option>
                                                        </select>
                                                    </form>

                                                    <!-- Tombol hapus hanya muncul jika status completed -->
                                                    @if ($item->status == 'completed')
                                                        <form action="/admin/complaint/{{ $item->id }}" method="POST"
                                                            class="form-delete w-100">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm w-100"
                                                                title="Hapus Aduan (Sudah Selesai)">
                                                                <i class="fas fa-trash"></i> Hapus
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Modal Detail -->
                                        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1"
                                            aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="detailModalLabel{{ $item->id }}">
                                                            Detail Aduan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <strong>Nama Warga:</strong>
                                                            <p>{{ $item->resident->name ?? 'Tidak Diketahui' }}</p>
                                                        </div>
                                                        <div class="mb-3">
                                                            <strong>Judul:</strong>
                                                            <p>{{ $item->title }}</p>
                                                        </div>
                                                        <div class="mb-3">
                                                            <strong>Isi Aduan:</strong>
                                                            <p>{{ $item->content }}</p>
                                                        </div>
                                                        <div class="mb-3">
                                                            <strong>Status:</strong>
                                                            <p>
                                                                <span
                                                                    class="badge 
                                                                    @if ($item->status == 'new') bg-warning
                                                                    @elseif($item->status == 'processing') bg-info
                                                                    @else bg-success @endif">
                                                                    {{ $item->status_label }}
                                                                </span>
                                                            </p>
                                                        </div>
                                                        @if (isset($item->photo_prof) && $item->photo_prof)
                                                            <div class="mb-3">
                                                                <strong>Foto Bukti:</strong>
                                                                <div class="mt-2">
                                                                    <img src="{{ asset('storage/' . $item->photo_prof) }}"
                                                                        alt="Foto Bukti" class="img-fluid">
                                                                </div>
                                                            </div>
                                                        @endif
                                                        <div class="mb-3">
                                                            <strong>Tanggal Laporan:</strong>
                                                            <p>{{ $item->report_date_label }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            @endif
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $complaints->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk melihat gambar besar -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Foto Bukti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Foto Bukti" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function showImageModal(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            var imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            imageModal.show();
        }

        // SweetAlert untuk konfirmasi hapus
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
            min-width: 1200px;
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

        .badge {
            padding: 0.5em 0.75em;
            font-size: 0.875rem;
        }
    </style>

@endsection
