@extends('layouts.app')
@section('content')
<h3>Tambah Transaksi</h3>
<form action="{{ route('transactions.store') }}" method="POST" class="mt-3">
  @csrf
  <div class="mb-3"><input name="date" type="date" class="form-control" required></div>
  <div class="mb-3"><input name="title" class="form-control" placeholder="Judul" required></div>
  <div class="mb-3">
    <label>Nama Produk</label>
    <input type="text" name="product" class="form-control">
</div>
  <div class="mb-3">
    <select name="type" class="form-control" required>
      <option value="income">Income</option>
      <option value="expense">Expense</option>
    </select>
  </div>
  <div class="mb-3"><input name="amount" type="number" step="0.01" class="form-control" placeholder="Jumlah" required></div>
  <div class="mb-3"><textarea name="note" class="form-control" placeholder="Catatan (opsional)"></textarea></div>
  <button class="btn btn-success">Simpan</button>
</form>
@endsection
