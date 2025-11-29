<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Forecast;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua bulan unik dari database
        $db = DB::table('transactions')
            ->selectRaw("
                DATE_FORMAT(date,'%Y-%m') as ym,
                SUM(CASE WHEN type='income' THEN amount ELSE 0 END) as income,
                SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) as expense
            ")
            ->groupBy('ym')
            ->orderBy('ym', 'ASC')
            ->get();

        // Format ulang ke array rapi
        $monthly = $db->map(fn($m) => [
            'month'   => $m->ym,
            'income'  => (float)$m->income,
            'expense' => (float)$m->expense,
        ]);

        // Ambil forecast terbaru
        $latestForecast = Forecast::orderBy('period_start','desc')->first();

        return view('transactions.dashboard', compact('monthly','latestForecast'));
    }
}
