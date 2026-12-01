<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function incomeIndex()
    {
        $items = Finance::where('type', 'income')->orderBy('date', 'desc')->get();

        return view('pages.finance.income', compact('items'));
    }

    public function expenseIndex()
    {
        $items = Finance::where('type', 'expense')->orderBy('date', 'desc')->get();

        return view('pages.finance.expense', compact('items'));
    }

    public function storeIncome(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'source' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        Finance::create([
            'type' => 'income',
            'date' => $validated['date'],
            'source' => $validated['source'],
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect('/finance/income')->with('success', 'Pemasukan berhasil ditambahkan');
    }

    /**
     * @param  int  $id
     */
    public function deleteIncome($id)
    {
        $item = Finance::where('id', $id)->where('type', 'income')->firstOrFail();
        $item->delete();

        return redirect('/finance/income')->with('success', 'Pemasukan berhasil dihapus');
    }

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'purpose' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
        ]);

        Finance::create([
            'type' => 'expense',
            'date' => $validated['date'],
            'purpose' => $validated['purpose'],
            'amount' => $validated['amount'],
            'description' => $validated['description'],
        ]);

        return redirect('/finance/expense')->with('success', 'Pengeluaran berhasil ditambahkan');
    }

    /**
     * @param  int  $id
     */
    public function deleteExpense($id)
    {
        $item = Finance::where('id', $id)->where('type', 'expense')->firstOrFail();
        $item->delete();

        return redirect('/finance/expense')->with('success', 'Pengeluaran berhasil dihapus');
    }

    public function printIncome(Request $request)
    {
        $query = Finance::where('type', 'income');
        if ($request->filled('start')) {
            $query->whereDate('date', '>=', $request->get('start'));
        }
        if ($request->filled('end')) {
            $query->whereDate('date', '<=', $request->get('end'));
        }
        $items = $query->orderBy('date', 'asc')->get();

        return view('pages.finance.print-income', [
            'items' => $items,
            'start' => $request->get('start'),
            'end' => $request->get('end'),
        ]);
    }

    public function printExpense(Request $request)
    {
        $query = Finance::where('type', 'expense');
        if ($request->filled('start')) {
            $query->whereDate('date', '>=', $request->get('start'));
        }
        if ($request->filled('end')) {
            $query->whereDate('date', '<=', $request->get('end'));
        }
        $items = $query->orderBy('date', 'asc')->get();

        return view('pages.finance.print-expense', [
            'items' => $items,
            'start' => $request->get('start'),
            'end' => $request->get('end'),
        ]);
    }
}
