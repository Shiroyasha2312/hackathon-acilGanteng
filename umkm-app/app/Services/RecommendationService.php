<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RecommendationService
{
    public function generate()
    {
        $reco = [];

        $currentIncome  = $this->sumMonth('income');
        $currentExpense = $this->sumMonth('expense');

        $lastIncome     = $this->sumMonth('income', -1);
        $lastExpense    = $this->sumMonth('expense', -1);

        $profit = $currentIncome - $currentExpense;
        $profitMargin = $currentIncome > 0 ? ($profit / $currentIncome) * 100 : 0;

        // RULE 1 — Pengeluaran lebih besar dari pemasukan
        if ($currentExpense > $currentIncome) {
            $reco[] = "⚠ Pengeluaran bulan ini lebih besar dari pemasukan. Kurangi biaya operasional atau tingkatkan penjualan.";
        }

        // RULE 2 — Pendapatan menurun dibanding bulan lalu
        if ($lastIncome > 0 && $currentIncome < $lastIncome) {
            $reco[] = "📉 Pendapatan bulan ini turun dibanding bulan lalu. Coba lakukan promo atau push penjualan.";
        }

        // RULE 3 — Profit margin kecil
        if ($profitMargin < 20 && $currentIncome > 0) {
            $reco[] = "💰 Profit margin rendah (".round($profitMargin,1)."%). Evaluasi harga jual atau biaya produksi.";
        }

        // RULE 4 — Biaya operasional boros
        if ($currentIncome > 0 && $currentExpense > ($currentIncome * 0.5)) {
            $reco[] = "🔥 Biaya operasional sudah lebih dari 50% pemasukan. Ini cukup berisiko.";
        }

        // RULE 5 — Penjualan stagnan
        if ($currentIncome == $lastIncome && $currentIncome > 0) {
            $reco[] = "⚠ Penjualan stagnan selama 2 bulan. Coba variasi produk atau strategi pemasaran baru.";
        }

        // Jika tidak ada masalah
        if (empty($reco)) {
            $reco[] = "✅ Keuangan UMKM stabil! Pertahankan strategi yang ada dan pantau terus transaksi.";
        }

        return $reco;
    }

    private function sumMonth($type, $offset = 0)
    {
        return DB::table('transactions')
            ->where('type', $type)
            ->whereMonth('date', now()->addMonths($offset)->month)
            ->whereYear('date', now()->addMonths($offset)->year)
            ->sum('amount');
    }
}
