@extends('layouts.main')

@section('title', 'Cek Diagnostik Akhir - PhoneDex')

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                    Cek Diagnostik Akhir (Post-Service)
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Catat metrik kesehatan perangkat setelah tindakan perbaikan selesai dilakukan untuk memastikan kualitas servis pada Tiket #{{ $transaction->id }}.
                </p>
            </div>

            @if(isset($metric))
                <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-lg text-green-800 dark:text-green-400 text-sm shadow-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        <span>Data diagnostik Post-Service untuk tiket ini sudah ada. Anda dapat memperbaruinya jika diperlukan.</span>
                    </div>
                </div>
            @endif

            <div class="mb-6 bg-emerald-50 dark:bg-gray-800 border border-emerald-200 dark:border-gray-700 rounded-lg p-5 shadow-sm">
                <h3 class="text-lg font-semibold text-emerald-800 dark:text-emerald-300 mb-3 border-b border-emerald-200 dark:border-gray-700 pb-2">Data Perangkat</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="block text-gray-500 dark:text-gray-400 mb-1">Pelanggan</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $transaction->customerDevice->user->name }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500 dark:text-gray-400 mb-1">Model Smartphone</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $transaction->customerDevice->smartphone->brand_name }} {{ $transaction->customerDevice->smartphone->model }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200 dark:border-gray-700 transition-colors duration-200">
                <form action="{{ route('metrics.storePost', $transaction->id) }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <div>
                            <label for="temperature_celsius" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Suhu Perangkat Akhir (°C)</label>
                            <div class="relative">
                                <input type="number" step="0.1" name="temperature_celsius" id="temperature_celsius" 
                                    value="{{ old('temperature_celsius', $metric->temperature_celsius ?? '') }}" 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Misal: 35.2" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">°C</span>
                                </div>
                            </div>
                            @error('temperature_celsius') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="battery_health_percent" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kesehatan Baterai Akhir (%)</label>
                            <div class="relative">
                                <input type="number" name="battery_health_percent" id="battery_health_percent" 
                                    value="{{ old('battery_health_percent', $metric->battery_health_percent ?? '') }}" 
                                    min="0" max="100" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Misal: 85" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">%</span>
                                </div>
                            </div>
                            @error('battery_health_percent') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="ram_usage_mb" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Penggunaan RAM Akhir (MB)</label>
                            <div class="relative">
                                <input type="number" name="ram_usage_mb" id="ram_usage_mb" 
                                    value="{{ old('ram_usage_mb', $metric->ram_usage_mb ?? '') }}" 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Misal: 1420" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">MB</span>
                                </div>
                            </div>
                            @error('ram_usage_mb') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="cpu_usage_percent" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Penggunaan CPU Akhir (%)</label>
                            <div class="relative">
                                <input type="number" name="cpu_usage_percent" id="cpu_usage_percent" 
                                    value="{{ old('cpu_usage_percent', $metric->cpu_usage_percent ?? '') }}" 
                                    min="0" max="100" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Misal: 12" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">%</span>
                                </div>
                            </div>
                            @error('cpu_usage_percent') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="storage_used_gb" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Penyimpanan Terpakai Akhir (GB)</label>
                            <div class="relative w-full md:w-1/2">
                                <input type="number" step="0.1" name="storage_used_gb" id="storage_used_gb" 
                                    value="{{ old('storage_used_gb', $metric->storage_used_gb ?? '') }}" 
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Misal: 64.5" required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">GB</span>
                                </div>
                            </div>
                            @error('storage_used_gb') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                    </div>

                    <div class="flex items-center justify-end space-x-3 border-t border-gray-200 dark:border-gray-700 pt-5">
                        <a href="{{ route('transactions.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            Kembali ke Tiket
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 transition">
                            Simpan Diagnostik Akhir
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
@endsection