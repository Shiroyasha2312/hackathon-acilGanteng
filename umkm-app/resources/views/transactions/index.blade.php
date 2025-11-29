@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Transaksi</h3>
  <a href="{{ route('transactions.create') }}" class="btn btn-primary">Tambah</a>
</div>

<table class="table table-striped">
  <thead class="table-dark">
    <tr><th>Tanggal</th><th>Judul</th><th>Tipe</th><th class="text-end">Jumlah</th><th>Aksi</th></tr>
  </thead>
  <tbody>
    @foreach($transactions as $t)
      <tr>
        <td>{{ $t->date->format('Y-m-d') }}</td>
        <td>{{ $t->title }}</td>
        <td>{{ ucfirst($t->type) }}</td>
        <td class="text-end">Rp {{ number_format($t->amount,0,',','.') }}</td>
        <td>
          <form action="{{ route('transactions.destroy',$t) }}" method="POST" onsubmit="return confirm('Hapus?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
