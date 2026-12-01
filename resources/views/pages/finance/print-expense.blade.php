<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cetak Pengeluaran Desa</title>
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
        table th { background:#f1f1f1; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Pengeluaran Desa</h4>
            <button class="btn btn-sm btn-secondary no-print" onclick="window.print()">
                <i class="fas fa-print"></i> Cetak
            </button>
        </div>
        <p>Periode: {{ $start ?? '-' }} s/d {{ $end ?? '-' }}</p>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Keperluan</th>
                        <th>Jumlah</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $item->date }}</td>
                        <td>{{ $item->purpose }}</td>
                        <td>{{ number_format($item->amount, 0, ',', '.') }}</td>
                        <td>{{ $item->description }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
