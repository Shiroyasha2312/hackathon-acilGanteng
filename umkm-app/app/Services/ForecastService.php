<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use App\Models\Forecast;

class ForecastService
{
    public function getMonthlySums(string $metric='income', int $limit=3): array
    {
        $select = match($metric){
            'income' => "SUM(CASE WHEN type='income' THEN amount ELSE 0 END)",
            'expense'=> "SUM(CASE WHEN type='expense' THEN amount ELSE 0 END)",
            default => "SUM(amount)"
        };

        $rows = DB::table('transactions')
            ->selectRaw("DATE_FORMAT(date,'%Y-%m') as ym, {$select} as v")
            ->groupBy('ym')
            ->orderBy('ym','desc')
            ->limit($limit)
            ->get()
            ->pluck('v')
            ->map(fn($v)=>(float)$v)
            ->toArray();

        return array_reverse($rows); 
    }

    public function movingAverage($periods = 3, $metric = 'income')
    {
        $values = $this->getMonthlySums($metric, $periods);
    
        if (empty($values)) {
            return 0;   
        }
    
        return array_sum($values) / count($values);
    }
    

    public function saveForecast(string $metric, float $prediction, string $method='MA3')
    {
        $start = now()->addMonth()->startOfMonth()->toDateString();
        $end = now()->addMonth()->endOfMonth()->toDateString();

        return Forecast::create([
            'metric'=>$metric,
            'period_start'=>$start,
            'period_end'=>$end,
            'prediction'=>round($prediction,2),
            'method'=>$method,
            'meta'=>['periods'=>3,'source'=>'monthly_sum']
        ]);
    }
    public function resetIfNoData()
{
    $count = DB::table('transactions')->count();

    if ($count == 0) {
        \App\Models\Forecast::truncate();
        return true; // menandakan diperbarui
    }

    return false;
}

}
