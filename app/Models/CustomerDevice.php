<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerDevice extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'smartphone_id', 'imei_number', 'color'];

    // Relasi ke Pemilik (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Katalog Master (Smartphone)
    public function smartphone()
    {
        return $this->belongsTo(Smartphone::class);
    }

    // Relasi: Satu HP fisik bisa punya banyak riwayat servis
    public function serviceTransactions()
    {
        return $this->hasMany(ServiceTransaction::class)->orderBy('created_at', 'desc');
    }

    // Relasi: Satu HP fisik bisa punya banyak log performa (metrik)
    public function deviceMetrics()
    {
        return $this->hasMany(DeviceMetric::class);
    }
}