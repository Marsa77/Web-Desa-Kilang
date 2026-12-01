@props(["colspan" => 1])
<tr>
    <td colspan="{{ $colspan }}" class="px-6 py-14 text-center">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
            <i class="fas fa-inbox text-gray-400"></i>
        </div>
        <p class="mt-3 text-sm font-semibold text-gray-600">{{ $title ?? "Belum ada data" }}</p>
        <p class="mt-1 text-xs text-gray-400">{{ $subtitle ?? "Tidak ditemukan data untuk ditampilkan." }}</p>
    </td>
</tr>
