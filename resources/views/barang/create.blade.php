@extends('layouts.app') 
 
@section('content') 
<div class="container"> 
 
    <h3 class="mb-3"> 
        {{ isset($barang) ? 'Edit Barang' : 'Tambah Barang' }} 
    </h3> 
 
    {{-- ERROR --}} 
    @if ($errors->any()) 
        <div class="alert alert-danger"> 
            <ul class="mb-0"> 
                @foreach ($errors->all() as $error) 
                    <li>{{ $error }}</li> 
                @endforeach 
            </ul> 
        </div> 
    @endif 
 
    <div class="card"> 
        <div class="card-body"> 
 
            <form 
                action="{{ isset($barang) 
                    ? route('barang.update', $barang->BarangId) 
                    : route('barang.store') }}" 
                method="POST"> 
 
                @csrf 
                @if(isset($barang)) 
                    @method('PUT') 
                @endif 
 

                <div class="mb-3"> 
                    <label>Nama Barang</label> 
                    <input type="text" name="NamaBarang" class="form-control" 
                        value="{{ old('NamaBarang', $barang->NamaBarang ?? '') }}" 
                        required> 
                </div> 
 
                <div class="mb-3"> 
                    <label>Harga</label> 
                    <input type="number" name="Harga" class="form-control" 
                        value="{{ old('Harga', $barang->Harga ?? '') }}" 
                        required> 
                </div> 
 
 
                <div class="d-flex justify-content-between"> 
                    <a href="{{ route('barang.index') }}" class="btn btnsecondary"> 
                        Kembali 
                    </a> 
 
                    <button class="btn btn-{{ isset($barang) ? 'warning' : 'primary' }}"> 
                        {{ isset($barang) ? 'Update Barang' : 'Simpan Barang' }} 
                    </button> 
                </div> 
 
            </form> 
 
        </div> 
    </div> 
 
</div> 
@endsection