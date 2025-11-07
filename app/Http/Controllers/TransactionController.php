<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index() {
        $products = Product::all();
        $customers = Customer::all();
        $transactions = Transaction::with('customer')->get();
        return view('kasir.index', compact('products','customers','transactions'));
    }

    public function store(Request $request) {
        $transaction = Transaction::create([
            'customer_id' => $request->customer_id,
            'total' => 0,
            'status' => 'pending'
        ]);

        foreach($request->products as $product_id => $qty) {
            if($qty > 0) {
                $product = Product::find($product_id);
                $subtotal = $product->price * $qty;
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product_id,
                    'qty' => $qty,
                    'price' => $product->price
                ]);
                $transaction->total += $subtotal;

                // kurangi stok
                $product->decrement('stock', $qty);
            }
        }
        $transaction->save();

        return redirect()->route('kasir.payment', $transaction->id);
    }

    public function payment($id) {
        $transaction = Transaction::with('details.product','customer')->findOrFail($id);
        return view('kasir.payment', compact('transaction'));
    }

    public function processPayment(Request $request, $id) {
        $transaction = Transaction::findOrFail($id);
        $transaction->status = 'paid';
        $transaction->save();

        return redirect()->route('kasir.index')->with('success','Pembayaran berhasil');
    }
}
