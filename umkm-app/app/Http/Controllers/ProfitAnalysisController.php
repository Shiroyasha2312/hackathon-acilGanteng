<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ProfitAnalysisController extends Controller
{
    public function index()
    {
        $rows = DB::table('transactions')
            ->selectRaw('product, 
                SUM(CASE WHEN type="income" THEN amount ELSE 0 END) as total_income,
                SUM(CASE WHEN type="expense" THEN amount ELSE 0 END) as total_expense')
            ->groupBy('product')
            ->get();

        // Hitung total seluruh produk
        $grand = [
            'income'  => $rows->sum('total_income'),
            'expense' => $rows->sum('total_expense'),
            'profit'  => $rows->sum('total_income') - $rows->sum('total_expense'),
        ];

        return view('profit.index', compact('rows', 'grand'));
    }
}
