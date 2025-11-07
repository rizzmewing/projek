@extends('layouts.app')

@section('content')
<h1 class="text-green-900 text-2xl font-bold mb-6">Laporan Penjualan</h1>

<table class="w-full border">
  <thead class="bg-green-800 text-white">
    <tr>
      <th class="p-2">Tanggal</th>
      <th>Kasir</th>
      <th>Pelanggan</th>
      <th>Total</th>
      <th>Metode</th>
    </tr>
  </thead>
  <tbody>
    @foreach($transactions as $t)
    <tr class="bg-white border-b text-center">
      <td class="p-2">{{ $t->created_at->format('d/m/Y H:i') }}</td>
      <td>{{ $t->user->name }}</td>
      <td>{{ $t->customer->name ?? '-' }}</td>
      <td>Rp {{ number_format($t->total,0,',','.') }}</td>
      <td>{{ $t->payment_method }}</td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
