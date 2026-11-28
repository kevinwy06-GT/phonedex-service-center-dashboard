@extends('layouts.main')

@section('title', 'Nota Pembayaran - PhoneDex')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-6">
            <a href="{{ route('transactions.index') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Daftar Tiket
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 p-6 md:p-8 transition-colors">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-gray-200 dark:border-gray-700 pb-6 mb-6 gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-indigo-600 dark:text-indigo-400">PHONEDEX</h1>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Sistem Informasi Manajemen Servis HP</p>
                </div>
                <div class="md:text-right">
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white uppercase tracking-wider">Nota Pembayaran</h2>
                    <p class="text-xs font-mono text-gray-500 dark:text-gray-400 mt-0.5">#INV-{{ $transaction->created_at->format('Ym') }}-{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Tanggal Selesai: {{ $transaction->updated_at->format('d M Y') }}</p>
                </div>
            </div>

            <div class="mb-6">
                @if($transaction->status === 'completed')
                    <span class="inline-flex items-center px-3 py-1 bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400 text-xs font-bold rounded-full border border-emerald-200 dark:border-emerald-800 uppercase tracking-wide">
                        Lunas / Selesai
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 text-xs font-bold rounded-full border border-yellow-200 dark:border-yellow-800 uppercase tracking-wide">
                        {{ $transaction->status }}
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 border-b border-gray-200 dark:border-gray-700 pb-6 text-sm">
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-white mb-2 uppercase text-xs tracking-wider opacity-70">Informasi Pelanggan</h3>
                    <p class="font-semibold text-gray-900 dark:text-white text-base">{{ $transaction->customerDevice->user->name }}</p>
                    <p class="text-gray-500 dark:text-gray-400 mt-0.5">{{ $transaction->customerDevice->user->email }}</p>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-white mb-2 uppercase text-xs tracking-wider opacity-70">Detail Perangkat</h3>
                    <p class="text-gray-900 dark:text-white"><span class="text-gray-500 dark:text-gray-400">Model:</span> {{ $transaction->customerDevice->smartphone->brand_name }} {{ $transaction->customerDevice->smartphone->model }}</p>
                    <p class="text-gray-900 dark:text-white mt-0.5"><span class="text-gray-500 dark:text-gray-400">IMEI:</span> <span class="font-mono text-sm">{{ $transaction->customerDevice->imei_number }}</span></p>
                    <p class="text-gray-900 dark:text-white mt-0.5"><span class="text-gray-500 dark:text-gray-400">Warna:</span> {{ $transaction->customerDevice->color }}</p>
                </div>
            </div>

            <div class="space-y-4 mb-8">
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-white mb-2 uppercase text-xs tracking-wider opacity-70">Keluhan Awal</h3>
                    <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-xl text-sm text-gray-700 dark:text-gray-300 border border-gray-100 dark:border-gray-700/50">
                        {{ $transaction->issue_description }}
                    </div>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-white mb-2 uppercase text-xs tracking-wider opacity-70">Tindakan Perbaikan Teknisi</h3>
                    <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-xl text-sm text-gray-700 dark:text-gray-300 border border-gray-100 dark:border-gray-700/50 italic">
                        "{{ $transaction->repair_notes ?? 'Belum ada catatan perbaikan.' }}"
                    </div>
                </div>
            </div>

            <div class="flex justify-end border-t border-gray-200 dark:border-gray-700 pt-6">
                <div class="w-full md:w-1/2 flex justify-between items-center bg-indigo-50 dark:bg-indigo-900/20 p-4 rounded-xl border border-indigo-100 dark:border-indigo-900/40">
                    <span class="text-sm font-bold text-indigo-900 dark:text-indigo-300 uppercase tracking-wider">Total Biaya</span>
                    <span class="text-xl font-extrabold text-indigo-600 dark:text-indigo-400">Rp {{ number_format($transaction->total_fee ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection