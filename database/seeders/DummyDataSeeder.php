<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Income;
use App\Models\Expense;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Users
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin'
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@gmail.com'],
            [
                'name' => 'Staff Keuangan',
                'password' => Hash::make('password'),
                'role' => 'staff'
            ]
        );

        $kasir = User::updateOrCreate(
            ['email' => 'kasir@gmail.com'],
            [
                'name' => 'Kasir Utama',
                'password' => Hash::make('password'),
                'role' => 'kasir'
            ]
        );

        // 2. Create Categories
        $catFood = Category::updateOrCreate(['name' => 'Makanan'], ['type' => 'product', 'color' => '#ff4757']);
        $catDrink = Category::updateOrCreate(['name' => 'Minuman'], ['type' => 'product', 'color' => '#1e90ff']);
        $catSales = Category::updateOrCreate(['name' => 'Penjualan Luar'], ['type' => 'income', 'color' => '#2ed573']);
        $catOps = Category::updateOrCreate(['name' => 'Operasional'], ['type' => 'expense', 'color' => '#ffa502']);
        $catSalary = Category::updateOrCreate(['name' => 'Gaji Karyawan'], ['type' => 'expense', 'color' => '#ff6348']);

        // 3. Create Products
        $p1 = Product::updateOrCreate(
            ['sku' => 'PRD001'],
            [
                'name' => 'Kopi Susu Gula Aren',
                'category_id' => $catDrink->id,
                'unit' => 'Cup',
                'buy_price' => 10000,
                'sell_price' => 18000,
                'stock' => 50,
                'min_stock' => 10
            ]
        );

        $p2 = Product::updateOrCreate(
            ['sku' => 'PRD002'],
            [
                'name' => 'Roti Bakar Cokelat',
                'category_id' => $catFood->id,
                'unit' => 'Porsi',
                'buy_price' => 8000,
                'sell_price' => 15000,
                'stock' => 30,
                'min_stock' => 5
            ]
        );

        $p3 = Product::updateOrCreate(
            ['sku' => 'PRD003'],
            [
                'name' => 'Air Mineral 600ml',
                'category_id' => $catDrink->id,
                'unit' => 'Botol',
                'buy_price' => 2000,
                'sell_price' => 5000,
                'stock' => 100,
                'min_stock' => 20
            ]
        );

        // 4. Create Incomes (Manual)
        Income::create([
            'user_id' => $admin->id,
            'category_id' => $catSales->id,
            'date' => Carbon::now()->subDays(2),
            'amount' => 500000,
            'description' => 'Sponsorship Event Lokal'
        ]);

        Income::create([
            'user_id' => $admin->id,
            'category_id' => $catSales->id,
            'date' => Carbon::now()->subDays(1),
            'amount' => 250000,
            'description' => 'Titipan Jual Snack'
        ]);

        // 5. Create Expenses
        Expense::create([
            'user_id' => $staff->id,
            'category_id' => $catOps->id,
            'date' => Carbon::now()->subDays(5),
            'amount' => 150000,
            'description' => 'Listrik & Air'
        ]);

        Expense::create([
            'user_id' => $admin->id,
            'category_id' => $catSalary->id,
            'date' => Carbon::now()->startOfMonth(),
            'amount' => 2000000,
            'description' => 'Gaji Staff Bulan Ini'
        ]);

        // 6. Create Transactions (Cashier)
        for ($i = 1; $i <= 5; $i++) {
            $total = ($p1->sell_price * 1) + ($p2->sell_price * 1);
            $trx = Transaction::create([
                'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'user_id' => $kasir->id,
                'total_amount' => $total,
                'payment_method' => 'tunai',
                'created_at' => Carbon::now()->subHours(rand(1, 24))
            ]);

            TransactionItem::create([
                'transaction_id' => $trx->id,
                'product_id' => $p1->id,
                'product_name' => $p1->name,
                'quantity' => 1,
                'price' => $p1->sell_price,
                'subtotal' => $p1->sell_price
            ]);

            TransactionItem::create([
                'transaction_id' => $trx->id,
                'product_id' => $p2->id,
                'product_name' => $p2->name,
                'quantity' => 1,
                'price' => $p2->sell_price,
                'subtotal' => $p2->sell_price
            ]);
        }
    }
}
