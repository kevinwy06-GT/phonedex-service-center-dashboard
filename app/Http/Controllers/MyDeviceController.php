<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerDevice;

class MyDeviceController extends Controller
{
    // Menampilkan daftar HP milik customer yang sedang login
    public function index()
    {
        $devices = CustomerDevice::with('smartphone')
            ->where('user_id', auth()->id())
            ->get();

        return view('customer.devices.index', compact('devices'));
    }

    // Menampilkan riwayat servis untuk 1 HP tertentu milik customer
    public function history($id)
    {
        // Tambahkan pengecekan kepemilikan perangkat
        $device = CustomerDevice::with(['smartphone', 'serviceTransactions' => function($query) {
            $query->orderBy('created_at', 'desc');
        }])
        ->where('user_id', auth()->id()) // MEMASTIKAN HANYA MILIK USER INI
        ->findOrFail($id); // Jika perangkat bukan milik user ini, akan otomatis 404

        return view('customer.devices.history', compact('device'));
    }
}