@extends('layouts.app')

@section('content')
<h3 class="mb-4 fw-bold">Dashboard</h3>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-bg-primary">
            <div class="card-body text-center">
                <h6>Total Produk</h6>
                <h3 class="fw-bold">{{ $totalProduk }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-bg-success">
            <div class="card-body text-center">
                <h6>Total Pelanggan</h6>
                <h3 class="fw-bold">{{ $totalPelanggan }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-bg-warning">
            <div class="card-body text-center">
                <h6>Total Transaksi</h6>
                <h3 class="fw-bold">{{ $totalTransaksi }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-bg-danger">
            <div class="card-body text-center">
                <h6>Total Pendapatan</h6>
                <h3 class="fw-bold">Rp {{ number_format($totalPendapatan,0,',','.') }}</h3>
            </div>
        </div>
    </div>
</div>
@endsection
