<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use App\Models\Pelanggan; 

 
class PelangganController extends Controller 
{ 
    public function index() 
    { 
        $pelanggans = Pelanggan::paginate(0); 
        return view('pelanggan.index', compact('pelanggans')); 
    } 
 
    public function store(Request $request) 
    { 
        $request->validate([ 
            'NamaPelanggan' => 'required|string|max:255', 
            'Alamat' => 'required|string', 
            'NoTelepon' => 'required|string|max:20', 
        ]); 
 
        Pelanggan::create([ 
            'NamaPelanggan' => $request->NamaPelanggan, 
            'Alamat'        => $request->Alamat, 
            'NoTelepon'     => $request->NoTelepon, 
        ]); 
 
        return back()->with('success', 'Pelanggan berhasil ditambahkan'); 
    } 
 
    // 👉 FORM EDIT + RIWAYAT 
    public function edit($id) 
    { 
    $pelanggans = Pelanggan::paginate(2); 
    $editPelanggan = Pelanggan::where('PelangganId', $id)->firstOrFail(); 
 
    return view('pelanggan.index', compact('pelanggans', 'editPelanggan')); 
    } 
 
    public function update(Request $request, $id) 
    { 
        $request->validate([ 
            'NamaPelanggan' => 'required|string|max:255', 
            'Alamat' => 'required|string', 
            'NoTelepon' => 'required|string|max:20', 
        ]); 
 
        $pelanggan = Pelanggan::where('PelangganId', $id)->firstOrFail(); 
 
         
 
        // 👉 UPDATE DATA BARU 
        $pelanggan->update([ 
            'NamaPelanggan' => $request->NamaPelanggan, 
            'Alamat'        => $request->Alamat, 
            'NoTelepon'     => $request->NoTelepon, 
        ]); 
 
        return redirect()->route('pelanggan.index') 
            ->with('success', 'Pelanggan berhasil diperbarui'); 
    } 
 
    public function destroy($id) 
    { 
        Pelanggan::where('PelangganId', $id)->delete(); 
        return back()->with('success', 'Pelanggan berhasil dihapus'); 
    } 
} 