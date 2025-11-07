<?php
// app/Http/Controllers/CashierController.php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function index() {
        $products = Product::all();
        $customers = Customer::all();
        return view('cashier.index', compact('products','customers'));
    }

    public function store(Request $request) {
        $transaction = Transaction::create([
            'customer_id' => $request->customer_id,
            'total' => $request->total,
            'paid' => $request->paid,
            'change' => $request->change,
        ]);

        foreach ($request->cart as $item) {
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal'],
            ]);

            // kurangi stok
            $product = Product::find($item['product_id']);
            $product->decrement('stock', $item['quantity']);
        }

        return redirect()->route('cashier.index')->with('success','Transaksi berhasil!');
    }

    public function report() {
        $transactions = Transaction::with('customer','details.product')->latest()->get();
        return view('cashier.report', compact('transactions'));
    }
}
