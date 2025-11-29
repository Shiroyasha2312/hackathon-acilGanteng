<?php
namespace App\Http\Controllers;
use App\Services\ForecastService;

class ForecastController extends Controller
{
    public function run()
    {
        $svc = new ForecastService();
    
        
        if ($svc->resetIfNoData()) {
            return redirect()->route('dashboard')
                ->with('success','Tidak ada transaksi. Forecast direset.');
        }
    
        $income = $svc->movingAverage(3,'income');
        $expense = $svc->movingAverage(3,'expense');
    
        if ($income == 0 && $expense == 0) {
            return redirect()->route('dashboard')
                ->with('success','Data terlalu sedikit, forecast tidak dibuat.');
        }
    
        $svc->saveForecast('income',$income);
        $svc->saveForecast('expense',$expense);
    
        return redirect()->route('dashboard') ->with('success','Forecast berhasil dibuat.');
    }
    
}
