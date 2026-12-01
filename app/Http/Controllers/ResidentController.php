<?php

namespace App\Http\Controllers;

use App\Exports\ResidentSampleExport;
use App\Imports\ResidentsImport;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $query = Resident::query();

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('nik', 'like', "%$search%")
                    ->orWhere('address', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%")
                    ->orWhere('birth_place', 'like', "%$search%")
                    ->orWhere('occupation', 'like', "%$search%");
            });
        }

        if ($gender = $request->get('gender')) {
            $query->where('gender', $gender);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $residents = $query->get();

        return view('pages.resident.index', [
            'resident' => $residents,
            'filters' => [
                'q' => $request->get('q'),
                'gender' => $request->get('gender'),
                'status' => $request->get('status'),
            ],
        ]);
    }

    public function print(Request $request)
    {
        $query = Resident::query();

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('nik', 'like', "%$search%")
                    ->orWhere('address', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%")
                    ->orWhere('birth_place', 'like', "%$search%")
                    ->orWhere('occupation', 'like', "%$search%");
            });
        }

        if ($gender = $request->get('gender')) {
            $query->where('gender', $gender);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $residents = $query->orderBy('name', 'asc')->get();

        return view('pages.resident.print', [
            'resident' => $residents,
            'filters' => [
                'q' => $request->get('q'),
                'gender' => $request->get('gender'),
                'status' => $request->get('status'),
            ],
        ]);
    }

    public function create()
    {
        return view('pages.resident.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nik' => ['required', 'min:16', 'max:16'],
            'name' => ['required', 'max:100'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'birth_date' => ['required', 'string'],
            'birth_place' => ['required', 'max:100'],
            'address' => ['required', 'max:700'],
            'religion' => ['nullable', 'max:50'],
            'marital_status' => ['required', Rule::in(['single', 'married', 'divorced', 'widowed'])],
            'occupation' => ['nullable', 'max:100'],
            'phone' => ['nullable', 'max:15'],
            'status' => ['required', Rule::in(['active', 'moved', 'deceased'])],
        ]);

        Resident::create($validatedData);

        return redirect('/resident')->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * @param  int  $id
     */
    public function edit($id)
    {
        $resident = Resident::findOrFail($id);

        return view('pages.resident.edit', [
            'resident' => $resident,
        ]);
    }

    /**
     * @param  int  $id
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nik' => ['required', 'min:16', 'max:16'],
            'name' => ['required', 'max:100'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'birth_date' => ['required', 'string'],
            'birth_place' => ['required', 'max:100'],
            'address' => ['required', 'max:700'],
            'religion' => ['nullable', 'max:50'],
            'marital_status' => ['required', Rule::in(['single', 'married', 'divorced', 'widowed'])],
            'occupation' => ['nullable', 'max:100'],
            'phone' => ['nullable', 'max:15'],
            'status' => ['required', Rule::in(['active', 'moved', 'deceased'])],
        ]);

        Resident::findOrFail($id)->update($validatedData);

        return redirect('/resident')->with('success', 'Berhasil Mengubah data');
    }

    /**
     * @param  int  $id
     */
    public function destroy($id)
    {
        $resident = Resident::findOrFail($id);
        $resident->delete();

        return redirect('/resident')->with('success', 'Berhasil Menghapus Data');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        $fullPath = null;
        try {
            $file = $request->file('file');
            $filename = 'import_'.time().'.'.$file->getClientOriginalExtension();

            // Gunakan folder storage/app/imports
            $directory = storage_path('app/imports');
            if (! file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            // Pindahkan file secara manual untuk menghindari error FilesystemAdapter
            $file->move($directory, $filename);
            $fullPath = $directory.DIRECTORY_SEPARATOR.$filename;

            $data = Excel::toArray(new ResidentsImport, $fullPath);
        } catch (\Exception $e) {
            if ($fullPath && file_exists($fullPath)) {
                @unlink($fullPath);
            }

            return redirect('/resident')->with('deleted', 'Gagal membaca file: '.$e->getMessage());
        }

        // Hapus file setelah dibaca
        if ($fullPath && file_exists($fullPath)) {
            @unlink($fullPath);
        }

        $rows = $data[0] ?? [];
        $created = 0;
        $skipped = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            // Check for empty rows (nik and name missing)
            if (! isset($row['nik']) && ! isset($row['nama'])) {
                continue;
            }

            $nik = preg_replace('/[^0-9]/', '', $row['nik'] ?? '');
            $name = trim($row['nama'] ?? '');

            if (empty($nik) || strlen($nik) != 16) {
                $skipped++;
                $errors[] = 'Baris '.($index + 2).": NIK tidak valid ('$nik')";

                continue;
            }
            if (empty($name)) {
                $skipped++;
                $errors[] = 'Baris '.($index + 2).': Nama kosong';

                continue;
            }

            if (Resident::where('nik', $nik)->exists()) {
                $skipped++;
                $errors[] = 'Baris '.($index + 2).": NIK $nik sudah ada";

                continue;
            }

            // Map Gender
            $genderRaw = strtolower(trim($row['jenis_kelamin'] ?? ''));
            $gender = match ($genderRaw) {
                'l', 'laki', 'laki-laki', 'male' => 'male',
                'p', 'perempuan', 'female' => 'female',
                default => null
            };

            // Map Marital Status
            $maritalRaw = strtolower(trim($row['status_perkawinan'] ?? ''));
            $marital = match ($maritalRaw) {
                'kawin', 'married' => 'married',
                'belum kawin', 'single' => 'single',
                'cerai hidup', 'cerai', 'divorce', 'divorced' => 'divorced',
                'cerai mati', 'janda', 'duda', 'widowed', 'widower' => 'widowed',
                default => null
            };

            // Map Status
            $statusRaw = strtolower(trim($row['status_kependudukan'] ?? ''));
            $status = match ($statusRaw) {
                'aktif', 'active' => 'active',
                'pindah', 'moved' => 'moved',
                'meninggal', 'deceased' => 'deceased',
                default => null
            };

            // Date Handling
            $birthDateRaw = $row['tanggal_lahir'] ?? null;
            $birthDate = null;
            if ($birthDateRaw) {
                if (is_numeric($birthDateRaw)) {
                    $birthDate = Date::excelToDateTimeObject($birthDateRaw)->format('Y-m-d');
                } else {
                    try {
                        // Try standard parsing
                        $ts = strtotime($birthDateRaw);
                        if ($ts) {
                            $birthDate = date('Y-m-d', $ts);
                        }
                    } catch (\Exception $e) {
                        // Invalid date
                    }
                }
            }

            if (! $gender || ! $marital || ! $status || ! $birthDate) {
                $skipped++;
                $missing = [];
                if (! $gender) {
                    $missing[] = 'Jenis Kelamin';
                }
                if (! $marital) {
                    $missing[] = 'Status Perkawinan';
                }
                if (! $status) {
                    $missing[] = 'Status Kependudukan';
                }
                if (! $birthDate) {
                    $missing[] = 'Tanggal Lahir';
                }
                $errors[] = 'Baris '.($index + 2).': Data tidak valid ('.implode(', ', $missing).')';

                continue;
            }

            try {
                Resident::create([
                    'nik' => $nik,
                    'name' => $name,
                    'gender' => $gender,
                    'birth_date' => $birthDate,
                    'birth_place' => trim($row['tempat_lahir'] ?? ''),
                    'address' => trim($row['alamat'] ?? ''),
                    'religion' => trim($row['agama'] ?? ''),
                    'marital_status' => $marital,
                    'occupation' => trim($row['pekerjaan'] ?? ''),
                    'phone' => trim($row['telpon'] ?? ''),
                    'status' => $status,
                ]);
                $created++;
            } catch (\Exception $e) {
                $skipped++;
                $errors[] = 'Baris '.($index + 2).': Gagal menyimpan ke database';
            }
        }

        $msg = "Import selesai: $created berhasil, $skipped dilewati";

        return redirect('/resident')->with('success', $msg)->with('import_errors', $errors);
    }

    public function importSample()
    {
        return Excel::download(new ResidentSampleExport, 'format_import_penduduk.xlsx');
    }

    public function statistik(Request $request)
    {
        [$rows, $totals, $dusuns, $dusun] = $this->statistikData($request);

        return view('pages.resident.statistik', [
            'rows' => $rows,
            'totals' => $totals,
            'dusuns' => $dusuns,
            'dusun' => $dusun,
        ]);
    }

    public function statistikExport(Request $request)
    {
        [$rows, $totals, , $dusun] = $this->statistikData($request);

        $lines = [
            ['Status Penduduk', 'Laki-laki', 'Perempuan', 'Jumlah'],
        ];
        foreach ($rows as $row) {
            $lines[] = [$row['label'], $row['male'], $row['female'], $row['total']];
        }
        $lines[] = ['Total', $totals['male'], $totals['female'], $totals['total']];

        $csv = '';
        foreach ($lines as $line) {
            $csv .= implode(';', array_map(fn ($v) => '"'.str_replace('"', '""', (string) $v).'"', $line))."\r\n";
        }

        $filename = $dusun ? 'statistik-penduduk-'.Str::slug($dusun).'.csv' : 'statistik-penduduk.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function statistikData(Request $request)
    {
        // Kumpulan dusun/dukuh unik yang diekstrak dari kolom alamat
        $dusuns = [];
        foreach (Resident::query()->pluck('address') as $address) {
            if (preg_match_all('/(?:Dusun|Dukuh|Kampung)\s+[\p{L}\p{N}.-]+/iu', (string) $address, $matches)) {
                foreach ($matches[0] as $name) {
                    $dusuns[$name] = true;
                }
            }
        }
        $dusuns = array_keys($dusuns);
        sort($dusuns);

        $dusun = $request->get('dusun');
        if ($dusun && ! in_array($dusun, $dusuns, true)) {
            $dusun = null;
        }

        $base = Resident::query();
        if ($dusun) {
            $base->where('address', 'like', "%{$dusun}%");
        }

        $rows = [];
        foreach (['active' => 'Aktif', 'moved' => 'Pindah', 'deceased' => 'Almarhum'] as $code => $label) {
            $male = (clone $base)->where('status', $code)->where('gender', 'male')->count();
            $female = (clone $base)->where('status', $code)->where('gender', 'female')->count();
            $rows[] = [
                'code' => $code,
                'label' => $label,
                'male' => $male,
                'female' => $female,
                'total' => $male + $female,
            ];
        }

        $totals = [
            'male' => (clone $base)->where('gender', 'male')->count(),
            'female' => (clone $base)->where('gender', 'female')->count(),
            'total' => (clone $base)->count(),
            'active' => (clone $base)->where('status', 'active')->count(),
        ];

        return [$rows, $totals, $dusuns, $dusun];
    }
}
