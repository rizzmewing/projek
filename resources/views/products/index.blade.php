@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Produk</h3>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th><th>Nama</th><th>Stok</th><th>Harga</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($products as $i => $p)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->stock }}</td>
                    <td>Rp {{ number_format($p->price,0,',','.') }}</td>
                    <td>
                        <a href="{{ route('products.edit',$p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('products.destroy',$p->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Hapus produk ini?')" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada produk</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
