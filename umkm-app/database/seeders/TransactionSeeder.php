<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Transaction;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        for ($i=11; $i>=0; $i--) {
            $d = $now->copy()->subMonths($i)->startOfMonth()->toDateString();
            Transaction::create([
                'date'=>$d,
                'title'=>'Penjualan bulan '.$d,
                'type'=>'income',
                'amount'=> $i<=2 ? rand(2000000,6000000) : rand(0,500000),
                
            ]);
        }
    }
}
