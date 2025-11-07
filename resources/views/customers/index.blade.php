@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Pelanggan</h3>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">+ Tambah</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th><th>Nama</th><th>Telp</th><th>Alamat</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($customers as $i => $c)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->phone }}</td>
                    <td>{{ $c->address }}</td>
                    <td>
                        <a href="{{ route('customers.edit',$c->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('customers.destroy',$c->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Hapus pelanggan ini?')" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada pelanggan</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
