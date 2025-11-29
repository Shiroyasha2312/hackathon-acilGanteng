<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Services\ForecastService;

class RunForecast extends Command
{
    protected $signature = 'forecast:run';
    protected $description = 'Run MA3 forecast and store in forecasts';

    public function handle()
    {
        $svc = new ForecastService();
        $income = $svc->movingAverage(3,'income');
        $expense = $svc->movingAverage(3,'expense');
        $svc->saveForecast('income',$income);
        $svc->saveForecast('expense',$expense);
        $this->info("Forecast saved. income: {$income}, expense: {$expense}");
    }

    
}
