<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Category;
use App\Http\Requests\IncomeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('type', 'income')->get();
        $query = Income::with('category');

        if ($request->date) {
            $query->whereDate('date', $request->date);
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->min_amount) {
            $query->where('amount', '>=', $request->min_amount);
        }
        if ($request->max_amount) {
            $query->where('amount', '<=', $request->max_amount);
        }

        $totalIncome = $query->sum('amount');
        $incomes = $query->latest('date')->paginate(10)->withQueryString();

        return view('incomes.index', compact('incomes', 'categories', 'totalIncome'));
    }

    public function create()
    {
        $categories = Category::where('type', 'income')->get();
        return view('incomes.create', compact('categories'));
    }

    public function store(IncomeRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['user_id'] = auth()->id();

            if ($request->hasFile('attachment')) {
                $data['attachment'] = $request->file('attachment')->store('attachments/incomes', 'public');
            }

            Income::create($data);
            return redirect()->route('incomes.index')->with('success', 'Pemasukan berhasil dicatat.');
        });
    }

    public function edit(Income $income)
    {
        $categories = Category::where('type', 'income')->get();
        return view('incomes.edit', compact('income', 'categories'));
    }

    public function update(IncomeRequest $request, Income $income)
    {
        return DB::transaction(function () use ($request, $income) {
            $data = $request->validated();

            if ($request->hasFile('attachment')) {
                if ($income->attachment) {
                    Storage::disk('public')->delete($income->attachment);
                }
                $data['attachment'] = $request->file('attachment')->store('attachments/incomes', 'public');
            }

            $income->update($data);
            return redirect()->route('incomes.index')->with('success', 'Pemasukan berhasil diperbarui.');
        });
    }

    public function destroy(Income $income)
    {
        if ($income->attachment) {
            Storage::disk('public')->delete($income->attachment);
        }
        $income->delete();
        return redirect()->route('incomes.index')->with('success', 'Pemasukan berhasil dihapus.');
    }
}
