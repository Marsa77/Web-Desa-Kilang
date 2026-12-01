@extends('layouts.app')

@section('content')
    {{-- Header & Actions --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Penduduk</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola data kependudukan desa secara terpusat dan rapi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="/resident/print?q={{ $filters['q'] ?? '' }}&gender={{ $filters['gender'] ?? '' }}&status={{ $filters['status'] ?? '' }}"
                target="_blank"
                class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-50 hover:text-gray-900">
                <i class="fas fa-file-pdf text-red-500"></i> Cetak PDF
            </a>
            <button type="button" data-toggle="modal" data-target="#importModal"
                class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-50 hover:text-gray-900">
                <i class="fas fa-file-import text-emerald-600"></i> Import Excel
            </button>
            <a href="/resident/create"
                class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-700">
                <i class="fas fa-plus"></i> Tambah Penduduk
            </a>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="mb-4 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3"
            role="alert">
            <i class="fas fa-check-circle mt-0.5 text-emerald-600"></i>
            <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
            <button type="button" class="ml-auto text-emerald-400 transition-colors hover:text-emerald-600"
                onclick="this.parentElement.remove()" aria-label="Tutup">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if (session('import_errors'))
        <div class="mb-4 flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3"
            role="alert">
            <i class="fas fa-exclamation-triangle mt-0.5 text-slate-500"></i>
            <div class="text-sm text-slate-700">
                <p class="font-semibold">Beberapa baris dilewati:</p>
                <ul class="mt-1 list-inside list-disc space-y-0.5">
                    @foreach (array_slice(session('import_errors'), 0, 5) as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                    @if (count(session('import_errors')) > 5)
                        <li>Dan {{ count(session('import_errors')) - 5 }} kesalahan lainnya...</li>
                    @endif
                </ul>
            </div>
            <button type="button" class="ml-auto text-slate-400 transition-colors hover:text-slate-600"
                onclick="this.parentElement.remove()" aria-label="Tutup">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if (session('deleted'))
        <div class="mb-4 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3" role="alert">
            <i class="fas fa-trash-alt mt-0.5 text-red-500"></i>
            <p class="text-sm font-medium text-red-800">{{ session('deleted') }}</p>
            <button type="button" class="ml-auto text-red-400 transition-colors hover:text-red-600"
                onclick="this.parentElement.remove()" aria-label="Tutup">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    {{-- Search & Filter Bar --}}
    <form action="/resident" method="GET" class="mb-6">
        <div
            class="grid grid-cols-1 gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm md:grid-cols-12 lg:items-center">
            <div class="relative md:col-span-5">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}"
                    placeholder="Cari nama, NIK, alamat, telepon, dll..."
                    class="w-full rounded-xl border border-gray-200 bg-gray-50/50 py-2.5 pl-10 pr-4 text-sm text-gray-700 placeholder-gray-400 transition-all focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
            </div>
            <div class="relative md:col-span-2">
                <i class="fas fa-venus-mars absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                <select id="gender" name="gender"
                    class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50/50 py-2.5 pl-10 pr-8 text-sm text-gray-700 transition-all focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                    <option value="">Semua Jenis Kelamin</option>
                    <option value="male" {{ ($filters['gender'] ?? '') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="female" {{ ($filters['gender'] ?? '') == 'female' ? 'selected' : '' }}>Perempuan
                    </option>
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-gray-400"></i>
            </div>
            <div class="relative md:col-span-2">
                <i class="fas fa-user-check absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                <select id="status" name="status"
                    class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50/50 py-2.5 pl-10 pr-8 text-sm text-gray-700 transition-all focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                    <option value="">Semua Status</option>
                    <option value="active" {{ ($filters['status'] ?? '') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="moved" {{ ($filters['status'] ?? '') == 'moved' ? 'selected' : '' }}>Pindah</option>
                    <option value="deceased" {{ ($filters['status'] ?? '') == 'deceased' ? 'selected' : '' }}>Almarhum
                    </option>
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-gray-400"></i>
            </div>
            <div class="flex flex-wrap gap-2 md:col-span-3 md:justify-end">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-gray-800">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="/resident"
                    class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-50 hover:text-gray-900">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-700 bg-slate-900">
                        <th
                            class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-100">
                            No</th>
                        <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-100">NIK</th>
                        <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-100">Nama</th>
                        <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-100">Jenis Kelamin
                        </th>
                        <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-100">Tempat TGL
                            Lahir</th>
                        <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-100">Alamat</th>
                        <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-100">Agama</th>
                        <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-100">Status
                            Perkawinan</th>
                        <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-100">Pekerjaan
                        </th>
                        <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-100">Telepon</th>
                        <th class="px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-100">Status</th>
                        <th
                            class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-slate-100">
                            Aksi</th>
                    </tr>
                </thead>

                @if ($resident->count() < 1)
                    <tbody>
                        <tr>
                            <td colspan="12" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                    <i class="fas fa-users text-gray-400"></i>
                                </div>
                                <p class="mt-4 text-sm font-semibold text-gray-600">Belum ada data penduduk</p>
                                <p class="mt-1 text-xs text-gray-400">Tambahkan penduduk baru atau gunakan import Excel.</p>
                            </td>
                        </tr>
                    </tbody>
                @else
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($resident as $item)
                            <tr class="whitespace-nowrap transition-colors hover:bg-gray-50/80">
                                <td class="px-5 py-4 text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-5 py-4 font-mono text-[13px] font-medium tracking-wide text-gray-600">
                                    {{ $item->nik }}</td>
                                <td class="px-5 py-4 font-semibold text-gray-900">{{ $item->name }}</td>
                                <td class="px-5 py-4">
                                    @if ($item->gender === 'male')
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700"><i
                                                class="fas fa-mars text-[10px] text-emerald-600"></i>{{ $item->gender_label }}</span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-800"><i
                                                class="fas fa-venus text-[10px] text-slate-500"></i>{{ $item->gender_label }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-gray-600">{{ $item->birth_place }}, {{ $item->birth_date }}
                                </td>
                                <td class="px-5 py-4 max-w-[240px] truncate text-gray-600" title="{{ $item->address }}">
                                    {{ $item->address }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $item->religion ?? '-' }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $item->marital_status_label }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $item->occupation ?? '-' }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $item->phone ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    @php
                                        $statusBadge = [
                                            'active' => 'bg-slate-900 text-white ring-slate-900',
                                            'moved' => 'bg-slate-200 text-slate-700 ring-slate-300',
                                            'deceased' => 'bg-slate-100 text-slate-500 ring-slate-200',
                                        ];
                                        $dotColor = [
                                            'active' => 'bg-white',
                                            'moved' => 'bg-slate-500',
                                            'deceased' => 'bg-gray-400',
                                        ];
                                    @endphp
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $statusBadge[$item->status] ?? 'bg-slate-100 text-slate-500 ring-slate-200' }}">
                                        <span
                                            class="h-1.5 w-1.5 rounded-full {{ $dotColor[$item->status] ?? 'bg-gray-400' }}"></span>
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="/resident/{{ $item->id }}/edit" title="Ubah"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900">
                                            <i class="fas fa-pen text-xs"></i>
                                        </a>
                                        <form action="/resident/{{ $item->id }}" method="POST"
                                            data-confirm="Hapus data penduduk ini? Tindakan ini tidak dapat dibatalkan.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                @endif
            </table>
        </div>
    </div>

    {{-- Import Modal --}}
    <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content overflow-hidden rounded-2xl border-0 shadow-2xl">
                <div class="flex items-center justify-between border-b border-gray-100 bg-gray-50 px-6 py-4">
                    <h5 class="text-base font-bold text-gray-900" id="importModalLabel">Import Data Excel</h5>
                    <button type="button" class="text-gray-400 transition-colors hover:text-gray-600"
                        data-dismiss="modal" aria-label="Tutup">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form action="/resident/import" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <input type="file" name="file" id="fileInput"
                        accept=".xlsx, .xls, .csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                        class="hidden">
                    <label for="fileInput"
                        class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50/50 px-6 py-10 text-center transition-colors hover:border-emerald-400 hover:bg-emerald-50/50">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                            <i class="fas fa-file-upload text-lg"></i>
                        </span>
                        <span class="text-sm font-semibold text-gray-700" id="fileLabel">Klik untuk memilih file</span>
                        <span class="text-xs text-gray-400">Format: .xlsx, .xls, atau .csv</span>
                    </label>
                    <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <a href="/resident/import/sample"
                            class="inline-flex items-center gap-2 text-sm font-medium text-emerald-600 transition-colors hover:text-emerald-700">
                            <i class="fas fa-download text-xs"></i> Unduh template contoh
                        </a>
                        <div class="flex items-center gap-3">
                            <button type="button" data-dismiss="modal"
                                class="inline-flex items-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-50">
                                Batal
                            </button>
                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-700">
                                <i class="fas fa-upload text-xs"></i> Impor Data
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Tampilkan nama file terpilih pada upload zone --}}
    <script>
        (function () {
            const input = document.getElementById('fileInput');
            const label = document.getElementById('fileLabel');
            if (!input || !label) return;
            input.addEventListener('change', function () {
                label.textContent = this.files && this.files[0] ? this.files[0].name : 'Klik untuk memilih file';
            });
        })();
    </script>
@endsection