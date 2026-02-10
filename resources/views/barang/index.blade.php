@extends('layouts.app') 
 
@section('content') 
<div class="container"> 
 
    <div class="d-flex justify-content-between mb-3"> 
        <h4>Data Barang</h4> 
        <a href="{{ route('barang.create') }}" class="btn btn-primary"> 
            + Tambah Barang
        </a> 
    </div> 
 
    @if(session('success')) 
        <div class="alert alert-success">{{ session('success') }}</div> 
    @endif 
 
    <table class="table table-bordered"> 
        <thead> 
            <tr> 
                <th>Nama Barang</th> 
                <th>Harga</th> 
                
                <th width="150">Aksi</th> 
            </tr> 
        </thead> 
        <tbody> 
            @foreach($barangs as $p) 
            <tr> 
                <td>{{ $p->NamaBarang }}</td> 
                <td>Rp {{ number_format($p->Harga,0,',','.') }}</td> 
                
                <td> 
                    <a href="{{ route('barang.edit', $p->BarangId) }}" 
                       class="btn btn-warning btn-sm">Edit</a> 
 
                    <form action="{{ route('barang.destroy',$p->BarangId) }}" 
                          method="POST" 
                          class="d-inline"> 
                        @csrf 
                        @method('DELETE') 
                        <button class="btn btn-danger btn-sm" 
                                onclick="return confirm('Hapus barang?')"> 
                            Hapus 
                        </button> 
                    </form> 
                </td> 
            </tr> 
            @endforeach 
        </tbody> 
    </table> 
 
    {{ $barangs->links() }} 
 
</div> 
@endsection