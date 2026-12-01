<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cetak Data Penduduk</title>
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        @media print { .no-print { display:none } }
        table th { background:#f1f1f1; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Data Penduduk</h4>
            <button class="btn btn-sm btn-secondary no-print" onclick="window.print()">
                <i class="fas fa-print"></i> Cetak
            </button>
        </div>
        <p>Kriteria: Nama/NIK/Alamat: {{ $filters['q'] ?? '-' }}, Jenis Kelamin: {{ $filters['gender'] ?? 'Semua' }}, Status: {{ $filters['status'] ?? 'Semua' }}</p>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Tempat Tanggal Lahir</th>
                        <th>Alamat</th>
                        <th>Agama</th>
                        <th>Status Perkawinan</th>
                        <th>Pekerjaan</th>
                        <th>Telepon</th>
                        <th>Status Penduduk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($resident as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $item->nik }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->gender_label }}</td>
                        <td>{{ $item->birth_place }}, {{ $item->birth_date }}</td>
                        <td class="text-wrap text-break">{{ $item->address }}</td>
                        <td>{{ $item->religion ?? '-' }}</td>
                        <td>{{ $item->marital_status_label }}</td>
                        <td>{{ $item->occupation ?? '-' }}</td>
                        <td>{{ $item->phone ?? '-' }}</td>
                        <td>{{ $item->status_label }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="11" class="text-center">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
