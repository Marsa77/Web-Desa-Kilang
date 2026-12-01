<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use App\Models\News;
use App\Models\VillageDocument;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class TransparencyController extends Controller
{
    /**
     * Halaman publik Transparansi Desa / PPID.
     */
    public function publicIndex(Request $request)
    {
        $finances = Finance::orderBy('date')->get(['date', 'type', 'amount', 'source', 'purpose']);

        $years = $finances
            ->map(fn ($finance) => substr((string) $finance->date, 0, 4))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $selectedYear = (string) $request->query('tahun', '');
        if ($selectedYear !== 'all' && ! $years->contains($selectedYear)) {
            $selectedYear = $years->first() ?? (string) date('Y');
        }

        $filtered = $selectedYear === 'all'
            ? $finances
            : $finances->filter(fn ($finance) => substr((string) $finance->date, 0, 4) === $selectedYear);

        $income = $filtered->where('type', 'income');
        $expense = $filtered->where('type', 'expense');

        $totalIncome = (float) $income->sum('amount');
        $totalExpense = (float) $expense->sum('amount');
        $balance = $totalIncome - $totalExpense;
        $expenseRatio = $totalIncome > 0
            ? (int) min(100, round($totalExpense / $totalIncome * 100))
            : 0;

        $incomeBreakdown = $income
            ->groupBy(fn ($row) => $row->source ?: 'Lainnya')
            ->map(fn ($group) => (float) $group->sum('amount'))
            ->sortDesc();

        $expenseBreakdown = $expense
            ->groupBy(fn ($row) => $row->purpose ?: 'Lainnya')
            ->map(fn ($group) => (float) $group->sum('amount'))
            ->sortDesc();

        $documents = VillageDocument::published()
            ->orderByDesc('year')
            ->orderBy('title')
            ->get();

        $documentsByCategory = collect(VillageDocument::CATEGORIES)
            ->map(fn ($label, $key) => [
                'key' => $key,
                'label' => $label,
                'items' => $documents->where('category', $key)->values(),
            ])
            ->filter(fn ($group) => $group['items']->isNotEmpty())
            ->values();

        $latestNews = News::where('published', true)
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('pages.village-info.transparansi', compact(
            'years',
            'selectedYear',
            'totalIncome',
            'totalExpense',
            'balance',
            'expenseRatio',
            'incomeBreakdown',
            'expenseBreakdown',
            'documentsByCategory',
            'documents',
            'latestNews',
        ));
    }

    /**
     * Daftar dokumen untuk admin.
     */
    public function adminIndex()
    {
        $documents = VillageDocument::orderBy('category')
            ->orderByDesc('year')
            ->orderBy('title')
            ->get();

        $categories = VillageDocument::CATEGORIES;

        return view('pages.admin.transparansi.index', compact('documents', 'categories'));
    }

    public function create()
    {
        $categories = VillageDocument::CATEGORIES;

        return view('pages.admin.transparansi.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:'.implode(',', array_keys(VillageDocument::CATEGORIES))],
            'title' => ['required', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png', 'max:10240'],
            'published' => ['nullable', 'boolean'],
        ]);

        $path = null;
        if ($request->hasFile('file')) {
            $path = $this->storeFile($request->file('file'));
        }

        VillageDocument::create([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'year' => $validated['year'] ?? null,
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'published' => $request->boolean('published'),
        ]);

        return redirect('/admin/transparansi')->with('success', 'Dokumen berhasil ditambahkan');
    }

    public function edit(VillageDocument $document)
    {
        $categories = VillageDocument::CATEGORIES;

        return view('pages.admin.transparansi.edit', compact('document', 'categories'));
    }

    public function update(Request $request, VillageDocument $document)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:'.implode(',', array_keys(VillageDocument::CATEGORIES))],
            'title' => ['required', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png', 'max:10240'],
            'published' => ['nullable', 'boolean'],
        ]);

        $data = [
            'category' => $validated['category'],
            'title' => $validated['title'],
            'year' => $validated['year'] ?? null,
            'description' => $validated['description'] ?? null,
            'published' => $request->boolean('published'),
        ];

        if ($request->hasFile('file')) {
            $this->deleteFile($document->file_path);
            $data['file_path'] = $this->storeFile($request->file('file'));
        }

        $document->update($data);

        return redirect('/admin/transparansi')->with('success', 'Dokumen berhasil diperbarui');
    }

    public function destroy(VillageDocument $document)
    {
        $this->deleteFile($document->file_path);
        $document->delete();

        return redirect('/admin/transparansi')->with('success', 'Dokumen berhasil dihapus');
    }

    private function storeFile(UploadedFile $file): string
    {
        $directory = public_path('dokumen');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'dokumen';
        $filename = $base.'-'.now()->format('YmdHis').'.'.$extension;

        $file->move($directory, $filename);

        return 'dokumen/'.$filename;
    }

    private function deleteFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        $absolute = public_path($path);
        if (is_file($absolute)) {
            @unlink($absolute);
        }
    }
}
