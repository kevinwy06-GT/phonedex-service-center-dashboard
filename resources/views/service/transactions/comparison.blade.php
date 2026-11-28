@extends('layouts.main')

@section('title', 'Comparison Dashboard - PhoneDex')

@section('content')
<div class="py-6">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">Laporan Hasil Servis</h2>
            <p class="mt-2 text-gray-600 dark:text-gray-400">ID Tiket: #{{ $transaction->id }} | Pelanggan: {{ $transaction->customerDevice->user->name }}</p>
            <p class="font-medium text-indigo-600 dark:text-indigo-400">{{ $transaction->customerDevice->smartphone->brand_name }} {{ $transaction->customerDevice->smartphone->model }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-200 dark:divide-gray-700">
                
                <div class="p-8 bg-slate-50 dark:bg-slate-900/50">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-slate-800 dark:text-slate-200">Sebelum Servis</h3>
                        <span class="px-3 py-1 bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300 rounded-full text-xs font-bold uppercase tracking-wider">Pre-Service</span>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex justify-between items-center p-3 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                            <span class="text-gray-500 dark:text-gray-400">Suhu Perangkat</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $preMetric->temperature_celsius }}°C</span>
                        </li>
                        <li class="flex justify-between items-center p-3 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                            <span class="text-gray-500 dark:text-gray-400">Kesehatan Baterai</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $preMetric->battery_health_percent }}%</span>
                        </li>
                        <li class="flex justify-between items-center p-3 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                            <span class="text-gray-500 dark:text-gray-400">Penggunaan CPU</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $preMetric->cpu_usage_percent }}%</span>
                        </li>
                        <li class="flex justify-between items-center p-3 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                            <span class="text-gray-500 dark:text-gray-400">Penggunaan RAM</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $preMetric->ram_usage_mb }} MB</span>
                        </li>
                    </ul>
                </div>

                <div class="p-8 bg-emerald-50 dark:bg-emerald-900/20">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-emerald-800 dark:text-emerald-400">Sesudah Servis</h3>
                        <span class="px-3 py-1 bg-emerald-200 text-emerald-800 dark:bg-emerald-800 dark:text-emerald-200 rounded-full text-xs font-bold uppercase tracking-wider">Post-Service</span>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex justify-between items-center p-3 bg-white dark:bg-gray-800 rounded-lg shadow-sm border-l-4 {{ $postMetric->temperature_celsius <= $preMetric->temperature_celsius ? 'border-emerald-500' : 'border-red-500' }}">
                            <span class="text-gray-500 dark:text-gray-400">Suhu Perangkat</span>
                            <span class="font-semibold {{ $postMetric->temperature_celsius <= $preMetric->temperature_celsius ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600' }}">{{ $postMetric->temperature_celsius }}°C</span>
                        </li>
                        <li class="flex justify-between items-center p-3 bg-white dark:bg-gray-800 rounded-lg shadow-sm border-l-4 {{ $postMetric->battery_health_percent >= $preMetric->battery_health_percent ? 'border-emerald-500' : 'border-red-500' }}">
                            <span class="text-gray-500 dark:text-gray-400">Kesehatan Baterai</span>
                            <span class="font-semibold {{ $postMetric->battery_health_percent >= $preMetric->battery_health_percent ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600' }}">{{ $postMetric->battery_health_percent }}%</span>
                        </li>
                        <li class="flex justify-between items-center p-3 bg-white dark:bg-gray-800 rounded-lg shadow-sm border-l-4 {{ $postMetric->cpu_usage_percent <= $preMetric->cpu_usage_percent ? 'border-emerald-500' : 'border-red-500' }}">
                            <span class="text-gray-500 dark:text-gray-400">Penggunaan CPU</span>
                            <span class="font-semibold {{ $postMetric->cpu_usage_percent <= $preMetric->cpu_usage_percent ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600' }}">{{ $postMetric->cpu_usage_percent }}%</span>
                        </li>
                        <li class="flex justify-between items-center p-3 bg-white dark:bg-gray-800 rounded-lg shadow-sm border-l-4 border-gray-300">
                            <span class="text-gray-500 dark:text-gray-400">Penggunaan RAM</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $postMetric->ram_usage_mb }} MB</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="bg-gray-100 dark:bg-gray-900 p-6 border-t border-gray-200 dark:border-gray-700">
                <h4 class="font-bold text-gray-700 dark:text-gray-300 mb-2">Catatan Teknisi:</h4>
                <p class="text-gray-600 dark:text-gray-400 text-sm italic">"{{ $transaction->repair_notes }}"</p>
                <div class="mt-4 flex justify-between items-center font-bold text-lg">
                    <span class="text-gray-700 dark:text-gray-300">Total Biaya:</span>
                    <span class="text-indigo-600 dark:text-indigo-400">Rp {{ number_format($transaction->total_fee, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('transactions.index') }}" class="inline-flex items-center px-6 py-2 border border-transparent rounded-full shadow-sm text-sm font-medium text-white bg-gray-800 hover:bg-gray-900 dark:bg-gray-700 dark:hover:bg-gray-600 transition">
                Kembali ke Daftar Tiket
            </a>
        </div>
    </div>
</div>
@endsection