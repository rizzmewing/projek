<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request) {
        $transactions = Transaction::with('customer')->where('status','paid')->get();
        return view('laporan.index', compact('transactions'));
    }

    public function exportPdf() {
        $transactions = Transaction::with('customer')->where('status','paid')->get();
        $pdf = Pdf::loadView('laporan.pdf', compact('transactions'));
        return $pdf->download('laporan-penjualan.pdf');
    }
}
