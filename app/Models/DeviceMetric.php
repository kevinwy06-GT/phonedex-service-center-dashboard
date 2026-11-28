<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceMetric extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_device_id',
        'service_transaction_id',
        'ram_usage_mb',
        'cpu_usage_percent',
        'battery_health_percent',
        'storage_used_gb',
        'temperature_celsius',
        'logged_at',
        'stage'
    ];

    // Konversi kolom logged_at menjadi objek Carbon (waktu)
    protected $casts = [
        'logged_at' => 'datetime',
    ];

    // Relasi ke HP fisik
    public function customerDevice()
    {
        return $this->belongsTo(CustomerDevice::class);
    }
    public function serviceTransaction()
{
    return $this->belongsTo(ServiceTransaction::class);
}
}