@extends('layouts.app') 
 
@section('content') 
<div class="container"> 
 
    <h4 class="mb-3"> 
        {{ isset($barang) ? 'Edit Barang' : 'Tambah Barang' }} 
    </h4> 
 
    {{-- INFO DATA LAMA (PAS EDIT) --}} 
    @isset($barang) 
    <div class="alert alert-info"> 
        <strong>Data Sebelumnya:</strong><br> 
        Nama: {{ $barang->NamaBarang }} <br> 
        Harga: Rp {{ number_format($barang->Harga,0,',','.') }} <br> 

    </div> 
    @endisset 
 
    <form 
        action="{{ isset($barang) 
            ? route('barang.update', $barang->BarangId) 
            : route('barang.store') }}" 
        method="POST"> 
 
        @csrf 
        @isset($barang) 
            @method('PUT') 
        @endisset 
 
        <div class="mb-3"> 
            <label>Nama Barang</label> 
            <input type="text" name="NamaBarang" 
                   class="form-control" 
                   value="{{ $barang->NamaBarang ?? '' }}" required> 
        </div> 
 
        <div class="mb-3"> 
            <label>Harga</label> 
            <input type="number" name="Harga" 
                   class="form-control" 
                   value="{{ $barang->Harga ?? '' }}" required> 
        </div> 
 
        
 
        <button class="btn btn-primary"> 
            {{ isset($barang) ? 'Update' : 'Simpan' }} 
        </button> 
 
        <a href="{{ route('.index') }}" class="btn btn-secondary"> 
            Kembali 
        </a> 
    </form> 
 
</div> 
@endsection