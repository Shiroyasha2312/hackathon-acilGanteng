<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ProfitAnalysisService
{
    public function analyze()
    {
        return DB::table('transactions')
            ->select(
                'product',
                DB::raw("SUM(CASE WHEN type='income' THEN amount ELSE 0 END) AS total_income"),
                DB::raw("SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS total_expense"),
                DB::raw("SUM(CASE WHEN type='income' THEN amount ELSE 0 END) 
                        - SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS profit")
            )
            ->groupBy('product')
            ->orderBy('profit','desc')
            ->get();
    }
}
