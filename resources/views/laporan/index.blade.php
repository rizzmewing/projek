@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Laporan Penjualan</h3>
    <a href="{{ route('laporan.pdf') }}" class="btn btn-danger">Download PDF</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
            @forelse($transactions as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->customer->name }}</td>
                    <td>Rp {{ number_format($t->total,0,',','.') }}</td>
                    <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
