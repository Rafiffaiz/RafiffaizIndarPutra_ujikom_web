@extends('layouts.app') 
 
@section('content') 
<div class="container mt-4"> 
 
    {{-- Judul --}} 
    <div class="mb-4"> 
        <h4 class="fw-bold text-primary">📊 Dashboard</h4> 
        <p class="text-muted mb-0">Selamat datang di Aplikasi Kasir</p> 
    </div> 
 
    {{-- Menu Cards --}} 
    <div class="row g-4"> 
 
        {{-- Produk --}} 
        <div class="col-md-4"> 
            <a href="/barang" class="text-decoration-none"> 
                <div class="card dashboard-card shadow-sm h-100 text-center"> 
                    <div class="card-body"> 
                        <div class="icon bg-primary text-white mb-3"> 
                            📦 
                        </div> 
                        <h5 class="card-title fw-semibold">barang</h5> 
                        <p class="text-muted small">Kelola data barang</p> 
                    </div> 
                </div> 
            </a> 
        </div> 
 
        {{-- Pelanggan --}} 
        <div class="col-md-4"> 
            <a href="/pelanggan" class="text-decoration-none"> 
                <div class="card dashboard-card shadow-sm h-100 text-center"> 
                    <div class="card-body"> 
                        <div class="icon bg-success text-white mb-3"> 
                            👤 
                        </div> 
                        <h5 class="card-title fw-semibold">Pelanggan</h5> 
                        <p class="text-muted small">Kelola data pelanggan</p> 
                    </div> 
                </div> 
            </a> 
        </div> 
 
        {{-- Penjualan --}} 
        <div class="col-md-4"> 
            <a href="/penjualan" class="text-decoration-none"> 
                <div class="card dashboard-card shadow-sm h-100 text-center"> 
                    <div class="card-body"> 
                        <div class="icon bg-warning text-white mb-3"> 
                            💳 
                        </div> 
                        <h5 class="card-title fw-semibold">Penjualan</h5> 
                        <p class="text-muted small">Transaksi penjualan</p> 
                    </div> 
                </div> 
            </a> 
        </div> 

 
    </div> 
</div> 
@endsection 