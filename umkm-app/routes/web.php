<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ForecastController;
use App\Http\Controllers\RecommendationController; 
use App\Http\Controllers\ProfitController;
use App\Http\Controllers\ProfitAnalysisController;

Route::get('/', [DashboardController::class,'index'])->name('dashboard');
Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

Route::resource('transactions', TransactionController::class)->only(['index','create','store','destroy']);

Route::get('/forecast/run', [ForecastController::class,'run'])->name('forecast.run');
Route::get('/recommendations', [RecommendationController::class, 'index']);


// Route::get('/profit-analysis', [ProfitController::class, 'index'])->name('profit.index');

Route::get('/profit-analysis', [ProfitAnalysisController::class, 'index'])->name('profit.index');
