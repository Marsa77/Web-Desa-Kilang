<!-- Template Generic - Modern Premium Enterprise Table -->
<x-table>
    <x-slot:thead>
        <x-table-th>No</x-table-th>
        <x-table-th>NIK</x-table-th>
        <x-table-th>Nama</x-table-th>
        <x-table-th>Jenis Kelamin</x-table-th>
        <x-table-th>Tempat Tanggal Lahir</x-table-th>
        <x-table-th>Alamat</x-table-th>
        <x-table-th>Agama</x-table-th>
        <x-table-th>Status Perkawinan</x-table-th>
        <x-table-th>Pekerjaan</x-table-th>
        <x-table-th>Telepon</x-table-th>
        <x-table-th>Status</x-table-th>
        <x-table-th :center="true">Aksi</x-table-th>
    </x-slot:thead>

    <x-slot:tbody>
        <tr class="transition-colors hover:bg-gray-50/60">
            <x-table-td class="w-16 text-center">1</x-table-td>
            <x-table-td class="font-mono text-[13px] tracking-wide">1234567890123456</x-table-td>
            <x-table-td class="font-semibold text-gray-900">John Doe</x-table-td>
            <x-table-td>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                    <i class="fas fa-mars text-[10px] text-emerald-600"></i>Laki-laki
                </span>
            </x-table-td>
            <x-table-td>Jakarta, 01/01/1990</x-table-td>
            <x-table-td class="max-w-[280px] truncate">Jl. Desa Kilang No. 1</x-table-td>
            <x-table-td>-</x-table-td>
            <x-table-td>Belum Menikah</x-table-td>
            <x-table-td>-</x-table-td>
            <x-table-td>-</x-table-td>
            <x-table-td>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-2.5 py-1 text-xs font-medium text-white ring-1 ring-inset ring-slate-900">
                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>Aktif
                </span>
            </x-table-td>
            <x-table-td :center="true">
                <div class="flex items-center justify-center gap-1">
                    <a href="#" title="Ubah" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900">
                        <i class="fas fa-pen text-xs"></i>
                    </a>
                    <button type="button" title="Hapus" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900">
                        <i class="fas fa-trash text-xs"></i>
                    </button>
                </div>
            </x-table-td>
        </tr>
    </x-slot:tbody>
</x-table>
