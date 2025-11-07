<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();
        $totalPelanggan = Customer::count();
        $totalTransaksi = Transaction::count();
        $totalPendapatan = Transaction::where('status','paid')->sum('total');

        return view('dashboard', compact('totalProduk','totalPelanggan','totalTransaksi','totalPendapatan'));
    }
}
