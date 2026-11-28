@extends('layouts.main')

@section('title', 'Cek Diagnostik Awal - PhoneDex')

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                    Cek Diagnostik Awal (Pre-Service)
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Catat metrik kesehatan perangkat secara akurat sebelum melakukan tindakan servis untuk Tiket #{{ $transaction->id }}.
                </p>
            </div>

            {{-- Pesan Info Jika Data Sudah Ada --}}
            @if(isset($metric))
                <div class="mb-6 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-lg text-yellow-800 dark:text-yellow-400 text-sm shadow-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        <span>Data diagnostik untuk tiket ini sudah ada. Anda sedang mengedit data yang tersimpan.</span>
                    </div>
                </div>
            @endif

            <div class="mb-6 bg-blue-50 dark:bg-gray-800 border border-blue-200 dark:border-gray-700 rounded-lg p-5 shadow-sm">
                <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-3 border-b border-blue-200 dark:border-gray-700 pb-2">Data Perangkat</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="block text-gray-500 dark:text-gray-400 mb-1">Pelanggan</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $transaction->customerDevice->user->name }} ({{ $transaction->customerDevice->user->email }})</span>
                    </div>
                    <div>
                        <span class="block text-gray-500 dark:text-gray-400 mb-1">Model Smartphone</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $transaction->customerDevice->smartphone->brand_name }} {{ $transaction->customerDevice->smartphone->model }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500 dark:text-gray-400 mb-1">Nomor IMEI</span>
                        <span class="font-mono text-gray-800 dark:text-gray-200">{{ $transaction->customerDevice->imei_number }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500 dark:text-gray-400 mb-1">Warna Fisik</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $transaction->customerDevice->color }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200 dark:border-gray-700 transition-colors duration-200">
                <form action="{{ route('metrics.store', $transaction->id) }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <div>
                            <label for="temperature_celsius" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Suhu Perangkat (°C)</label>
                            <div class="relative">
                                <input type="number" step="0.1" name="temperature_celsius" id="temperature_celsius" 
                                    value="{{ old('temperature_celsius', $metric->temperature_celsius ?? '') }}" 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Misal: 38.5" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">°C</span>
                                </div>
                            </div>
                            @error('temperature_celsius') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="battery_health_percent" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kesehatan Baterai (%)</label>
                            <div class="relative">
                                <input type="number" name="battery_health_percent" id="battery_health_percent" 
                                    value="{{ old('battery_health_percent', $metric->battery_health_percent ?? '') }}" 
                                    min="0" max="100" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Misal: 85" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">%</span>
                                </div>
                            </div>
                            @error('battery_health_percent') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="ram_usage_mb" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Penggunaan RAM (MB)</label>
                            <div class="relative">
                                <input type="number" name="ram_usage_mb" id="ram_usage_mb" 
                                    value="{{ old('ram_usage_mb', $metric->ram_usage_mb ?? '') }}" 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Misal: 2048" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">MB</span>
                                </div>
                            </div>
                            @error('ram_usage_mb') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="cpu_usage_percent" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Penggunaan CPU (%)</label>
                            <div class="relative">
                                <input type="number" name="cpu_usage_percent" id="cpu_usage_percent" 
                                    value="{{ old('cpu_usage_percent', $metric->cpu_usage_percent ?? '') }}" 
                                    min="0" max="100" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Misal: 45" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">%</span>
                                </div>
                            </div>
                            @error('cpu_usage_percent') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="storage_used_gb" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Penyimpanan Terpakai (GB)</label>
                            <div class="relative w-full md:w-1/2">
                                <input type="number" step="0.1" name="storage_used_gb" id="storage_used_gb" 
                                    value="{{ old('storage_used_gb', $metric->storage_used_gb ?? '') }}" 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Misal: 64.5" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">GB</span>
                                </div>
                            </div>
                            @error('storage_used_gb') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                    </div>

                    <div class="flex items-center justify-end space-x-3 border-t border-gray-200 dark:border-gray-700 pt-5">
                        <a href="{{ route('transactions.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 transition">
                            Simpan Diagnostik Awal
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
@endsection