<?php

namespace App\Http\Controllers;

use App\Models\CustomerDevice;
use App\Models\Smartphone;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerDeviceController extends Controller
{
    // Menampilkan daftar HP pelanggan yang sudah terdaftar
    public function index(Request $request)
    {
        $query = \App\Models\CustomerDevice::with(['user', 'smartphone']);

        if ($request->filled('search')) {
            $search = $request->search;
            // Mencari berdasarkan nama user di dalam relasi 'user'
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }
        $devices = $query->paginate(10)->withQueryString();

        return view('service.devices.daftar_hp', compact('devices'));
    }

    // Menampilkan formulir registrasi HP baru
    public function create()
    {
        // Hanya ambil user yang memiliki role 'customer'
        $customers = User::where('role', 'customer')->get();
        // Ambil semua data katalog smartphone
        $smartphones = Smartphone::orderBy('brand_name')->orderBy('model')->get();
        
        return view('service.devices.tambah_hp', compact('customers', 'smartphones'));
    }

    // Menyimpan data HP pelanggan ke database
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'smartphone_id' => 'required|exists:smartphones,id',
            'imei_number' => 'required|string|unique:customer_devices,imei_number',
            'color' => 'required|string|max:100',
        ]);

        CustomerDevice::create($request->all());

        return redirect()->route('devices.index')->with('success', 'Perangkat pelanggan berhasil diregistrasi!');
    }

    public function history($id)
    {
        // Ambil data HP beserta pemilik, model, dan seluruh riwayat transaksinya
        $device = \App\Models\CustomerDevice::with(['user', 'smartphone', 'serviceTransactions'])->findOrFail($id);

        return view('service.devices.history', compact('device'));
    }
}