<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>UMKM Finance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
        --brand:  #ffffff; 
    }
    body {
        background: #f4f7fb;
    }
    h3, h4, h5, h6 {
        font-weight: 600;
        color: #30b65b;
    }
    .card {
        border: none !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    }
    .btn-brand {
        background: var(--brand);
        color: rgb(60, 224, 93) !important;
        border-radius: 10px;
        padding: 8px 18px;
    }
    .btn-brand:hover {
        opacity: .85;
    }
    table thead {
        background: var(--brand);
        color: white;
    }
    .nav-link, .navbar-brand {
        color: var(--brand) !important;
        font-weight: 600;
    }
</style>

</head>
<body class="bg-light">
  @include('layouts.navigation')
  <div class="container my-4">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
  </div>
</body>
</html>
