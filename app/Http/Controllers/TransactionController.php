<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderDetail;

use Midtrans\Config;
use Midtrans\Snap;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Order::with(['user'])->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $customers = Customer::all();
        $addresses = Address::with('customer')->get();
        return view('transactions.create', compact('customers', 'addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'address_id' => 'required|exists:addresses,id',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|string',
        ]);
        Order::create($request->all());
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $transaction = Order::findOrFail($id);
        $customers = Customer::all();
        $addresses = Address::with('customer')->get();
        return view('transactions.edit', compact('transaction', 'customers', 'addresses'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'address_id' => 'required|exists:addresses,id',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|string',
        ]);
        Order::findOrFail($id)->update($request->all());
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Order::findOrFail($id)->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}