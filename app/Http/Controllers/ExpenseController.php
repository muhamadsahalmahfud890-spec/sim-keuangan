<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use App\Http\Requests\ExpenseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('type', 'expense')->get();
        $query = Expense::with('category');

        if ($request->date) {
            $query->whereDate('date', $request->date);
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $expenses = $query->latest('date')->paginate(10)->withQueryString();
        
        // Month limit check
        $totalThisMonth = Expense::whereMonth('date', Carbon::now()->month)
            ->whereYear('date', Carbon::now()->year)
            ->sum('amount');
        
        $limit = 10000000; // Example limit 10 Million
        $isOverLimit = $totalThisMonth > $limit;

        return view('expenses.index', compact('expenses', 'categories', 'totalThisMonth', 'isOverLimit', 'limit'));
    }

    public function create()
    {
        $categories = Category::where('type', 'expense')->get();
        return view('expenses.create', compact('categories'));
    }

    public function store(ExpenseRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['user_id'] = auth()->id();

            if ($request->hasFile('attachment')) {
                $data['attachment'] = $request->file('attachment')->store('attachments/expenses', 'public');
            }

            Expense::create($data);
            return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil dicatat.');
        });
    }

    public function edit(Expense $expense)
    {
        $categories = Category::where('type', 'expense')->get();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(ExpenseRequest $request, Expense $expense)
    {
        return DB::transaction(function () use ($request, $expense) {
            $data = $request->validated();

            if ($request->hasFile('attachment')) {
                if ($expense->attachment) {
                    Storage::disk('public')->delete($expense->attachment);
                }
                $data['attachment'] = $request->file('attachment')->store('attachments/expenses', 'public');
            }

            $expense->update($data);
            return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil diperbarui.');
        });
    }

    public function destroy(Expense $expense)
    {
        if ($expense->attachment) {
            Storage::disk('public')->delete($expense->attachment);
        }
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil dihapus.');
    }
}
