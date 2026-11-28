<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Smartphone extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi secara massal kecuali ID
    protected $guarded = ['id'];

    // Relasi: Satu model HP di katalog bisa dipakai oleh banyak HP fisik pelanggan
    public function customerDevices()
    {
        return $this->hasMany(CustomerDevice::class);
    }
    public function getPriceIdrAttribute()
{
    // Mengambil nilai 'price' (dalam INR) dari database lalu konversi ke IDR
    return $this->price * 192;
}
}