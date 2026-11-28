<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_device_id',
        'handled_by_id',
        'issue_description',
        'repair_notes',
        'status',
        'total_fee'
    ];

    // Relasi ke HP fisik yang diservis
    public function customerDevice()
    {
        return $this->belongsTo(CustomerDevice::class);
    }

    // Relasi ke Staff yang menangani
    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by_id');
    }
    public function deviceMetrics()
{
    return $this->hasMany(DeviceMetric::class);
}
}