<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Income;
use App\Models\Expense;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function stock(Request $request)
    {
        $categories = Category::where('type', 'product')->get();
        $query = Product::with('category');

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->status) {
            if ($request->status == 'habis') {
                $query->where('stock', '<=', 0);
            } elseif ($request->status == 'menipis') {
                $query->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0);
            } elseif ($request->status == 'normal') {
                $query->whereColumn('stock', '>', 'min_stock');
            }
        }

        $products = $query->get();
        $totalAssetValue = $products->sum(fn($p) => $p->stock * $p->buy_price);

        return view('reports.stock', compact('products', 'categories', 'totalAssetValue'));
    }

    public function finance(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        if ($period == 'daily') {
            $startDate = Carbon::today();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($period == 'weekly') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek();
        } elseif ($period == 'custom' && $request->start_date && $request->end_date) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
        }

        $categories = Category::whereIn('type', ['income', 'expense'])->get();
        
        // Base queries
        $incomeQuery = Income::with('category')->whereBetween('date', [$startDate, $endDate]);
        $expenseQuery = Expense::with('category')->whereBetween('date', [$startDate, $endDate]);
        $cashierQuery = Transaction::with('user')->whereBetween('created_at', [$startDate, $endDate]);

        if ($request->category_id) {
            $incomeQuery->where('category_id', $request->category_id);
            $expenseQuery->where('category_id', $request->category_id);
        }

        // Calculations
        $manualIncome = (clone $incomeQuery)->sum('amount');
        $cashierIncome = (clone $cashierQuery)->sum('total_amount');
        $totalIncome = $manualIncome + $cashierIncome;
        $totalExpense = (clone $expenseQuery)->sum('amount');
        $netProfit = $totalIncome - $totalExpense;

        // Detail Data
        $incomes = $incomeQuery->get();
        $expenses = $expenseQuery->get();
        $cashierTransactions = $cashierQuery->get();

        // Chart Data (Daily)
        $chartDates = [];
        $chartIncome = [];
        $chartExpense = [];
        
        $tempDate = clone $startDate;
        while ($tempDate <= $endDate) {
            $dateStr = $tempDate->format('Y-m-d');
            $chartDates[] = $tempDate->format('d M');
            
            $dayIncomeManual = Income::whereDate('date', $dateStr)->sum('amount');
            $dayIncomeCashier = Transaction::whereDate('created_at', $dateStr)->sum('total_amount');
            $chartIncome[] = $dayIncomeManual + $dayIncomeCashier;
            
            $chartExpense[] = Expense::whereDate('date', $dateStr)->sum('amount');
            
            $tempDate->addDay();
            if (count($chartDates) > 31) break;
        }

        // Donut Chart: Expense by Category
        $expenseByCategory = Expense::select('category_id', DB::raw('SUM(amount) as total'))
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('category_id')
            ->with('category')
            ->get();

        $donutLabels = $expenseByCategory->map(fn($item) => $item->category->name ?? 'Lainnya');
        $donutValues = $expenseByCategory->pluck('total');
        $donutColors = $expenseByCategory->map(fn($item) => $item->category->color ?? '#858796');

        return view('reports.finance', compact(
            'period', 'startDate', 'endDate', 'categories',
            'manualIncome', 'cashierIncome', 'totalIncome', 'totalExpense', 'netProfit',
            'incomes', 'expenses', 'cashierTransactions',
            'chartDates', 'chartIncome', 'chartExpense',
            'donutLabels', 'donutValues', 'donutColors'
        ));
    }

    public function exportStockPdf(Request $request)
    {
        $query = Product::with('category');
        if ($request->category_id) $query->where('category_id', $request->category_id);
        if ($request->status) {
            if ($request->status == 'habis') $query->where('stock', '<=', 0);
            elseif ($request->status == 'menipis') $query->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0);
            elseif ($request->status == 'normal') $query->whereColumn('stock', '>', 'min_stock');
        }
        $products = $query->get();
        $totalAssetValue = $products->sum(fn($p) => $p->stock * $p->buy_price);
        $pdf = Pdf::loadView('reports.stock_pdf', compact('products', 'totalAssetValue'));
        return $pdf->download('laporan-stok-' . date('Y-m-d') . '.pdf');
    }

    public function exportStockCsv(Request $request)
    {
        $query = Product::with('category');
        if ($request->category_id) $query->where('category_id', $request->category_id);
        if ($request->status) {
            if ($request->status == 'habis') $query->where('stock', '<=', 0);
            elseif ($request->status == 'menipis') $query->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0);
            elseif ($request->status == 'normal') $query->whereColumn('stock', '>', 'min_stock');
        }
        $products = $query->get();
        $filename = "laporan-stok-" . date('Y-m-d') . ".csv";
        $handle = fopen('php://output', 'w');
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        fputcsv($handle, ['Nama Produk', 'Kategori', 'Stok', 'Satuan', 'Harga Beli', 'Harga Jual', 'Nilai Aset']);
        foreach ($products as $product) {
            fputcsv($handle, [$product->name, $product->category->name ?? '-', $product->stock, $product->unit, $product->buy_price, $product->sell_price, $product->stock * $product->buy_price]);
        }
        fclose($handle);
        exit;
    }

    public function exportFinancePdf(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        if ($period == 'daily') {
            $startDate = Carbon::today();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($period == 'weekly') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek();
        } elseif ($period == 'custom' && $request->start_date && $request->end_date) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
        }

        $incomes = Income::with('category')->whereBetween('date', [$startDate, $endDate])->get();
        $expenses = Expense::with('category')->whereBetween('date', [$startDate, $endDate])->get();
        $cashierTransactions = Transaction::with('user')->whereBetween('created_at', [$startDate, $endDate])->get();

        $manualIncome = $incomes->sum('amount');
        $cashierIncome = $cashierTransactions->sum('total_amount');
        $totalIncome = $manualIncome + $cashierIncome;
        $totalExpense = $expenses->sum('amount');
        $netProfit = $totalIncome - $totalExpense;

        $pdf = Pdf::loadView('reports.finance_pdf', compact(
            'startDate', 'endDate', 'manualIncome', 'cashierIncome', 'totalIncome', 'totalExpense', 'netProfit',
            'incomes', 'expenses', 'cashierTransactions'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-keuangan-' . date('Y-m-d') . '.pdf');
    }

    public function exportFinanceCsv(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        if ($period == 'daily') {
            $startDate = Carbon::today();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($period == 'weekly') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate = Carbon::now()->endOfWeek();
        } elseif ($period == 'custom' && $request->start_date && $request->end_date) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
        }

        $filename = "laporan-keuangan-" . date('Y-m-d') . ".csv";
        $handle = fopen('php://output', 'w');
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        fputcsv($handle, ['LAPORAN KEUANGAN (' . $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y') . ')']);
        fputcsv($handle, []);
        fputcsv($handle, ['RINGKASAN']);
        fputcsv($handle, ['Total Pemasukan Manual', 'Total Pendapatan Kasir', 'Total Pengeluaran', 'Laba/Rugi Bersih']);
        
        $incomes = Income::with('category')->whereBetween('date', [$startDate, $endDate])->get();
        $expenses = Expense::with('category')->whereBetween('date', [$startDate, $endDate])->get();
        $cashierTransactions = Transaction::with('user')->whereBetween('created_at', [$startDate, $endDate])->get();
        
        $manualInc = $incomes->sum('amount');
        $cashInc = $cashierTransactions->sum('total_amount');
        $exp = $expenses->sum('amount');
        fputcsv($handle, [$manualInc, $cashInc, $exp, ($manualInc + $cashInc - $exp)]);
        
        fputcsv($handle, []);
        fputcsv($handle, ['DETAIL PEMASUKAN']);
        fputcsv($handle, ['Tanggal', 'Kategori', 'Keterangan', 'Nominal']);
        foreach($incomes as $inc) fputcsv($handle, [$inc->date, $inc->category->name ?? '-', $inc->description, $inc->amount]);

        fputcsv($handle, []);
        fputcsv($handle, ['DETAIL PENGELUARAN']);
        fputcsv($handle, ['Tanggal', 'Kategori', 'Keterangan', 'Nominal']);
        foreach($expenses as $ex) fputcsv($handle, [$ex->date, $ex->category->name ?? '-', $ex->description, $ex->amount]);

        fclose($handle);
        exit;
    }
}
