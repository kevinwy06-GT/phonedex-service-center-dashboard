<?php

namespace App\Http\Controllers;

use App\Models\ServiceTransaction;
use App\Models\DeviceMetric;
use Illuminate\Http\Request;

class DeviceMetricController extends Controller
{
    // --- PRE-SERVICE ---
    public function create($transaction_id)
    {
        $transaction = ServiceTransaction::with(['customerDevice.user', 'customerDevice.smartphone'])->findOrFail($transaction_id);
        
        $metric = DeviceMetric::where('service_transaction_id', $transaction_id)->where('stage', 'pre-service')->first();
        
        // Catatan: Pastikan di view tambah_metrik.blade.php kamu mengganti variabel $device menjadi $transaction->customerDevice
        return view('service.metrics.tambah_metrik', compact('transaction', 'metric'));
    }

    public function store(Request $request, $transaction_id)
    {
        $request->validate([
            'ram_usage_mb' => 'required|integer',
            'cpu_usage_percent' => 'required|integer|min:0|max:100',
            'battery_health_percent' => 'required|integer|min:0|max:100',
            'storage_used_gb' => 'required|numeric',
            'temperature_celsius' => 'required|numeric',
        ]);

        $transaction = ServiceTransaction::findOrFail($transaction_id);

        DeviceMetric::updateOrCreate(
            ['service_transaction_id' => $transaction_id, 'stage' => 'pre-service'],
            [
                'customer_device_id' => $transaction->customer_device_id, // Tetap diisi untuk history
                'ram_usage_mb' => $request->ram_usage_mb,
                'cpu_usage_percent' => $request->cpu_usage_percent,
                'battery_health_percent' => $request->battery_health_percent,
                'storage_used_gb' => $request->storage_used_gb,
                'temperature_celsius' => $request->temperature_celsius,
                'stage' => 'pre-service'
            ]
        );

        return redirect()->route('transactions.index')->with('success', 'Diagnostik awal disimpan! Tiket masuk ke antrean pending.');
    }

    // --- POST-SERVICE ---
    public function createPost($transaction_id)
    {
        $transaction = ServiceTransaction::with(['customerDevice.user', 'customerDevice.smartphone'])->findOrFail($transaction_id);
        
        $metric = DeviceMetric::where('service_transaction_id', $transaction_id)->where('stage', 'post-service')->first();
        
        // Catatan: Pastikan di view tambah_metrik_post.blade.php kamu mengganti $device menjadi $transaction->customerDevice
        return view('service.metrics.tambah_metrik_post', compact('transaction', 'metric'));
    }

    public function storePost(Request $request, $transaction_id)
    {
        $request->validate([
            'ram_usage_mb' => 'required|integer',
            'cpu_usage_percent' => 'required|integer|min:0|max:100',
            'battery_health_percent' => 'required|integer|min:0|max:100',
            'storage_used_gb' => 'required|numeric',
            'temperature_celsius' => 'required|numeric',
        ]);

        $transaction = ServiceTransaction::findOrFail($transaction_id);

        DeviceMetric::updateOrCreate(
            ['service_transaction_id' => $transaction_id, 'stage' => 'post-service'],
            [
                'customer_device_id' => $transaction->customer_device_id,
                'ram_usage_mb' => $request->ram_usage_mb,
                'cpu_usage_percent' => $request->cpu_usage_percent,
                'battery_health_percent' => $request->battery_health_percent,
                'storage_used_gb' => $request->storage_used_gb,
                'temperature_celsius' => $request->temperature_celsius,
                'stage' => 'post-service'
            ]
        );

        return redirect()->route('transactions.comparison', $transaction_id)
            ->with('success', 'Diagnostik akhir disimpan! Berikut adalah laporan perbaikannya.');
    }
}