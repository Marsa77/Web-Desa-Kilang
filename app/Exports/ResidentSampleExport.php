<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ResidentSampleExport implements FromArray, ShouldAutoSize, WithHeadings
{
    public function array(): array
    {
        return [
            [
                '1', '3510123456789012', 'BUDI SANTOSO', 'L', 'SURABAYA', '1990-01-01', 'JL. MAWAR NO 1', 'ISLAM', 'KAWIN', 'WIRASWASTA', '081234567890', 'AKTIF',
            ],
            [
                '2', '3510123456789013', 'SITI AMINAH', 'P', 'MALANG', '1992-02-02', 'JL. MELATI NO 2', 'ISLAM', 'BELUM KAWIN', 'PEDAGANG', '081234567891', 'AKTIF',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'NO', 'NIK', 'NAMA', 'JENIS KELAMIN', 'TEMPAT LAHIR', 'TANGGAL LAHIR', 'ALAMAT', 'AGAMA', 'STATUS PERKAWINAN', 'PEKERJAAN', 'TELPON', 'STATUS KEPENDUDUKAN',
        ];
    }
}
