<?php 
 
namespace App\Models; 
 
use Illuminate\Database\Eloquent\Model; 
 
class Pelanggan extends Model 
{ 
    protected $table = 'pelanggans'; 
    protected $primaryKey = 'PelangganId'; 
 
    protected $fillable = [ 
        'NamaPelanggan', 
        'Alamat', 
        'NoTelepon' 
    ]; 
}