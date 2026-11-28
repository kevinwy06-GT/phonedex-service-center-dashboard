<?php

namespace App\Http\Controllers;

use App\Models\CustomerDevice;
use App\Models\ServiceTransaction;
use Illuminate\Http\Request;

class ServiceTransactionController extends Controller
{
    // Form untuk membuat tiket servis baru berdasarkan device yang dipilih
    public function create($customer_device_id)
    {
        $device = CustomerDevice::with(['user', 'smartphone'])->findOrFail($customer_device_id);
        return view('service.transactions.tambah_tiket', compact('device'));
    }

    // Menyimpan tiket servis
    public function store(Request $request, $customer_device_id)
    {
        $request->validate([
            'issue_description' => 'required|string',
        ]);

        // 1. Buat tiket terlebih dahulu
        $transaction = ServiceTransaction::create([
            'customer_device_id' => $customer_device_id,
            'handled_by_id' => auth()->id(), // Opsional jika kamu melacak siapa yang input
            'issue_description' => $request->issue_description,
            'status' => 'pending'
        ]);

        // 2. Arahkan ke pengisian Metrik Pre-Service dengan membawa ID Transaksi
        return redirect()->route('metrics.create', $transaction->id)
            ->with('success', 'Tiket berhasil dibuat! Silakan isi diagnostik awal perangkat.');
    }

    public function index(Request $request)
{
    $query = ServiceTransaction::with(['customerDevice.user', 'customerDevice.smartphone']);

    if ($request->filled('search')) {
        $search = $request->search;
        // Menembus relasi ke customerDevice lalu ke user untuk mencari nama
        $query->whereHas('customerDevice.user', function ($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%');
        });
    }

    $transactions = $query->get();

    return view('service.transactions.index', compact('transactions'));
}
    public function show($id)
{
    // 1. Ubah 'deviceMetric' menjadi 'deviceMetrics' (pakai 's')
        $transaction = ServiceTransaction::with(['customerDevice.user', 'customerDevice.smartphone', 'customerDevice.deviceMetrics'])
                                         ->findOrFail($id);
                                         
        // 2. Karena sekarang bentuknya array/kumpulan data, kita harus spesifik 
        // mengambil metrik yang tahapnya 'pre-service'
        $preServiceMetric = $transaction->customerDevice->deviceMetrics->where('stage', 'pre-service')->first();

        // 3. Kirimkan $preServiceMetric ke view
        return view('service.transactions.penanganan', compact('transaction', 'preServiceMetric'));
}

    public function update(Request $request, $id)
{
    $request->validate([
            'repair_notes' => 'required|string',
            'total_fee' => 'required|numeric|min:0',
            'status' => 'required|in:pending,in_progress,completed,cancelled'
        ]);

        $transaction = ServiceTransaction::findOrFail($id);
        $transaction->update($request->all());

        // JIKA STATUS COMPLETED: Alihkan otomatis ke pengisian metrik akhir
        // PERBAIKAN: Gunakan $transaction->id, BUKAN customer_device_id
        if ($request->status === 'completed') {
            return redirect()->route('metrics.createPost', $transaction->id)
                ->with('success', 'Status perbaikan diperbarui menjadi Completed! Silakan catat metrik akhir (Post-Service).');
        }

        return redirect()->route('transactions.index')->with('success', 'Tiket berhasil diperbarui!');
}
    // Menampilkan halaman Comparison (Before vs After)
    public function comparison($id)
    {
        // Ambil data transaksi beserta relasi ke device dan seluruh metriknya
        $transaction = ServiceTransaction::with([
            'customerDevice.user', 
            'customerDevice.smartphone', 
            'customerDevice.deviceMetrics'
        ])->findOrFail($id);

        // Pisahkan metrik awal dan akhir
        $preMetric = $transaction->customerDevice->deviceMetrics->where('stage', 'pre-service')->first();
        $postMetric = $transaction->customerDevice->deviceMetrics->where('stage', 'post-service')->first();

        // Pastikan halaman ini hanya bisa dibuka jika kedua metrik sudah ada
        if (!$preMetric || !$postMetric) {
            return redirect()->route('transactions.index')
                ->with('error', 'Data metrik belum lengkap untuk dilakukan perbandingan.');
        }

        return view('service.transactions.comparison', compact('transaction', 'preMetric', 'postMetric'));
    }

    // Menampilkan Halaman Invoice 
    public function showInvoice($id)
    {
        $transaction = ServiceTransaction::with([
            'customerDevice.user', 
            'customerDevice.smartphone'
        ])->findOrFail($id);

        return view('service.transactions.invoice', compact('transaction'));
    }
}