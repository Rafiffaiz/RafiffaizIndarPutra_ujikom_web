@extends('layouts.app') 
 
@section('content') 
<div class="container"> 
 
    <h4 class="mb-3">Data Pelanggan</h4> 
 
    @if(session('success')) 
        <div class="alert alert-success">{{ session('success') }}</div> 
    @endif 
 
    <div class="card mb-4"> 
        <div class="card-body"> 
            <form  
                action="{{ isset($editPelanggan) ? url('/pelanggan/'.$editPelanggan->PelangganId) : url('/pelanggan') }}"  
                method="POST"> 
                 
                @csrf 
                @if(isset($editPelanggan)) 
                    @method('PUT') 
                @endif 
 
                <div class="row g-2"> 
                    <div class="col"> 
                        <input type="text" name="NamaPelanggan" class="formcontrol" 
                               placeholder="Nama pelanggan" 
                               value="{{ $editPelanggan->NamaPelanggan ?? '' }}" 
                               required> 
                    </div> 
                    <div class="col"> 
                        <input type="text" name="Alamat" class="form-control" 
                               placeholder="Alamat" 
                               value="{{ $editPelanggan->Alamat ?? '' }}" 
                               required> 
                    </div> 
                    <div class="col"> 
                        <input type="text" name="NoTelepon" class="form-control" 
                               placeholder="No Telepon" 
                               value="{{ $editPelanggan->NoTelepon ?? '' }}" 
                               required> 
                    </div> 
                    <div class="col-auto"> 
                        <button class="btn btn-{{ isset($editPelanggan) ? 'warning' : 'primary' }}"> 
                            {{ isset($editPelanggan) ? 'Update' : 'Tambah' }} 
                        </button> 
 
                        @if(isset($editPelanggan)) 
                            <a href="/pelanggan" class="btn btnsecondary">Batal</a> 
                        @endif 
                    </div> 
                </div> 
            </form> 
        </div> 
    </div> 
 
     
    <div class="card"> 
        <div class="card-body"> 
            <table class="table table-bordered align-middle"> 
                <thead> 
                    <tr> 
                        <th>Nama Pelanggan</th> 
                        <th>Alamat</th> 
                        <th>No Telepon</th> 
                        <th width="160">Aksi</th> 
                    </tr> 
                </thead> 
                <tbody> 
                    @foreach($pelanggans as $p) 
                    <tr> 
                        <td>{{ $p->NamaPelanggan }}</td> 
                        <td>{{ $p->Alamat }}</td> 
                        <td>{{ $p->NoTelepon }}</td> 
                        <td> 
                            {{-- EDIT --}} 
                            <a href="/pelanggan/{{ $p->PelangganId }}/edit" 
                               class="btn btn-sm btn-warning"> 
                               Edit 
                            </a> 
 
                            {{-- HAPUS --}} 
                            <form action="/pelanggan/{{ $p->PelangganId }}" 
                                  method="POST" 
                                  class="d-inline" 
                                  onsubmit="return confirm('Hapus data?')"> 
                                @csrf 
                                @method('DELETE') 
                                <button class="btn btn-sm btn
danger">Hapus</button> 
                            </form> 
                        </td> 
                    </tr> 
                    @endforeach 
                </tbody> 
            </table> 
 
            {{ $pelanggans->links() }} 
        </div> 
    </div> 
 
</div> 
@endsection