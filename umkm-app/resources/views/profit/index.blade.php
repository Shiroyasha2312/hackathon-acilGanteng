@extends('layouts.app')
@section('content')

<h3 class="mb-3">Profit per Product Analysis</h3>

<div class="card p-4">

<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Total Income</th>
            <th>Total Expense</th>
            <th>Profit</th>
        </tr>
    </thead>

    <tbody>
        @foreach($rows as $row)
        <tr>
            <td>{{ $row->product ?? '-' }}</td>
            <td>Rp {{ number_format($row->total_income,0,',','.') }}</td>
            <td>Rp {{ number_format($row->total_expense,0,',','.') }}</td>
            @php $profit = $row->total_income - $row->total_expense; @endphp

            <td class="{{ $profit >= 0 ? 'text-success' : 'text-danger' }}">
                Rp {{ number_format($profit,0,',','.') }}
            </td>

        </tr>
        @endforeach
    </tbody>

    <tfoot class="table-secondary fw-bold">
        <tr>
            <td>Total</td>
            <td>Rp {{ number_format($grand['income'],0,',','.') }}</td>
            <td>Rp {{ number_format($grand['expense'],0,',','.') }}</td>
            <td class="{{ $grand['profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                Rp {{ number_format($grand['profit'],0,',','.') }}
            </td>
        </tr>
    </tfoot>
</table>

</div>

@endsection
