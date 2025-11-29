<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::orderBy('date', 'desc')->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => 'required|string',
            'type'    => 'required|in:income,expense',
            'amount'  => 'required|numeric',
            'date'    => 'required|date',
             'product' => 'required|string|max:100'
        ]);

        Transaction::create($data);

        return redirect()->route('transactions.index')
                ->with('success', 'Transaksi tersimpan');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return back()->with('success', 'Transaksi dihapus');
    }
}
