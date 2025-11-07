@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Kasir</h3>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('kasir.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pilih Pelanggan</label>
                <select name="customer_id" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <h5 class="fw-bold mt-3">Pilih Produk</h5>
            @foreach($products as $p)
                <div class="row align-items-center mb-2">
                    <div class="col-md-6">{{ $p->name }} <small>(Rp {{ number_format($p->price,0,',','.') }})</small></div>
                    <div class="col-md-3">
                        <input type="number" name="products[{{ $p->id }}]" class="form-control" min="0" max="{{ $p->stock }}" value="0">
                    </div>
                </div>
            @endforeach

            <button class="btn btn-success mt-3">Proses Transaksi</button>
        </form>
    </div>
</div>

<h5 class="fw-bold">Riwayat Transaksi</h5>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($transactions as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->customer->name }}</td>
                    <td>Rp {{ number_format($t->total,0,',','.') }}</td>
                    <td><span class="badge bg-{{ $t->status=='paid'?'success':'warning' }}">{{ ucfirst($t->status) }}</span></td>
                    <td>
                        @if($t->status == 'pending')
                            <a href="{{ route('kasir.payment',$t->id) }}" class="btn btn-sm btn-primary">Bayar</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada transaksi</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
