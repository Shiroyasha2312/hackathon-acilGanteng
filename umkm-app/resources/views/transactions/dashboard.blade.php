@extends('layouts.app')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Dashboard</h3>

    <div>
        <a href="/recommendations" class="btn btn-warning me-2">
            🔍 Rekomendasi UMKM
        </a>

        <a href="{{ route('profit.index') }}" class="btn btn-brand">
            📊 Profit Analysis
        </a>
    </div>
</div>

<div class="row gy-4">

    <!-- Chart -->
    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="mb-3">Grafik Income 12 Bulan</h5>
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>

    <!-- Forecast -->
    <div class="col-md-4">
        <div class="card p-4">
            <h6 class="mb-2">Prediksi Bulan Depan (MA3)</h6>

            @if($latestForecast)
                <p class="h3 text-success">
                    Rp {{ number_format($latestForecast->prediction,0,',','.') }}
                </p>
                <small class="text-muted">
                    Periode Forecast: {{ $latestForecast->period_start->format('Y-m') }}
                </small>
            @else
                <p class="text-muted">
                    Belum ada forecast.<br>
                    Klik tombol forecast untuk menjalankan.
                </p>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const monthly = @json($monthly);
  const labels = monthly.map(m=>m.month);
  const incomes = monthly.map(m=>Number(m.income));

  new Chart(document.getElementById('monthlyChart'), {
    type:'line',
    data:{ 
        labels, 
        datasets:[{ 
            label:'Income', 
            data: incomes, 
            tension:0.25, 
            borderColor: '#1E40AF',
            borderWidth: 3 
        }]
    },
    options:{ 
        responsive:true, 
        scales:{ y:{ beginAtZero:true } }
    }
  });
</script>

@endsection
