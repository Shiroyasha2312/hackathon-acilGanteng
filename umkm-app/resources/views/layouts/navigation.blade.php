<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
      <a class="navbar-brand" href="{{ route('dashboard') }}">UMKM Finance</a>
      <div>
        <a class="btn btn-sm btn-light me-2" href="{{ route('transactions.index') }}">Transaksi</a>
        <a class="btn btn-sm btn-success" href="{{ route('forecast.run') }}">Jalankan Forecast</a>
      </div>
    </div>
  </nav>
  