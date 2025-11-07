@extends('layouts.app')

@section('content')
<h3>Pembayaran Transaksi #{{ $transaction->id }}</h3>
<p>Pelanggan: <strong>{{ $transaction->customer->name }}</strong></p>
<table class="table">
    <tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr>
    @foreach($transaction->details as $d)
    <tr>
        <td>{{ $d->product->name }}</td>
        <td>{{ $d->qty }}</td>
        <td>Rp {{ number_format($d->price,0,',','.') }}</td>
        <td>Rp {{ number_format($d->qty * $d->price,0,',','.') }}</td>
    </tr>
    @endforeach
    <tr>
        <td colspan="3" class="text-end"><strong>Total</strong></td>
        <td><strong>Rp {{ number_format($transaction->total,0,',','.') }}</strong></td>
    </tr>
</table>

<form action="{{ route('kasir.processPayment',$transaction->id) }}" method="POST">
    @csrf
    <button class="btn btn-success">Konfirmasi Pembayaran</button>
</form>
@endsection
