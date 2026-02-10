<?php 
 
namespace App\Models; 
 
use Illuminate\Database\Eloquent\Model; 
 
class Barang extends Model 
{ 
    protected $table = 'barangs'; 
    protected $primaryKey = 'BarangId'; 
     
    public $incrementing = true; 
    protected $keyType = 'int'; 
    public $timestamps = true; 
 
    protected $fillable = [ 
        'NamaBarang', 
        'Harga', 
    ]; 
 
 
} 