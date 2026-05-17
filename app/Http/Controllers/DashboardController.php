<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonthStart = Carbon::now()->startOfMonth();
        $last30DaysStart = Carbon::now()->subDays(30);

        // 1. Incomes
        $incomeToday = Income::whereDate('date', $today)->sum('amount');
        $incomeThisMonth = Income::whereMonth('date', Carbon::now()->month)
            ->whereYear('date', Carbon::now()->year)
            ->sum('amount');

        // 2. Expenses
        $expenseToday = Expense::whereDate('date', $today)->sum('amount');
        $expenseThisMonth = Expense::whereMonth('date', Carbon::now()->month)
            ->whereYear('date', Carbon::now()->year)
            ->sum('amount');

        // 3. Net Balance
        $netBalance = $incomeThisMonth - $expenseThisMonth;

        // 4. Cashier Transactions
        $transactionsTodayCount = Transaction::whereDate('created_at', $today)->count();
        $latestTransactions = Transaction::with('user')->latest()->take(5)->get();

        // 5. Chart Data: Last 30 Days (Line Chart)
        $chartDates = [];
        $chartIncome = [];
        $chartExpense = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $chartDates[] = Carbon::now()->subDays($i)->format('d M');
            
            $chartIncome[] = Income::whereDate('date', $date)->sum('amount');
            $chartExpense[] = Expense::whereDate('date', $date)->sum('amount');
        }

        // 6. Donut Chart: Expense by Category (This Month)
        $expenseByCategory = Expense::select('category_id', DB::raw('SUM(amount) as total'))
            ->whereMonth('date', Carbon::now()->month)
            ->groupBy('category_id')
            ->with('category')
            ->get();

        $donutLabels = $expenseByCategory->map(fn($item) => $item->category->name ?? 'Lainnya');
        $donutValues = $expenseByCategory->pluck('total');
        $donutColors = $expenseByCategory->map(fn($item) => $item->category->color ?? '#858796');

        return view('dashboard', compact(
            'incomeToday', 'incomeThisMonth',
            'expenseToday', 'expenseThisMonth',
            'netBalance', 'transactionsTodayCount',
            'latestTransactions',
            'chartDates', 'chartIncome', 'chartExpense',
            'donutLabels', 'donutValues', 'donutColors'
        ));
    }
}
