<?php

namespace App\Http\Controllers;

use App\Models\ServiceTransaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // 1. JIKA USER ADALAH STAFF: Langsung alihkan ke manajemen tiket
        if ($user->role === 'staff') {
            return redirect()->route('transactions.index');
        }

        // 2. JIKA USER ADALAH CUSTOMER (Opsional jika ada role customer)
        if ($user->role === 'customer') {
            return redirect()->route('catalog'); // atau ke halaman katalog smartphone
        }

        // 3. JIKA USER ADALAH ADMIN: Hitung metrik analytics bisnis
        // Total Pendapatan dari semua transaksi yang berstatus 'completed'
        $totalRevenue = ServiceTransaction::where('status', 'completed')->sum('total_fee');

        // Jumlah tiket yang masih butuh penanganan (pending & in_progress)
        $activeTickets = ServiceTransaction::whereIn('status', ['pending', 'in_progress'])->count();

        // Jumlah servis yang berhasil diselesaikan
        $completedServices = ServiceTransaction::where('status', 'completed')->count();

        // Jumlah servis yang batal
        $cancelledServices = ServiceTransaction::where('status', 'cancelled')->count();

        // Ambil 5 transaksi terbaru untuk ditampilkan di ringkasan tabel dashboard
        $recentTransactions = ServiceTransaction::with(['customerDevice.user', 'customerDevice.smartphone'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 
            'activeTickets', 
            'completedServices', 
            'cancelledServices',
            'recentTransactions'
        ));
    }
}