<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use App\Models\Barang; 
 
class BarangController extends Controller 
{ 
    // 🔹 LIST BARANG
    public function index() 
    { 
        $barangs = Barang::paginate(0); 
        return view('barang.index', compact('barangs')); 
    } 
 
    // 🔹 FORM TAMBAH BARANG
    public function create() 
    { 
        return view('barang.create'); 
    } 
 
    // 🔹 SIMPAN BARANG
    public function store(Request $request) 
    { 
        $request->validate([ 
            'NamaBarang' => 'required|string|max:255', 
            'Harga'      => 'required|numeric', 
    
        ]); 
 
        Barang::create( 
            $request->only('NamaBarang', 'Harga') 
        ); 
 
        return redirect()->route('barang.index') 
            ->with('success', 'Barang berhasil ditambahkan'); 
    } 
 
    // 🔹 DETAIL BARANG 
    public function show($id) 
    { 
        $barangs = Barang::where('BarangId', $id)->firstOrFail(); 
        return view('barang.show', compact('barang')); 
    } 
 
    // 🔹 FORM EDIT (PAKAI HALAMAN CREATE) 
    public function edit($id) 
    { 
        $barangs = Barang::where('BarangId', $id)->firstOrFail(); 
        return view('barang.create'); 
    } 
 
    // 🔹 UPDATE BARANG
    public function update(Request $request, $id) 
    { 
        $request->validate([ 
            'NamaBarang' => 'required|string|max:255', 
            'Harga'      => 'required|numeric', 
        ]); 
 
        Barang::where('BarangId', $id)->update( 
            $request->only('NamaBarang', 'Harga') 
        ); 
 
        return redirect()->route('Barang.index') 
            ->with('success', 'Barang berhasil diperbarui'); 
    } 
 
    // 🔹 HAPUS BARANG
    public function destroy($id) 
    { 
        Barang::where('BarangId', $id)->delete(); 
        return back()->with('success', 'Barang berhasil dihapus'); 
    } 
} 