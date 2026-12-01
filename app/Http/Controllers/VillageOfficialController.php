<?php

namespace App\Http\Controllers;

use App\Models\VillageOfficial;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VillageOfficialController extends Controller
{
    public function index()
    {
        $officials = VillageOfficial::ordered()->get();
        $categories = VillageOfficial::CATEGORIES;

        return view('pages.admin.perangkat-desa.index', compact('officials', 'categories'));
    }

    public function create()
    {
        $categories = VillageOfficial::CATEGORIES;

        return view('pages.admin.perangkat-desa.create', compact('categories'));
    }

    public function store(Request $request)
    {
        VillageOfficial::create($this->validated($request));

        return redirect('/admin/perangkat-desa')->with('success', 'Perangkat desa berhasil ditambahkan.');
    }

    public function edit(VillageOfficial $official)
    {
        $categories = VillageOfficial::CATEGORIES;

        return view('pages.admin.perangkat-desa.edit', compact('official', 'categories'));
    }

    public function update(Request $request, VillageOfficial $official)
    {
        $official->update($this->validated($request));

        return redirect('/admin/perangkat-desa')->with('success', 'Data perangkat desa berhasil diperbarui.');
    }

    public function destroy(VillageOfficial $official)
    {
        $official->delete();

        return redirect('/admin/perangkat-desa')->with('success', 'Perangkat desa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(array_keys(VillageOfficial::CATEGORIES))],
            'period' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [
            'name.required' => 'Nama harus diisi.',
            'position.required' => 'Jabatan harus diisi.',
            'category.required' => 'Kategori harus dipilih.',
            'sort_order.integer' => 'Urutan harus berupa angka.',
        ]);
    }
}
